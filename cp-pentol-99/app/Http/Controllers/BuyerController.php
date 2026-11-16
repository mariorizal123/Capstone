<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PeringkatSaw;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    public function katalog()
    {
        // Urutkan produk berdasarkan peringkat SAW (produk terlaris berada di urutan teratas)
        $allMenus = MenuItem::orderBy('peringkat_saw', 'asc')
            ->orderBy('id_Menu_item', 'asc')
            ->get();

        // 3 Produk Paling Terlaris dari SAW
        $topSellerMenus = $allMenus->filter(function ($m) {
            return $m->peringkat_saw !== null && $m->peringkat_saw <= 3;
        })->take(3);

        // Keranjang mandiri dari session pembeli (default kosong, non-demo)
        $cart = session('buyer_cart', []);

        return view('buyer.katalog', compact('allMenus', 'topSellerMenus', 'cart'));
    }

    public function saveCart(Request $request)
    {
        $items = $request->input('items', []);
        $cleanCart = [];

        if (!empty($items)) {
            $menuIds = array_keys($items);
            $menus = MenuItem::whereIn('id_Menu_item', $menuIds)->get()->keyBy('id_Menu_item');

            foreach ($items as $menuId => $qty) {
                $q = (int) $qty;
                if ($q > 0 && isset($menus[$menuId])) {
                    $m = $menus[$menuId];
                    $maxPorsi = intdiv(max(0, $m->Stok), max(1, $m->isi_tusuk));
                    // Batasi agar tidak bisa melebihi stok yang ada
                    $finalQty = min($q, $maxPorsi);
                    if ($finalQty > 0) {
                        $cleanCart[(int) $menuId] = $finalQty;
                    }
                }
            }
        }

        session(['buyer_cart' => $cleanCart]);

        if (empty($cleanCart)) {
            return redirect()->route('katalog')->with('error', 'Silakan pilih menu dan atur jumlah sebelum melanjutkan.');
        }

        return redirect()->route('pesanan.pembeli');
    }

    public function ringkasan()
    {
        $cart = session('buyer_cart', []);
        if (empty($cart)) {
            return redirect()->route('katalog')->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih menu.');
        }

        $menuIds = array_keys($cart);
        $menus = MenuItem::whereIn('id_Menu_item', $menuIds)->get()->keyBy('id_Menu_item');

        $cartItems = [];
        $totalPorsi = 0;
        $totalHarga = 0;

        foreach ($cart as $id => $qty) {
            if (isset($menus[$id]) && $qty > 0) {
                $m = $menus[$id];
                $maxPorsi = intdiv(max(0, $m->Stok), max(1, $m->isi_tusuk));
                $finalQty = min((int) $qty, $maxPorsi);

                if ($finalQty > 0) {
                    $sub = $m->Harga * $finalQty;
                    $cartItems[] = [
                        'menu' => $m,
                        'qty' => $finalQty,
                        'max_porsi' => $maxPorsi,
                        'subtotal' => $sub,
                    ];
                    $totalPorsi += $finalQty;
                    $totalHarga += $sub;
                }
            }
        }

        if (empty($cartItems)) {
            return redirect()->route('katalog')->with('error', 'Maaf, stok untuk menu yang Anda pilih saat ini sedang habis.');
        }

        $totalTusuk = (int) round($totalHarga / 1000);

        return view('buyer.ringkasan', compact('cartItems', 'totalPorsi', 'totalTusuk', 'totalHarga'));
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'nama_customer' => 'required|string|max:100',
            'No_hp' => 'required|string|max:30',
            'catatan' => 'nullable|string',
            'waktu_ambil' => 'nullable|string|max:80',
            'qty' => 'required|array',
        ]);

        $qtyMap = $request->input('qty', []);
        $menus = MenuItem::whereIn('id_Menu_item', array_keys($qtyMap))->get()->keyBy('id_Menu_item');

        $totalPorsi = 0;
        $totalHarga = 0;
        $itemsToCreate = [];

        foreach ($qtyMap as $menuId => $qty) {
            $q = (int) $qty;
            if ($q > 0 && isset($menus[$menuId])) {
                $m = $menus[$menuId];
                $neededTusuk = $q * ($m->isi_tusuk ?: 5);

                // Validasi ketat: stok harus sesuai database & tidak boleh melebihi stok
                if ($neededTusuk > $m->Stok) {
                    $maxPorsi = intdiv(max(0, $m->Stok), max(1, $m->isi_tusuk));
                    return back()->withInput()->with('error', "Stok untuk '{$m->Nama_menu}' tidak mencukupi. Tersedia: {$m->Stok} tusuk ({$maxPorsi} porsi).");
                }

                $sub = $m->Harga * $q;
                $totalPorsi += $q;
                $totalHarga += $sub;
                $itemsToCreate[] = [
                    'menu' => $m,
                    'qty' => $q,
                    'tusuk' => $neededTusuk,
                    'subtotal' => $sub,
                ];
            }
        }

        if ($totalPorsi === 0 || empty($itemsToCreate)) {
            return redirect()->route('katalog')->with('error', 'Pesanan kosong. Silakan pilih menu.');
        }

        $totalTusuk = (int) round($totalHarga / 1000);

        // Buat Kode Tiket Baru yang unik
        $dateCode = date('dmy');
        do {
            $randNum = rand(100, 999);
            $tiket = "PB-{$dateCode}-{$randNum}";
        } while (Order::where('tiket', $tiket)->exists());

        // Buat data pembayaran di tabel payment
        $payment = Payment::create([
            'metode' => 'QRIS',
            'nominal' => $totalHarga,
            'penerima' => 'Pentol Bakar 99',
            'pengirim' => $validated['nama_customer'],
            'bukti_bayar' => null,
            'ukuran_file' => '-',
            'Status' => 'Menunggu bukti bayar',
            'waktu_unggah' => '-',
        ]);

        // Buat pesanan baru di tabel order
        $order = Order::create([
            'tiket' => $tiket,
            'customer_id' => sprintf('CUST%04d', rand(100, 999)),
            'nama_customer' => $validated['nama_customer'],
            'No_hp' => $validated['No_hp'],
            'kanal' => 'Online QRIS',
            'metode_ambil' => 'Ambil di warung',
            'waktu_ambil' => $validated['waktu_ambil'] ?: (date('d M Y') . ' · ' . date('H:i', strtotime('+30 minutes')) . ' WIB'),
            'jam_pesan' => date('H:i') . ' WIB',
            'catatan' => $validated['catatan'] ?: null,
            'total_porsi' => $totalPorsi,
            'total_tusuk' => $totalTusuk,
            'ringkasan_jumlah' => $totalPorsi . ' porsi',
            'total_harga' => $totalHarga,
            'Status' => 'Menunggu verifikasi',
            'create_at' => now(),
            'Payment_id_Payment' => $payment->id_Payment,
        ]);

        // Buat item pesanan & potong stok menu_item secara otomatis
        foreach ($itemsToCreate as $row) {
            $m = $row['menu'];
            OrderItem::create([
                'Menu_item_id_Menu_item' => $m->id_Menu_item,
                'order_id_order' => $order->id_order,
                'nama_menu' => $m->Nama_menu,
                'produk' => $m->produk,
                'variant' => $m->variant,
                'jumlah' => $row['qty'],
                'jumlah_tusuk' => $row['tusuk'],
                'harga_satuan' => $m->Harga,
                'Total_harga' => $row['subtotal'],
            ]);

            // Update stok otomatis di database
            $m->decrement('Stok', $row['tusuk']);
            if ($m->Stok <= 0) {
                $m->Stok = 0;
                $m->is_available = false;
                $m->save();
            }
        }

        // Simpan riwayat pesanan awal
        $noteHistory = 'Pesanan baru dibuat oleh pembeli melalui katalog web.';
        if (!empty($order->catatan)) {
            $noteHistory .= ' Catatan: ' . $order->catatan;
        }

        $hist = OrderHistory::create([
            'order_id' => $order->id_order,
            'Status' => 'Menunggu verifikasi',
            'catatan' => $noteHistory,
            'Tgl_diubah' => now(),
            'Admin_id_Admin' => 1,
        ]);
        $order->Order_history_id_Order_history = $hist->id_Order_history;
        $order->save();

        // Bersihkan keranjang belanja
        session()->forget('buyer_cart');
        session(['active_order_tiket' => $order->tiket]);

        return redirect()->route('pembayaran.pembeli', ['tiket' => $order->tiket])
            ->with('success', "Pesanan {$order->tiket} berhasil dibuat! Silakan lakukan pembayaran dan unggah bukti transfer.");
    }

    public function pembayaran(Request $request)
    {
        $tiket = $request->query('tiket', session('active_order_tiket'));
        $order = null;

        if ($tiket) {
            $order = Order::with(['items', 'payment', 'histories'])->where('tiket', $tiket)->first();
        }

        if (!$order) {
            $order = Order::with(['items', 'payment', 'histories'])->latest('id_order')->first();
        }

        return view('buyer.pembayaran', compact('order'));
    }

    public function uploadBukti(Request $request, $id)
    {
        $order = Order::with(['payment', 'items.menuItem'])->findOrFail($id);
        $request->validate([
            'bukti_file' => 'required|file|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $file = $request->file('bukti_file');
        $sizeKb = round($file->getSize() / 1024);
        $ext = strtolower($file->getClientOriginalExtension());
        $filename = 'bukti-' . $order->tiket . '-' . time() . '.' . $ext;
        $file->move(public_path('uploads/bukti'), $filename);

        if ($order->payment) {
            $order->payment->bukti_bayar = $filename;
            $order->payment->ukuran_file = strtoupper($ext) . ' · ' . $sizeKb . ' KB';
            $order->payment->Status = 'Sudah diunggah';
            $order->payment->waktu_unggah = date('d F Y · H:i') . ' WIB';
            $order->payment->save();
        }

        // Jika sebelumnya pesanan ditolak, kembalikan status ke Menunggu verifikasi
        if ($order->Status === 'Tolak') {
            $order->Status = 'Menunggu verifikasi';
            $order->alasan_ditolak = null;
            $order->save();

            // Potong kembali stok menu yang sebelumnya dikembalikan saat ditolak
            foreach ($order->items as $item) {
                $menu = $item->menuItem ?? MenuItem::find($item->Menu_item_id_Menu_item);
                if ($menu) {
                    $menu->decrement('Stok', (int) ($item->jumlah_tusuk ?: ($item->jumlah * 5)));
                    if ($menu->Stok <= 0) {
                        $menu->Stok = 0;
                        $menu->is_available = false;
                        $menu->save();
                    }
                }
            }
        }

        // Catat riwayat unggah bukti
        OrderHistory::create([
            'order_id' => $order->id_order,
            'Status' => 'Menunggu verifikasi',
            'catatan' => "Pembeli mengunggah bukti pembayaran ({$filename}). Menunggu verifikasi penjual.",
            'Tgl_diubah' => now(),
            'Admin_id_Admin' => 1,
        ]);

        return redirect()->route('pembayaran.pembeli', ['tiket' => $order->tiket])
            ->with('success', "Bukti transfer {$filename} ({$sizeKb} KB) berhasil diunggah! Pesanan Anda sedang diverifikasi penjual.");
    }

    public function lacakTiket(Request $request)
    {
        $kode = trim((string) $request->query('tiket', session('active_order_tiket', '')));
        $order = null;

        if ($kode !== '') {
            $order = Order::with(['items', 'payment', 'histories'])
                ->where('tiket', $kode)
                ->orWhere('tiket', strtoupper($kode))
                ->orWhere('nama_customer', 'like', "%{$kode}%")
                ->orWhere('No_hp', 'like', "%{$kode}%")
                ->latest('id_order')
                ->first();
        }

        // Sesuai permintaan, jangan tampilkan daftar pesanan warung lain di sisi pembeli (mencegah penipuan/kebocoran data)
        return view('buyer.lacak', compact('order', 'kode'));
    }

    public function selesaiPesanan(Request $request, $id)
    {
        $order = Order::with(['payment'])->findOrFail($id);

        // Pembeli hanya boleh mengupdate status menjadi 'Selesai'
        if ($order->Status === 'Selesai') {
            return redirect()->route('lacak.tiket', ['tiket' => $order->tiket])
                ->with('success', "Pesanan {$order->tiket} memang sudah berstatus Selesai.");
        }

        if (in_array($order->Status, ['Tolak', 'Dibatalkan'])) {
            return redirect()->route('lacak.tiket', ['tiket' => $order->tiket])
                ->with('error', "Pesanan {$order->tiket} tidak dapat diselesaikan karena telah {$order->Status}.");
        }

        $order->Status = 'Selesai';
        if ($order->payment && $order->payment->Status !== 'Terverifikasi') {
            $order->payment->Status = 'Terverifikasi';
            $order->payment->save();
        }
        $order->save();

        OrderHistory::create([
            'order_id' => $order->id_order,
            'Status' => 'Selesai',
            'catatan' => 'Pesanan telah diselesaikan / dikonfirmasi diterima oleh pembeli.',
            'Tgl_diubah' => now(),
            'Admin_id_Admin' => 1,
        ]);

        return redirect()->route('lacak.tiket', ['tiket' => $order->tiket])
            ->with('success', "Terima kasih! Pesanan {$order->tiket} telah Anda tandai Selesai. Selamat menikmati sajian Pentol Bakar 99!");
    }

    public function batalPesanan(Request $request, $id)
    {
        $order = Order::with(['payment', 'items.menuItem'])->findOrFail($id);

        // Batalkan pesanan HANYA jika pesanan belum dikonfirmasi oleh penjual
        if ($order->Status !== 'Menunggu verifikasi') {
            return redirect()->route('lacak.tiket', ['tiket' => $order->tiket])
                ->with('error', "Pesanan {$order->tiket} tidak dapat dibatalkan karena sudah dikonfirmasi atau sedang diproses oleh penjual ({$order->Status}).");
        }

        $order->Status = 'Dibatalkan';
        $order->alasan_ditolak = 'Dibatalkan sendiri oleh pembeli sebelum dikonfirmasi oleh penjual.';
        if ($order->payment) {
            $order->payment->Status = 'Dibatalkan';
            $order->payment->save();
        }
        $order->save();

        // Kembalikan stok produk ke menu_item secara otomatis
        foreach ($order->items as $item) {
            $menu = $item->menuItem ?? MenuItem::find($item->Menu_item_id_Menu_item);
            if ($menu) {
                $menu->increment('Stok', (int) ($item->jumlah_tusuk ?: ($item->jumlah * 5)));
                if ($menu->Stok > 0 && !$menu->is_available) {
                    $menu->is_available = true;
                    $menu->save();
                }
            }
        }

        OrderHistory::create([
            'order_id' => $order->id_order,
            'Status' => 'Dibatalkan',
            'catatan' => 'Pesanan dibatalkan secara mandiri oleh pembeli sebelum dikonfirmasi oleh penjual. Stok menu telah dikembalikan ke warung.',
            'Tgl_diubah' => now(),
            'Admin_id_Admin' => 1,
        ]);

        return redirect()->route('lacak.tiket', ['tiket' => $order->tiket])
            ->with('success', "Pesanan {$order->tiket} berhasil dibatalkan. Stok pentol telah otomatis dikembalikan ke sistem warung.");
    }
}
