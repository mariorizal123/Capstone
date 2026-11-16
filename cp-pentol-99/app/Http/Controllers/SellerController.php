<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PeringkatSaw;
use App\Models\PrediksiPenjualan;
use App\Models\TransaksiPenjualan;
use App\Services\SawAndForecastService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerController extends Controller
{
    public function dashboard()
    {
        $orders = Order::with(['items', 'payment'])
            ->orderByDesc('id_order')
            ->limit(4)
            ->get();

        $histori7Hari = PrediksiPenjualan::where('horison', 'histori_7hari')
            ->orderBy('tanggal')
            ->get();

        $lowStockItems = MenuItem::where('is_featured', true)
            ->where('Stok', '<=', 10)
            ->orderBy('Stok', 'asc')
            ->get();

        $verifiedSalesToday = Order::whereIn('Status', ['Selesai', 'Proses', 'Sedang dibakar'])->sum('total_harga') ?: 684000;
        $pendingVerifyOrders = Order::where('Status', 'Menunggu verifikasi')->get();
        $pendingVerifyCount = $pendingVerifyOrders->count();
        $pendingVerifyNominal = $pendingVerifyOrders->sum('total_harga');
        $totalOrdersCount = max(24, Order::count());

        $sawTop = PeringkatSaw::where('tipe', 'produk_varian')
            ->orderBy('peringkat')
            ->limit(3)
            ->get();

        return view('seller.dashboard', compact(
            'orders',
            'histori7Hari',
            'lowStockItems',
            'verifiedSalesToday',
            'pendingVerifyCount',
            'pendingVerifyNominal',
            'totalOrdersCount',
            'sawTop'
        ));
    }

    public function produk(Request $request)
    {
        $featuredProducts = MenuItem::where('is_featured', true)->orderBy('id_Menu_item')->get();
        $allProducts = MenuItem::orderBy('peringkat_saw')->orderBy('id_Menu_item')->get();
        $sawProducts = PeringkatSaw::where('tipe', 'produk_varian')->orderBy('peringkat')->get();

        $totalProduk = $featuredProducts->count();
        $produkTersedia = $featuredProducts->where('Stok', '>', 0)->where('is_available', true)->count();
        $stokSiapJual = $featuredProducts->sum('Stok');
        $perluPerhatian = $featuredProducts->where('Stok', '<=', 10)->count();

        return view('seller.produk', compact(
            'featuredProducts',
            'allProducts',
            'sawProducts',
            'totalProduk',
            'produkTersedia',
            'stokSiapJual',
            'perluPerhatian'
        ));
    }

    public function saveProduk(Request $request)
    {
        $validated = $request->validate([
            'id_Menu_item' => 'nullable|integer',
            'Nama_menu' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga_per_tusuk' => 'nullable|string',
            'Harga' => 'nullable|integer',
            'Stok' => 'required|integer|min:0',
            'kategori' => 'nullable|string|max:60',
            'produk' => 'nullable|string|max:50',
            'variant' => 'nullable|string|max:50',
            'is_available' => 'nullable|boolean',
            'foto_upload' => 'nullable|image|max:2048',
        ]);

        $rawPriceTusuk = preg_replace('/[^0-9]/', '', $request->input('harga_per_tusuk', '1000'));
        $priceTusuk = (int) ($rawPriceTusuk ?: 1000);
        $stok = (int) $validated['Stok'];
        $isAvailable = $request->boolean('is_available', true) && $stok > 0;

        $fotoPath = null;
        if ($request->hasFile('foto_upload')) {
            $file = $request->file('foto_upload');
            $filename = 'produk-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $fotoPath = 'images/' . $filename;
        }

        if (!empty($validated['id_Menu_item'])) {
            $item = MenuItem::findOrFail($validated['id_Menu_item']);
            $item->Nama_menu = $validated['Nama_menu'];
            $item->deskripsi = $validated['deskripsi'] ?? $item->deskripsi;
            $item->harga_per_tusuk = $priceTusuk;
            if ($request->filled('Harga')) {
                $item->Harga = (int) $request->input('Harga');
            }
            $item->Stok = $stok;
            $item->kategori = $validated['kategori'] ?? $item->kategori;
            if ($request->filled('produk')) {
                $item->produk = $validated['produk'];
            }
            if ($request->filled('variant')) {
                $item->variant = $validated['variant'];
            }
            $item->is_available = $isAvailable;
            if ($fotoPath) {
                $item->foto = $fotoPath;
                $item->foto_card = $fotoPath;
            }
            $item->save();
            return redirect()->route('produk')->with('success', "Produk {$item->Nama_menu} berhasil diperbarui di database MySQL.");
        }

        $nextNum = MenuItem::count() + 1;
        $kode = sprintf('PRD-%03d', $nextNum);
        $hargaPorsi = $request->filled('Harga') ? (int) $request->input('Harga') : ($priceTusuk * 12);

        MenuItem::create([
            'kode_produk' => $kode,
            'Nama_menu' => $validated['Nama_menu'],
            'produk' => $validated['produk'] ?? 'Pentol',
            'variant' => $validated['variant'] ?? 'Original',
            'kategori' => $validated['kategori'] ?? 'Pentol bakar',
            'deskripsi' => $validated['deskripsi'] ?? 'Menu pentol bakar spesial.',
            'isi_tusuk' => 5,
            'Harga' => $hargaPorsi,
            'harga_per_tusuk' => $priceTusuk,
            'Stok' => $stok,
            'foto' => $fotoPath ?? 'images/pentol-original.png',
            'foto_card' => $fotoPath ?? 'images/pentol-original-card.png',
            'skor_saw' => 0.5000,
            'peringkat_saw' => $nextNum,
            'is_available' => $isAvailable,
            'is_featured' => true,
        ]);

        return redirect()->route('produk')->with('success', "Produk baru {$validated['Nama_menu']} ({$kode}) berhasil ditambahkan ke database MySQL.");
    }

    public function analitik(Request $request, SawAndForecastService $service)
    {
        if ($request->has('recalc_saw')) {
            $weights = [
                (float) $request->input('w1', 0.25),
                (float) $request->input('w2', 0.20),
                (float) $request->input('w3', 0.15),
                (float) $request->input('w4', 0.10),
                (float) $request->input('w5', 0.15),
                (float) $request->input('w6', 0.15),
            ];
            $service->recalculateSaw($weights);
        }

        $sawProdukVarian = PeringkatSaw::where('tipe', 'produk_varian')->orderBy('peringkat')->get();
        $sawProdukUtama = PeringkatSaw::where('tipe', 'produk_utama')->orderBy('peringkat')->get();
        $rencana7Hari = PrediksiPenjualan::where('horison', 'harian_7hari')->orderBy('id')->get();
        $prediksiHarianNov = PrediksiPenjualan::where('horison', 'harian_nov')->orderBy('tanggal')->get();
        $prediksiMingguanNov = PrediksiPenjualan::where('horison', 'mingguan_4minggu')->orderBy('tanggal')->get();

        $totalTransaksiDataset = TransaksiPenjualan::count();
        $totalUnitDataset = TransaksiPenjualan::sum('jumlah');

        return view('seller.analitik', compact(
            'sawProdukVarian',
            'sawProdukUtama',
            'rencana7Hari',
            'prediksiHarianNov',
            'prediksiMingguanNov',
            'totalTransaksiDataset',
            'totalUnitDataset'
        ));
    }

    public function pesanan()
    {
        $orders = Order::with(['items', 'payment', 'histories'])
            ->orderByDesc('id_order')
            ->get();

        $pendingCount = $orders->where('Status', 'Menunggu verifikasi')->count();
        $pendingNominal = $orders->where('Status', 'Menunggu verifikasi')->sum('total_harga');
        $dibakarCount = $orders->whereIn('Status', ['Proses', 'Sedang dibakar'])->count();
        $selesaiCount = $orders->where('Status', 'Selesai')->count();

        $menuItems = MenuItem::orderBy('id_Menu_item')->get();

        return view('seller.pesanan', compact(
            'orders',
            'pendingCount',
            'pendingNominal',
            'dibakarCount',
            'selesaiCount',
            'menuItems'
        ));
    }

    public function verifikasiPesanan(Request $request, $id)
    {
        $order = Order::with(['items', 'payment'])->findOrFail($id);
        $aksi = $request->input('aksi', 'verifikasi'); // verifikasi, bakar, siap, selesai, tolak
        $alasanDitolak = trim((string) $request->input('alasan_ditolak', ''));

        if ($aksi === 'tolak' || $aksi === 'Tolak') {
            $order->Status = 'Tolak';
            $order->alasan_ditolak = $alasanDitolak ?: 'Bukti transfer tidak valid atau belum masuk ke rekening warung.';
            if ($order->payment) {
                $order->payment->Status = 'Ditolak';
                $order->payment->save();
            }
            // Kembalikan stok yang sebelumnya telah dipotong saat checkout
            foreach ($order->items as $item) {
                if ($item->Menu_item_id_Menu_item) {
                    $menu = MenuItem::find($item->Menu_item_id_Menu_item);
                    if ($menu) {
                        $menu->increment('Stok', $item->jumlah_tusuk ?: ($item->jumlah * 5));
                        $menu->is_available = true;
                        $menu->save();
                    }
                }
            }
            $catatan = 'Bukti pembayaran ditolak oleh penjual. Alasan: ' . $order->alasan_ditolak . '. Stok produk telah dikembalikan.';
        } elseif ($aksi === 'bakar' || $aksi === 'Proses' || $aksi === 'Sedang dibakar') {
            $order->Status = 'Proses';
            if ($order->payment) {
                $order->payment->Status = 'Terverifikasi';
                $order->payment->save();
            }
            $catatan = 'Bukti pembayaran terverifikasi, pesanan sedang dibakar di dapur.';
        } elseif ($aksi === 'siap' || $aksi === 'Siap diambil') {
            $order->Status = 'Siap diambil';
            if ($order->payment) {
                $order->payment->Status = 'Terverifikasi';
                $order->payment->save();
            }
            $catatan = 'Pesanan telah selesai dibakar dan siap diserahkan kepada pembeli di Warung Pusat.';
        } elseif ($aksi === 'selesai' || $aksi === 'Selesai' || $aksi === 'verifikasi') {
            $order->Status = 'Selesai';
            if ($order->payment) {
                $order->payment->Status = 'Terverifikasi';
                $order->payment->save();
            }
            $catatan = 'Pembayaran terverifikasi dan pesanan telah selesai diserahkan.';
        } elseif ($aksi === 'Menunggu verifikasi') {
            $order->Status = 'Menunggu verifikasi';
            if ($order->payment) {
                $order->payment->Status = 'Sudah diunggah';
                $order->payment->save();
            }
            $catatan = 'Status pesanan dikembalikan ke menunggu verifikasi.';
        } else {
            // Mandiri: status kustom dari dropdown
            $order->Status = $aksi;
            $catatan = "Status pesanan diubah secara mandiri oleh penjual menjadi '{$aksi}'.";
        }

        $order->save();

        $hist = OrderHistory::create([
            'order_id' => $order->id_order,
            'Status' => $order->Status,
            'catatan' => $catatan,
            'Tgl_diubah' => now(),
            'Admin_id_Admin' => 1,
        ]);
        $order->Order_history_id_Order_history = $hist->id_Order_history;
        $order->save();

        return redirect()->route('pesanan')->with('success', "Status pesanan {$order->tiket} berhasil diperbarui menjadi: {$order->Status}.");
    }

    public function downloadBukti($id)
    {
        $order = Order::with('payment')->findOrFail($id);
        $filename = $order->payment->bukti_bayar ?? '';

        $path = public_path('uploads/bukti/' . $filename);
        if (!file_exists($path) || empty($filename)) {
            $path = public_path('images/' . $filename);
        }
        if (!file_exists($path) || empty($filename)) {
            $path = public_path('images/qr-demo.png');
        }

        $ext = pathinfo($path, PATHINFO_EXTENSION) ?: 'jpg';
        return response()->download($path, 'Bukti-Bayar-' . $order->tiket . '.' . $ext);
    }

    /**
     * Pencatatan langsung di lapak (POS Kasir) sesuai Bab 3 Laporan:
     * Memuat atribut customer_id, tanggal, produk, varian, jumlah sesuai struktur dataset.
     */
    public function storePosOrder(Request $request, SawAndForecastService $service)
    {
        $validated = $request->validate([
            'customer_id' => 'required|string|max:30',
            'nama_customer' => 'required|string|max:100',
            'tgl_jual' => 'required|date',
            'produk' => 'required|string|max:50',
            'variant' => 'required|string|max:50',
            'jumlah' => 'required|integer|min:5|max:200',
            'cuaca' => 'nullable|string|max:30',
        ]);

        $jumlahTusuk = (int) $validated['jumlah'];
        $porsi = max(1, (int) round($jumlahTusuk / 5));
        $totalHarga = $jumlahTusuk * 1000; // Sesuai laporan: Rp1.000 per tusuk
        $nextOrderNum = Order::count() + 17;
        $tiket = sprintf('PB-%s-%03d', date('dmy', strtotime($validated['tgl_jual'])), $nextOrderNum);

        // 1. Simpan ke tabel transaksi_penjualan (Dataset Tabel 3.1)
        TransaksiPenjualan::create([
            'id_transaksi' => $validated['customer_id'],
            'customer_id' => $validated['customer_id'],
            'tgl_jual' => $validated['tgl_jual'],
            'produk' => $validated['produk'],
            'variant' => $validated['variant'],
            'jumlah' => $jumlahTusuk,
            'cuaca' => $validated['cuaca'] ?? 'Cerah',
        ]);

        // 2. Simpan ke tabel Payment, Order, Order_item, Order_history (Tabel 3.2)
        $payment = Payment::create([
            'metode' => 'POS Tunai/QRIS',
            'nominal' => $totalHarga,
            'penerima' => 'Pentol Bakar 99',
            'pengirim' => $validated['nama_customer'],
            'bukti_bayar' => 'pos-' . $tiket . '.jpg',
            'ukuran_file' => 'POS Lapak',
            'Status' => 'Terverifikasi',
            'waktu_unggah' => date('d M Y · H:i') . ' WIB',
        ]);

        $order = Order::create([
            'tiket' => $tiket,
            'customer_id' => $validated['customer_id'],
            'nama_customer' => $validated['nama_customer'],
            'No_hp' => $request->input('No_hp', '0812-0000-0000'),
            'kanal' => 'POS Lapak',
            'metode_ambil' => 'Ambil di warung',
            'waktu_ambil' => date('d M Y, H:i') . ' WIB',
            'jam_pesan' => date('H:i') . ' WIB',
            'catatan' => "Transaksi POS Lapak: {$validated['produk']} - {$validated['variant']} ({$jumlahTusuk} tusuk)",
            'total_porsi' => $porsi,
            'total_tusuk' => $jumlahTusuk,
            'ringkasan_jumlah' => $jumlahTusuk . ' tusuk',
            'total_harga' => $totalHarga,
            'Status' => 'Selesai',
            'create_at' => now(),
            'Payment_id_Payment' => $payment->id_Payment,
        ]);

        $menu = MenuItem::where('produk', $validated['produk'])
            ->where('variant', $validated['variant'])
            ->first();

        OrderItem::create([
            'Menu_item_id_Menu_item' => $menu ? $menu->id_Menu_item : 1,
            'order_id_order' => $order->id_order,
            'nama_menu' => "{$validated['produk']} {$validated['variant']}",
            'produk' => $validated['produk'],
            'variant' => $validated['variant'],
            'jumlah' => $porsi,
            'jumlah_tusuk' => $jumlahTusuk,
            'harga_satuan' => $totalHarga,
            'Total_harga' => $totalHarga,
        ]);

        $hist = OrderHistory::create([
            'order_id' => $order->id_order,
            'Status' => 'Selesai',
            'catatan' => 'Pencatatan langsung POS Kasir di lapak',
            'Tgl_diubah' => now(),
            'Admin_id_Admin' => 1,
        ]);
        $order->Order_history_id_Order_history = $hist->id_Order_history;
        $order->save();

        // Hitung ulang skor SAW otomatis
        $service->recalculateSaw();

        return redirect()->route('pesanan')->with('success', "Transaksi POS ({$tiket} - {$validated['nama_customer']}, {$jumlahTusuk} tusuk) berhasil dicatat ke database MySQL dan skor SAW telah diperbarui.");
    }

    public function exportPesanan()
    {
        $orders = Order::with('payment')->orderByDesc('id_order')->get();
        $csv = "Tiket Pesanan,ID Pelanggan,Nama Pelanggan,No WhatsApp,Kanal,Waktu Ambil,Jumlah,Total Harga (Rp),Status Pesanan,Status Pembayaran\n";
        foreach ($orders as $o) {
            $statusBayar = $o->payment ? $o->payment->Status : '-';
            $csv .= "\"{$o->tiket}\",\"{$o->customer_id}\",\"{$o->nama_customer}\",\"{$o->No_hp}\",\"{$o->kanal}\",\"{$o->waktu_ambil}\",\"{$o->ringkasan_jumlah}\",{$o->total_harga},\"{$o->Status}\",\"{$statusBayar}\"\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="catatan-pesanan-pentol-bakar-99.csv"',
        ]);
    }
}

