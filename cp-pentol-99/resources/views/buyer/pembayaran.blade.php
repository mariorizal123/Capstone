@extends('layouts.buyer')

@section('title', 'Pembayaran QRIS — Pentol Bakar 99')
@section('tagline', 'Pembayaran & Verifikasi')
@section('step', '3')

@section('content')
    <div class="buyer-body">
        @if(session('success'))
            <div style="background:#E7F3EC;border:1px solid #B7DFC7;color:#2E6F4E;padding:12px 14px;border-radius:10px;font-size:12.5px;font-weight:600;margin-bottom:14px;">
                ✓ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background:#FEECEB;border:1px solid #F87171;color:#B91C1C;padding:12px 14px;border-radius:10px;font-size:12.5px;font-weight:600;margin-bottom:14px;">
                ✕ {{ session('error') }}
            </div>
        @endif

        <h1 style="font-size:24px;font-weight:800;letter-spacing:-0.025em;margin-bottom:4px;">Satu langkah lagi.</h1>
        <p style="font-size:13px;color:#7A7267;line-height:1.5;margin-bottom:12px;">
            Silakan scan QRIS dan unggah bukti transfer. Pesanan Anda akan langsung diproses.
        </p>

        <div style="margin-bottom:16px;">
            @php
                $st = $order->Status ?? 'Menunggu verifikasi';
                $stClass = match($st) {
                    'Selesai' => 'status-green',
                    'Proses', 'Sedang dibakar' => 'status-red',
                    'Tolak', 'Dibatalkan' => 'status-red',
                    default => 'status-yellow',
                };
            @endphp
            <span class="status-pill {{ $stClass }}">{{ $st }}</span>
        </div>

        @if($order->Status === 'Dibatalkan')
            <!-- Alert Pesanan Dibatalkan Pembeli -->
            <div style="background-color:#FCEAE4;border:1.5px solid #EAA092;border-radius:12px;padding:16px;margin-bottom:16px;">
                <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;">
                    <div style="width:26px;height:26px;border-radius:50%;background:#C7472D;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;flex-shrink:0;">
                        ✕
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:800;color:#C7472D;">Pesanan Dibatalkan Pembeli</div>
                        <div style="font-size:11.5px;color:#7A7267;margin-top:2px;">Pesanan ini telah dibatalkan sebelum dikonfirmasi oleh penjual. Stok telah dikembalikan ke warung.</div>
                    </div>
                </div>
            </div>
        @elseif($order->Status === 'Tolak' || !empty($order->alasan_ditolak))
            <!-- Alert Bukti / Pesanan Ditolak Penjual -->
            <div style="background-color:#FCEAE4;border:1.5px solid #EAA092;border-radius:12px;padding:16px;margin-bottom:16px;">
                <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;">
                    <div style="width:26px;height:26px;border-radius:50%;background:#C7472D;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;flex-shrink:0;">
                        ✕
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:800;color:#C7472D;">Bukti Pembayaran Ditolak Penjual</div>
                        <div style="font-size:11.5px;color:#7A7267;margin-top:2px;">Penjual telah memeriksa bukti bayar Anda dan memberikan alasan berikut:</div>
                    </div>
                </div>

                <div style="background:#FFFFFF;border-radius:8px;padding:12px 14px;border-left:3.5px solid #C7472D;margin-bottom:10px;">
                    <div style="font-size:10.5px;font-weight:700;color:#7A7267;text-transform:uppercase;letter-spacing:0.04em;">Alasan Penolakan:</div>
                    <div style="font-size:13px;font-weight:700;color:#1F1B18;margin-top:3px;">
                        "{{ $order->alasan_ditolak ?: 'Bukti pembayaran tidak sesuai atau mutasi belum masuk ke rekening warung.' }}"
                    </div>
                </div>

                <div style="font-size:11.5px;color:#7A7267;line-height:1.45;">
                    💡 Silakan upload ulang foto/screenshot bukti transfer yang valid dan sesuai nominal di bawah ini.
                </div>
            </div>
        @endif

        <!-- Card 1: Order ID & Total -->
        <div class="card" style="padding:18px;margin-bottom:14px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
                <span style="font-size:15px;font-weight:800;color:#1F1B18;">{{ $order->tiket }}</span>
                <button type="button" onclick="navigator.clipboard && navigator.clipboard.writeText('{{ $order->tiket }}'); alert('Kode tiket disalin: {{ $order->tiket }}');" style="background:#FAF7F2;border:1px solid #EAE3D8;border-radius:6px;padding:3px 8px;font-size:11px;font-weight:600;color:#7A7267;cursor:pointer;" title="Salin ID Tiket">
                    Salin
                </button>
            </div>
            <div style="font-size:12px;color:#7A7267;padding-bottom:12px;border-bottom:1px solid #F0EAE1;">
                {{ $order->nama_customer }} ({{ $order->No_hp }}) · {{ $order->total_porsi }} porsi ({{ $order->total_tusuk }} tusuk) · {{ $order->metode_ambil }}
            </div>

            @if($order->catatan)
                <div style="background-color:#FAF7F2;border-radius:8px;padding:8px 12px;margin-top:10px;font-size:12px;">
                    <strong style="color:#7A7267;">Catatan:</strong> <span style="font-style:italic;">"{{ $order->catatan }}"</span>
                </div>
            @endif

            <div style="padding-top:12px;">
                <div style="font-size:11.5px;color:#7A7267;margin-bottom:2px;">Total tagihan pembayaran</div>
                <div style="font-size:28px;font-weight:800;color:#C7472D;letter-spacing:-0.02em;">Rp{{ number_format($order->total_harga, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Card 2: Scan QR Pembayaran -->
        <div class="card" style="padding:18px;margin-bottom:16px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                <h2 style="font-size:15.5px;font-weight:800;">Scan QRIS Pembayaran</h2>
                <span class="status-pill status-green" style="font-size:10px;">QRIS Resmi</span>
            </div>

            <div style="display:flex;justify-content:center;margin-bottom:14px;">
                <img src="{{ asset('images/qr-demo.png') }}" alt="QR Pentol Bakar 99" style="width:196px;height:196px;object-fit:contain;border:1px solid #EAE3D8;border-radius:12px;padding:6px;background:#FFFFFF;">
            </div>

            <div style="text-align:center;margin-bottom:14px;">
                <div style="font-size:14px;font-weight:800;">Pentol Bakar 99 · Warung Pusat</div>
                <div style="font-size:12px;color:#9A9186;margin-top:2px;">NMID: ID10200392819 · Nominal: Rp{{ number_format($order->total_harga, 0, ',', '.') }}</div>
            </div>

            <div style="background-color:#FDF3DC;border-radius:10px;padding:12px 14px;">
                <div style="font-size:11.5px;font-weight:700;color:#8D571D;margin-bottom:2px;">Petunjuk Pembayaran:</div>
                <div style="font-size:11px;color:#9E692D;line-height:1.45;">
                    Scan QR di atas dengan aplikasi BCA, Mandiri, BRI, GoPay, OVO, Dana, atau ShopeePay. Pastikan nominal pembayaran sesuai.
                </div>
            </div>
        </div>

        <!-- Card 3: Bukti Pembayaran -->
        <div class="card" style="padding:18px;margin-bottom:16px;">
            @php $hasBukti = !empty($order->payment && $order->payment->bukti_bayar); @endphp

            @if($hasBukti)
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                    <div style="width:22px;height:22px;border-radius:50%;background:#E7F3EC;color:#2E6F4E;display:inline-flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;">
                        ✓
                    </div>
                    <div>
                        <div style="font-size:13.5px;font-weight:800;color:#2E6F4E;">Bukti Pembayaran Tersimpan</div>
                        <div style="font-size:11px;color:#9A9186;">{{ $order->payment->waktu_unggah ?? 'Baru saja diunggah' }}</div>
                    </div>
                </div>

                <div style="background-color:#FAF7F2;border:1px solid #EAE3D8;border-radius:10px;padding:12px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2E6F4E" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        <div>
                            <div style="font-size:12px;font-weight:700;">{{ $order->payment->bukti_bayar }}</div>
                            <div style="font-size:10.5px;color:#9A9186;">{{ $order->payment->ukuran_file ?? 'Gambar' }} · Status: {{ $order->payment->Status }}</div>
                        </div>
                    </div>
                </div>
            @else
                <div style="margin-bottom:12px;">
                    <div style="font-size:13.5px;font-weight:800;color:#1F1B18;margin-bottom:2px;">Unggah Bukti Transfer QRIS</div>
                    <div style="font-size:11.5px;color:#7A7267;">Kirim screenshot bukti bayar Anda untuk diverifikasi oleh kasir warung.</div>
                </div>
            @endif

            <!-- Form Upload / Ganti Bukti -->
            <form action="{{ route('pembayaran.upload', $order->id_order) }}" method="POST" enctype="multipart/form-data" id="uploadBuktiForm">
                @csrf
                <label for="buktiFileInput" class="btn-primary-brand" style="width:100%;padding:10px 14px;border-radius:9px;display:inline-flex;align-items:center;justify-content:center;gap:8px;cursor:pointer;font-size:13px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                    <span>{{ $hasBukti ? 'Ganti Bukti Transfer' : 'Pilih File & Unggah Bukti Bayar' }}</span>
                </label>
                <input type="file" name="bukti_file" id="buktiFileInput" accept="image/*" style="display:none;" onchange="document.getElementById('uploadBuktiForm').submit()">
            </form>
        </div>

        <!-- Action Links -->
        <a href="{{ route('lacak.tiket', ['tiket' => $order->tiket]) }}" class="btn-primary-brand" style="width:100%;padding:13px;font-size:14px;border-radius:11px;margin-bottom:10px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
            <span>Lacak Status Tiket Pesanan Sekarang →</span>
        </a>

        @if($order->Status === 'Menunggu verifikasi')
            <form action="{{ route('pesanan.pembeli.batal', $order->id_order) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok yang Anda pesan akan dikembalikan.');" style="margin-bottom:14px;">
                @csrf
                <button type="submit" class="btn-outline-white" style="width:100%;color:#C7472D;border:1.5px solid #F0C2BA;background:#FFFFFF;padding:10px;font-size:12.5px;font-weight:700;border-radius:10px;justify-content:center;cursor:pointer;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    <span>Batalkan Pesanan (Belum Dikonfirmasi)</span>
                </button>
            </form>
        @endif

        <div style="text-align:center;margin-bottom:20px;">
            <a href="{{ route('katalog') }}" style="font-size:12px;color:#7A7267;">← Kembali ke katalog menu</a>
        </div>
    </div>

    <footer class="buyer-footer">
        <div style="margin-bottom:8px;display:flex;justify-content:center;gap:14px;font-size:11.5px;font-weight:600;">
            <a href="{{ route('katalog') }}" style="color:#C7472D;">Katalog Menu</a>
            <span style="color:#D6CFC4;">•</span>
            <a href="{{ route('pesanan.pembeli') }}" style="color:#C7472D;">Keranjang</a>
            <span style="color:#D6CFC4;">•</span>
            <a href="{{ route('lacak.tiket') }}" style="color:#C7472D;">Tracking Tiket</a>
            <span style="color:#D6CFC4;">•</span>
            <a href="{{ route('dashboard') }}" style="color:#7A7267;">Ruang Penjual</a>
        </div>
        <div>Pentol Bakar 99 · Semakin HOT, Semakin AHHH.</div>
        <div>Hangat dari bara api, nikmat sampai tusuk terakhir.</div>
    </footer>
@endsection
