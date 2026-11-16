@extends('layouts.buyer')

@section('title', 'Lacak Tiket Pesanan — Pentol Bakar 99')
@section('tagline', 'Status & Struk Tiket')
@section('step', '4')

@section('content')
<div class="buyer-body">
    <!-- Session Flash Messages -->
    @if(session('success'))
        <div class="no-print" style="background:#E7F3EC;border:1px solid #B7DFC7;color:#2E6F4E;padding:12px 14px;border-radius:10px;font-size:12.5px;font-weight:600;margin-bottom:14px;">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="no-print" style="background:#FEECEB;border:1px solid #F87171;color:#B91C1C;padding:12px 14px;border-radius:10px;font-size:12.5px;font-weight:600;margin-bottom:14px;">
            ✕ {{ session('error') }}
        </div>
    @endif

    <!-- Search Bar Section (Hidden on Print) -->
    <div class="no-print" style="margin-bottom:18px;">
        <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.02em;margin-bottom:4px;">Tracking Tiket Pesanan</h1>
        <p style="font-size:12.5px;color:#7A7267;margin-bottom:12px;">
            Masukkan kode tiket atau nomor WhatsApp Anda untuk memantau status pesanan.
        </p>

        <form action="{{ route('lacak.tiket') }}" method="GET" style="display:flex;gap:8px;margin-bottom:12px;">
            <div style="position:relative;flex:1;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9A9186" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="text" name="tiket" value="{{ $kode }}" placeholder="Masukkan Kode Tiket (Contoh: PB-091126-101) atau No. WA" class="form-input" style="padding-left:36px;font-size:13px;font-weight:600;" required>
            </div>
            <button type="submit" class="btn-primary-brand" style="padding:0 18px;font-size:13px;border-radius:10px;white-space:nowrap;">
                Lacak
            </button>
        </form>

        @if(session('active_order_tiket'))
            <div style="display:flex;align-items:center;gap:6px;">
                <span style="font-size:11px;color:#7A7267;">Pesanan Anda saat ini:</span>
                <a href="{{ route('lacak.tiket', ['tiket' => session('active_order_tiket')]) }}" style="font-size:11px;font-weight:700;color:#C7472D;background:#FBECE5;padding:2px 8px;border-radius:6px;text-decoration:none;">
                    {{ session('active_order_tiket') }}
                </a>
            </div>
        @endif
    </div>

    @if($order)
        @php
            $rawStatus = $order->Status ?? 'Menunggu verifikasi';
            $isMenunggu = in_array(strtolower($rawStatus), ['menunggu verifikasi', 'menunggu pembayaran']);
            $isBakar = in_array(strtolower($rawStatus), ['proses', 'sedang dibakar', 'dibakar']);
            $isSelesai = strtolower($rawStatus) === 'selesai' || in_array(strtolower($rawStatus), ['selesai disiapkan']);
            $isSiap = in_array(strtolower($rawStatus), ['siap diambil', 'siap']);
            $isBatal = in_array(strtolower($rawStatus), ['dibatalkan', 'batal']);
            $isTolak = in_array(strtolower($rawStatus), ['tolak', 'ditolak']);

            $pillClass = match(true) {
                $isSelesai => 'status-green',
                $isSiap => 'status-green',
                $isBakar => 'status-red',
                $isTolak, $isBatal => 'status-red',
                default => 'status-yellow',
            };

            $pillLabel = match(true) {
                $isSelesai => 'Pesanan Selesai ✓',
                $isSiap => 'Siap Diambil di Warung 🍗',
                $isBakar => 'Sedang Dibakar di Warung 🔥',
                $isBatal => 'Pesanan Dibatalkan Pembeli',
                $isTolak => 'Pesanan Ditolak Penjual',
                default => 'Menunggu Verifikasi Penjual',
            };
        @endphp

        @if($isBatal)
            <!-- Alert Pesanan Dibatalkan Pembeli -->
            <div class="no-print" style="background-color:#FCEAE4;border:1.5px solid #EAA092;border-radius:12px;padding:16px;margin-bottom:16px;">
                <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;">
                    <div style="width:28px;height:28px;border-radius:50%;background:#C7472D;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex-shrink:0;">
                        ✕
                    </div>
                    <div>
                        <div style="font-size:14.5px;font-weight:800;color:#C7472D;">Pesanan Dibatalkan</div>
                        <div style="font-size:11.5px;color:#7A7267;margin-top:2px;">Pesanan ini telah dibatalkan oleh pembeli sebelum dikonfirmasi oleh penjual. Stok menu telah dikembalikan ke sistem warung.</div>
                    </div>
                </div>

                <div style="display:flex;gap:8px;">
                    <a href="{{ route('katalog') }}" class="btn-primary-brand" style="flex:1;justify-content:center;font-size:12.5px;padding:10px;text-decoration:none;">
                        <span>Pesan Menu Baru di Katalog</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        @elseif($isTolak)
            <!-- Alert Alasan Penolakan dari Penjual -->
            <div class="no-print" style="background-color:#FCEAE4;border:1.5px solid #EAA092;border-radius:12px;padding:16px;margin-bottom:16px;">
                <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;">
                    <div style="width:28px;height:28px;border-radius:50%;background:#C7472D;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex-shrink:0;">
                        ✕
                    </div>
                    <div>
                        <div style="font-size:14.5px;font-weight:800;color:#C7472D;">Pembayaran / Pesanan Ditolak</div>
                        <div style="font-size:11.5px;color:#7A7267;margin-top:2px;">Penjual telah memeriksa pesanan Anda dan memberikan catatan penolakan:</div>
                    </div>
                </div>

                <div style="background:#FFFFFF;border-radius:8px;padding:12px 14px;border-left:3.5px solid #C7472D;margin-bottom:12px;">
                    <div style="font-size:10.5px;font-weight:700;color:#7A7267;text-transform:uppercase;letter-spacing:0.04em;">Pesan Alasan Penolakan:</div>
                    <div style="font-size:13px;font-weight:700;color:#1F1B18;margin-top:3px;">
                        "{{ $order->alasan_ditolak ?: 'Bukti pembayaran tidak sesuai atau mutasi belum masuk ke rekening warung.' }}"
                    </div>
                </div>

                <div style="display:flex;gap:8px;">
                    <a href="{{ route('pembayaran.pembeli', ['tiket' => $order->tiket]) }}" class="btn-primary-brand" style="flex:1;justify-content:center;font-size:12.5px;padding:10px;text-decoration:none;">
                        <span>Unggah Ulang Bukti Bayar</span>
                        <span>→</span>
                    </a>
                    <a href="https://wa.me/6281200002407?text=Halo%20Pentol%20Bakar%2099,%20saya%20ingin%20konfirmasi%20tiket%20{{ $order->tiket }}%20yang%20ditolak" target="_blank" class="btn-outline-white" style="justify-content:center;font-size:12.5px;padding:10px;text-decoration:none;">
                        Hubungi Kasir
                    </a>
                </div>
            </div>
        @endif

        <!-- ==============================================================
             MINIMALIST 1-CARD TICKET RECEIPT (Tampil Rapi di Layar & Cetak)
             ============================================================== -->
        <div class="ticket-receipt-card" id="printableTicket">
            <!-- Brand Header -->
            <div style="text-align:center;padding-bottom:12px;border-bottom:1.5px dashed #D6CFC4;">
                <div style="font-size:18px;font-weight:800;color:#1F1B18;letter-spacing:-0.02em;">PENTOL BAKAR 99</div>
                <div style="font-size:11px;font-weight:600;color:#C7472D;margin-top:1px;">SEMAKIN HOT, SEMAKIN AHHH</div>
                <div style="font-size:10.5px;color:#7A7267;margin-top:3px;">Warung Pusat · Jl. Soekarno Hatta No. 18, Malang</div>
            </div>

            <!-- Ticket & Customer Info -->
            <div style="padding:12px 0;border-bottom:1.5px dashed #D6CFC4;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <span style="font-size:11px;color:#7A7267;">KODE TIKET:</span>
                    <strong style="font-size:15px;color:#C7472D;letter-spacing:0.02em;">{{ $order->tiket }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <span style="font-size:11px;color:#7A7267;">WAKTU PESAN:</span>
                    <span style="font-size:11.5px;font-weight:600;color:#1F1B18;">{{ $order->jam_pesan ?? date('H:i') . ' WIB' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <span style="font-size:11px;color:#7A7267;">PEMESAN:</span>
                    <span style="font-size:11.5px;font-weight:700;color:#1F1B18;">{{ $order->nama_customer }} ({{ $order->No_hp }})</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:11px;color:#7A7267;">STATUS PESANAN:</span>
                    <span class="status-pill {{ $pillClass }}" style="font-size:10px;padding:2px 8px;">{{ $pillLabel }}</span>
                </div>
            </div>

            <!-- Items Table -->
            <div style="padding:12px 0;border-bottom:1.5px dashed #D6CFC4;">
                <div style="font-size:11px;font-weight:700;color:#7A7267;text-transform:uppercase;margin-bottom:8px;">RINCIAN MENU</div>
                <table style="width:100%;font-size:12px;border-collapse:collapse;">
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td style="padding:4px 0;font-weight:700;color:#1F1B18;">
                                    {{ $item->nama_menu }}
                                    <div style="font-size:10.5px;color:#7A7267;font-weight:normal;">
                                        {{ $item->jumlah }} porsi ({{ $item->jumlah_tusuk }} tusuk) × Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td style="padding:4px 0;text-align:right;font-weight:800;color:#1F1B18;vertical-align:top;">
                                    Rp{{ number_format($item->Total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Total Price -->
            <div style="padding:12px 0;border-bottom:1.5px dashed #D6CFC4;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                    <span style="font-size:11.5px;color:#7A7267;">Total Porsi & Tusuk:</span>
                    <span style="font-size:12px;font-weight:700;">{{ $order->total_porsi }} porsi ({{ $order->total_tusuk }} tusuk)</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                    <span style="font-size:11.5px;color:#7A7267;">Metode Pembayaran:</span>
                    <span style="font-size:12px;font-weight:700;">{{ $order->kanal ?? 'Online QRIS' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding-top:4px;">
                    <strong style="font-size:13.5px;color:#1F1B18;">TOTAL TAGIHAN:</strong>
                    <strong style="font-size:18px;color:#C7472D;">Rp{{ number_format($order->total_harga, 0, ',', '.') }}</strong>
                </div>
            </div>

            <!-- Pickup Details & Buyer Notes -->
            <div style="padding:12px 0;border-bottom:1.5px dashed #D6CFC4;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px;">
                    <span style="font-size:11px;color:#7A7267;">JADWAL AMBIL:</span>
                    <span style="font-size:11.5px;font-weight:700;color:#1F1B18;text-align:right;">{{ $order->waktu_ambil }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px;">
                    <span style="font-size:11px;color:#7A7267;">LOKASI WARUNG:</span>
                    <span style="font-size:11.5px;color:#1F1B18;text-align:right;">Pentol Bakar 99 · Warung Pusat</span>
                </div>
                <div style="margin-top:8px;background:#FAF7F2;border-radius:6px;padding:8px 10px;">
                    <div style="font-size:10px;font-weight:700;color:#7A7267;text-transform:uppercase;">CATATAN PEMBELI:</div>
                    <div style="font-size:11.5px;color:#1F1B18;font-style:italic;margin-top:2px;">
                        {{ $order->catatan ?: 'Tidak ada catatan khusus.' }}
                    </div>
                </div>

                @if($isTolak)
                    <div style="margin-top:8px;background:#FCEAE4;border-radius:6px;padding:8px 10px;border-left:3px solid #C7472D;">
                        <div style="font-size:10px;font-weight:700;color:#C7472D;text-transform:uppercase;">CATATAN PENOLAKAN DARI PENJUAL:</div>
                        <div style="font-size:11.5px;color:#1F1B18;font-weight:700;margin-top:2px;">
                            "{{ $order->alasan_ditolak ?: 'Bukti pembayaran tidak sesuai atau tidak valid.' }}"
                        </div>
                    </div>
                @endif
            </div>

            <!-- Receipt Footer / Verification Text -->
            <div style="text-align:center;padding-top:12px;">
                <div style="font-size:11px;font-weight:700;color:#1F1B18;">TERIMA KASIH ATAS PESANAN ANDA!</div>
                <div style="font-size:10px;color:#9A9186;margin-top:3px;">
                    Tunjukkan struk / kode tiket ini kepada kasir saat mengambil pentol di warung.
                </div>
            </div>
        </div>

        <!-- Progress Timeline (Interactive on Screen) -->
        <div class="card no-print" style="padding:18px;margin-bottom:14px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <h2 style="font-size:14.5px;font-weight:800;">Status Terkini di Dapur</h2>
                <span class="status-pill {{ $pillClass }} track-pulse" style="font-size:10px;">{{ $pillLabel }}</span>
            </div>

            <div class="track-timeline">
                <!-- Step 1: Pesanan Dibuat -->
                <div class="track-timeline-item done">
                    <div class="track-timeline-line"></div>
                    <div class="track-timeline-node">✓</div>
                    <div style="font-size:13px;font-weight:700;color:#1F1B18;">Pesanan Diterima Sistem</div>
                    <div style="font-size:11px;color:#7A7267;margin-top:2px;">
                        Tercatat di antrean warung pada {{ $order->jam_pesan ?? '14:32 WIB' }}.
                    </div>
                </div>

                <!-- Step 2: Verifikasi Pembayaran -->
                @php
                    $step2Done = !$isMenunggu && !$isTolak;
                    $step2Active = $isMenunggu;
                @endphp
                <div class="track-timeline-item {{ $step2Done ? 'done' : ($step2Active ? 'active' : '') }}">
                    <div class="track-timeline-line"></div>
                    <div class="track-timeline-node">{{ $step2Done ? '✓' : '2' }}</div>
                    <div style="font-size:13px;font-weight:700;color:{{ $step2Active ? '#C7472D' : '#1F1B18' }};">
                        Pemeriksaan Bukti QRIS
                    </div>
                    <div style="font-size:11px;color:#7A7267;margin-top:2px;">
                        @if($isMenunggu)
                            Bukti transfer sedang diverifikasi oleh kasir warung.
                        @elseif($isTolak)
                            <span style="color:#C7472D;font-weight:600;">Bukti transfer ditolak oleh penjual.</span>
                        @else
                            Bukti transfer valid dan terverifikasi lunas.
                        @endif
                    </div>
                </div>

                <!-- Step 3: Proses Pembakaran -->
                @php
                    $step3Done = $isSelesai;
                    $step3Active = $isBakar;
                @endphp
                <div class="track-timeline-item {{ $step3Done ? 'done' : ($step3Active ? 'active' : '') }}">
                    <div class="track-timeline-line"></div>
                    <div class="track-timeline-node">{{ $step3Done ? '✓' : '3' }}</div>
                    <div style="font-size:13px;font-weight:700;color:{{ $step3Active ? '#C7472D' : '#1F1B18' }};">
                        Pentol Sedang Dibakar di Atas Bara
                    </div>
                    <div style="font-size:11px;color:#7A7267;margin-top:2px;">
                        Dibakar dengan bumbu khas Pentol Bakar 99 (estimasi ±15–20 menit).
                    </div>
                </div>

                <!-- Step 4: Siap Diambil / Selesai -->
                <div class="track-timeline-item {{ $isSelesai ? 'done' : '' }}">
                    <div class="track-timeline-node">{{ $isSelesai ? '✓' : '4' }}</div>
                    <div style="font-size:13px;font-weight:700;color:{{ $isSelesai ? '#2E6F4E' : '#9A9186' }};">
                        Siap Diambil di Warung
                    </div>
                    <div style="font-size:11px;color:#7A7267;margin-top:2px;">
                        @if($isSelesai)
                            <strong style="color:#2E6F4E;">Pesanan Anda sudah matang dan siap diserahkan di Warung Pusat!</strong>
                        @else
                            Jadwal pengambilan: <strong>{{ $order->waktu_ambil }}</strong>.
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons (Screen View) -->
        <div class="no-print" style="display:flex;flex-direction:column;gap:9px;margin-bottom:24px;">

            <!-- Tombol Selesai oleh Pembeli (Hanya Selesai, bisa dilakukan walau bukan penjual yg update) -->
            @if($order->Status !== 'Selesai' && !in_array($order->Status, ['Tolak', 'Dibatalkan']))
                <form action="{{ route('pesanan.pembeli.selesai', $order->id_order) }}" method="POST" onsubmit="return confirm('Apakah pesanan sudah Anda terima di warung? Klik OK untuk menyelesaikan pesanan ini.');" style="margin:0;">
                    @csrf
                    <button type="submit" class="track-action-btn btn-primary-brand" style="width:100%;background:#2E6F4E;border:none;padding:13px;font-size:14px;font-weight:800;border-radius:10px;justify-content:center;cursor:pointer;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Konfirmasi Pesanan Diterima (Tandai Selesai)</span>
                    </button>
                </form>
            @endif

            <!-- Tombol Batalkan Pesanan oleh Pembeli (HANYA jika pesanan belum dikonfirmasi penjual) -->
            @if($order->Status === 'Menunggu verifikasi')
                <form action="{{ route('pesanan.pembeli.batal', $order->id_order) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok menu yang Anda pesan akan dikembalikan ke warung.');" style="margin:0;">
                    @csrf
                    <button type="submit" class="track-action-btn btn-outline-white" style="width:100%;color:#C7472D;border:1.5px solid #F0C2BA;background:#FFFFFF;padding:11px;font-size:13px;font-weight:700;border-radius:10px;justify-content:center;cursor:pointer;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        <span>Batalkan Pesanan (Belum Dikonfirmasi Penjual)</span>
                    </button>
                </form>
            @elseif(!in_array($order->Status, ['Selesai', 'Tolak', 'Dibatalkan']))
                <div style="font-size:11.5px;color:#7A7267;background:#FAF7F2;border:1px dashed #E5DEC9;border-radius:9px;padding:9px 12px;text-align:center;">
                    🔒 Pesanan sudah dikonfirmasi / sedang dibakar oleh penjual sehingga tidak dapat dibatalkan.
                </div>
            @endif

            @if($order->Status === 'Selesai')
                <div style="font-size:13px;color:#2E6F4E;background:#E7F3EC;border:1px solid #B7DFC7;border-radius:10px;padding:12px;text-align:center;font-weight:700;display:flex;align-items:center;justify-content:center;gap:6px;">
                    <span>✓</span>
                    <span>Pesanan Telah Selesai. Terima kasih telah memesan di Pentol Bakar 99!</span>
                </div>
            @endif

            <!-- Tombol Cetak Tiket Minimalis -->
            <button type="button" onclick="window.print()" class="track-action-btn btn-primary-brand" style="width:100%;padding:12px;font-size:14px;border-radius:10px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                <span>Cetak Struk Tiket (1 Card Minimalis)</span>
            </button>

            <a href="https://wa.me/6281200002407?text=Halo%20Pentol%20Bakar%2099,%20saya%20ingin%20menanyakan%20status%20pesanan%20dengan%20tiket%20{{ $order->tiket }}" target="_blank" class="track-action-btn" style="background:#25D366;color:#FFFFFF;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
                <span>Hubungi Penjual via WhatsApp</span>
            </a>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:9px;">
                <a href="{{ route('katalog') }}" class="track-action-btn" style="background:#F6F1E9;color:#1F1B18;border:1px solid #EAE3D8;">
                    <span>+ Pesan Menu Baru</span>
                </a>
                <a href="{{ route('pembayaran.pembeli', ['tiket' => $order->tiket]) }}" class="track-action-btn" style="background:#F6F1E9;color:#1F1B18;border:1px solid #EAE3D8;">
                    <span>Bukti Bayar QRIS →</span>
                </a>
            </div>
        </div>

    @else
        <!-- Not Found State -->
        <div class="card no-print" style="padding:32px 20px;text-align:center;margin-bottom:20px;">
            <div style="width:52px;height:52px;border-radius:50%;background:#FCEAE4;color:#C7472D;display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="8" y1="11" x2="14" y2="11"/>
                </svg>
            </div>
            <h2 style="font-size:16px;font-weight:800;margin-bottom:6px;">Tiket Tidak Ditemukan</h2>
            <p style="font-size:12.5px;color:#7A7267;line-height:1.5;max-width:320px;margin:0 auto 16px;">
                Pesanan dengan kode <strong>"{{ $kode }}"</strong> tidak ditemukan. Pastikan kode tiket atau nomor WhatsApp yang dimasukkan sudah benar.
            </p>

            <a href="{{ route('katalog') }}" class="btn-primary-brand" style="display:inline-block;padding:11px 20px;font-size:13px;border-radius:9px;text-decoration:none;">
                Buka Katalog & Mulai Pesan
            </a>
        </div>
    @endif
</div>

<footer class="buyer-footer no-print">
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
