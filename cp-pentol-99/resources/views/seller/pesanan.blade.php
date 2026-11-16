@extends('layouts.seller')

@section('title', 'Pesanan & Transaksi — Pentol Bakar 99')
@section('brand_sub', 'DIBAKAR. BIKIN NAGIH.')
@section('store_location', 'Warung Pusat · Malang')
@section('breadcrumb', 'Pesanan & transaksi')

@section('content')
    @if(session('success'))
        <div style="background:#E7F3EC;border:1px solid #B7DFC7;color:#2E6F4E;padding:12px 16px;border-radius:10px;font-size:13px;font-weight:600;margin-bottom:18px;">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="page-header">
        <div>
            <h1 class="page-title">Pesanan & transaksi</h1>
            <p class="page-subtitle">Semua pesanan tercatat di sini. Periksa bukti bayar sebelum menyiapkan pesanan.</p>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <button type="button" class="btn-primary-brand" onclick="document.getElementById('posModal').style.display='flex'">
                <span>+ Catat Kasir (POS)</span>
            </button>
            <a href="{{ route('pesanan.ekspor') }}" class="btn-outline-white">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>
                </svg>
                <span>Ekspor catatan</span>
            </a>
        </div>
    </div>

    <!-- Filter Status Pills -->
    <div class="order-tabs" id="orderFilterTabs">
        <button type="button" class="order-tab active" onclick="filterOrdersByStatus('all', this)">
            <span>Semua</span>
            <strong>{{ $orders->count() }}</strong>
        </button>
        <button type="button" class="order-tab" onclick="filterOrdersByStatus('Menunggu verifikasi', this)">
            <span style="color:#7A7267;font-weight:500;">Menunggu verifikasi</span>
            @if($pendingCount > 0)
                <span class="seller-nav-badge-red" style="font-size:10.5px;padding:1px 7px;">
                    <span class="seller-nav-dot"></span>
                    {{ $pendingCount }}
                </span>
            @else
                <strong>0</strong>
            @endif
        </button>
        <button type="button" class="order-tab" onclick="filterOrdersByStatus('Proses', this)">
            <span style="color:#7A7267;font-weight:500;">Sedang dibakar</span>
            <strong>{{ $orders->whereIn('Status', ['Proses', 'Sedang dibakar'])->count() }}</strong>
        </button>
        <button type="button" class="order-tab" onclick="filterOrdersByStatus('Selesai', this)">
            <span style="color:#7A7267;font-weight:500;">Selesai</span>
            <strong>{{ $orders->where('Status', 'Selesai')->count() }}</strong>
        </button>
    </div>

    @php $activeOrder = $orders->first(); @endphp

    <div class="split-grid-dashboard" style="grid-template-columns: 1.38fr 1fr;">
        <!-- Left Column: Order List + Pencatatan Hari Ini -->
        <div>
            <div class="card" style="margin-bottom: 18px;">
                <div class="filter-row">
                    <div class="search-box">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9A9186" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" id="orderSearchInput" placeholder="Cari ID pesanan / pelanggan" oninput="searchOrderRows()">
                    </div>
                    <button type="button" class="btn-outline-white" style="padding:9px 14px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        <span>7 Okt 2026</span>
                    </button>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;font-size:12px;margin-bottom:12px;">
                    <span style="color:#7A7267;">{{ $pendingCount }} pesanan perlu verifikasi ditandai di daftar.</span>
                    <span style="color:#C7472D;font-weight:600;cursor:pointer;">Terbaru dahulu ↓</span>
                </div>

                <div style="overflow-x:auto;">
                    <table class="data-table" id="orderListTable">
                        <thead>
                            <tr>
                                <th>PESANAN / PELANGGAN</th>
                                <th>TOTAL</th>
                                <th>STATUS</th>
                                <th style="width:28px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $idx => $ord)
                                @php
                                    $pillClass = match($ord->Status) {
                                        'Menunggu verifikasi' => 'status-yellow',
                                        'Proses', 'Sedang dibakar' => 'status-red',
                                        'Siap diambil' => 'status-yellow',
                                        'Tolak', 'Dibatalkan' => 'status-red',
                                        default => 'status-green',
                                    };
                                    $bFile = $ord->payment->bukti_bayar ?? '';
                                    if (!empty($bFile) && file_exists(public_path('uploads/bukti/' . $bFile))) {
                                        $bUrl = asset('uploads/bukti/' . $bFile);
                                    } elseif (!empty($bFile) && file_exists(public_path('images/' . $bFile))) {
                                        $bUrl = asset('images/' . $bFile);
                                    } else {
                                        $bUrl = asset('images/qr-demo.png');
                                    }

                                    $itemsJson = $ord->items->map(fn($it) => [
                                        'nama' => $it->nama_menu,
                                        'qty' => $it->jumlah,
                                        'harga' => number_format($it->harga_satuan, 0, ',', '.'),
                                        'total' => number_format($it->Total_harga, 0, ',', '.'),
                                        'thumb' => str_contains(strtolower($it->nama_menu), 'pedas') ? asset('images/pentol-pedas.png') : asset('images/pentol-original-thumb.png'),
                                    ])->values()->toJson();
                                @endphp
                                <tr class="clickable-row {{ $idx === 0 ? 'row-selected' : '' }}"
                                    data-status="{{ $ord->Status }}"
                                    data-items="{{ $itemsJson }}"
                                    onclick="selectOrderRow(this, {{ $ord->id_order }}, '{{ $ord->tiket }}', '{{ addslashes($ord->nama_customer) }}', '{{ addslashes($ord->No_hp) }}', 'Rp{{ number_format($ord->total_harga, 0, ',', '.') }}', '{{ $ord->ringkasan_jumlah }}', '{{ $ord->Status }}', '{{ $pillClass }}', '{{ addslashes($ord->catatan) }}', '{{ $bFile ?: 'Belum diunggah' }}', '{{ addslashes($ord->waktu_ambil) }}', '{{ $bUrl }}', '{{ addslashes($ord->alasan_ditolak ?? '') }}')">
                                    <td>
                                        <div style="font-weight:700;color:{{ $idx === 0 ? '#C7472D' : '#1F1B18' }};font-size:12.5px;">{{ $ord->tiket }}</div>
                                        <div style="font-weight:{{ $idx === 0 ? '600' : '500' }};color:#1F1B18;margin-top:2px;">{{ $ord->nama_customer }}</div>
                                        <div style="font-size:11px;color:#9A9186;margin-top:1px;">{{ $ord->jam_pesan }} · {{ $ord->ringkasan_jumlah }}</div>
                                    </td>
                                    <td style="font-weight:700;">Rp{{ number_format($ord->total_harga, 0, ',', '.') }}</td>
                                    <td><span class="status-pill {{ $pillClass }}">{{ $ord->Status }}</span></td>
                                    <td style="color:{{ $idx === 0 ? '#C7472D' : '#7A7267' }};font-weight:700;">›</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:14px;padding-top:12px;border-top:1px solid #F2EDE4;font-size:12px;color:#7A7267;">
                    <span>1–{{ $orders->count() }} dari 24 pesanan</span>
                    <div style="display:flex;align-items:center;gap:6px;">
                        <span style="padding:4px 8px;cursor:pointer;">‹</span>
                        <span style="padding:4px 9px;border-radius:6px;background:#FBECE5;color:#C7472D;font-weight:700;">1</span>
                        <span style="padding:4px 8px;cursor:pointer;">2</span>
                        <span style="padding:4px 8px;cursor:pointer;">3</span>
                        <span style="padding:4px 8px;cursor:pointer;">›</span>
                    </div>
                </div>
            </div>

            <!-- Pencatatan Hari Ini -->
            <div class="card-beige">
                <h3 style="font-size:14.5px;font-weight:700;margin-bottom:12px;">Pencatatan hari ini</h3>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px;">
                    <span style="color:#7A7267;">Penjualan terverifikasi</span>
                    <span style="font-weight:700;">Rp684.000</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:12px;">
                    <span style="color:#7A7267;">Menunggu verifikasi ({{ $pendingCount }})</span>
                    <span style="font-weight:700;">Rp{{ number_format($pendingNominal, 0, ',', '.') }}</span>
                </div>
                <div style="font-size:11.5px;color:#9A9186;">Bukti diunggah tidak otomatis berarti pembayaran lunas.</div>
            </div>
        </div>

        <!-- Right Column: Detail Pesanan Card (Tersambung ke MySQL) -->
        <div class="card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
                <span style="font-size:10.5px;font-weight:700;letter-spacing:0.06em;color:#9A9186;text-transform:uppercase;">DETAIL PESANAN</span>
                <button type="button" style="background:none;border:none;font-size:18px;color:#7A7267;cursor:pointer;">×</button>
            </div>

            <div id="detailOrderId" style="font-size:21px;font-weight:800;margin-bottom:10px;">{{ $activeOrder->tiket ?? 'PB-071026-024' }}</div>
            <div style="margin-bottom:16px;">
                <span id="detailOrderStatus" class="status-pill status-yellow">{{ $activeOrder->Status ?? 'Menunggu verifikasi' }}</span>
            </div>

            <div id="detailCustomerName" style="font-size:14px;font-weight:700;">{{ $activeOrder->nama_customer ?? 'Nadia Putri' }}</div>
            <div id="detailCustomerPhone" style="font-size:12px;color:#7A7267;margin-top:3px;">{{ $activeOrder->No_hp ?? '0812-0000-2407' }} · Nomor demo</div>
            <div id="detailPickupTime" style="font-size:12px;color:#7A7267;margin-top:3px;padding-bottom:14px;border-bottom:1px solid #F0EAE1;">Ambil di warung · {{ $activeOrder->waktu_ambil ?? '7 Okt 2026, 15:00 WIB' }}</div>

            <!-- Items -->
            <div id="detailItemsContainer" style="padding:14px 0;border-bottom:1px solid #F0EAE1;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                    <div style="display:flex;align-items:center;gap:11px;">
                        <img src="{{ asset('images/pentol-original-thumb.png') }}" alt="Pentol Original" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                        <div>
                            <div style="font-size:13px;font-weight:700;">Pentol Original</div>
                            <div style="font-size:11.5px;color:#7A7267;">2 × Rp12.000</div>
                        </div>
                    </div>
                    <span style="font-size:13px;font-weight:700;">Rp24.000</span>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:11px;">
                        <img src="{{ asset('images/pentol-pedas.png') }}" alt="Pentol Pedas" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                        <div>
                            <div style="font-size:13px;font-weight:700;">Pentol Pedas</div>
                            <div style="font-size:11.5px;color:#7A7267;">1 × Rp14.000</div>
                        </div>
                    </div>
                    <span style="font-size:13px;font-weight:700;">Rp14.000</span>
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 0;">
                <span id="detailTotalLabel" style="font-size:14px;font-weight:700;">Total · {{ $activeOrder->ringkasan_jumlah ?? '3 porsi' }}</span>
                <span id="detailTotalVal" style="font-size:19px;font-weight:800;color:#C7472D;">Rp{{ number_format($activeOrder->total_harga ?? 38000, 0, ',', '.') }}</span>
            </div>

            <!-- Customer Note Box -->
            <div style="background-color:#F1EADF;border-radius:10px;padding:12px 14px;margin-bottom:14px;">
                <div style="font-size:10px;font-weight:700;letter-spacing:0.05em;color:#7A7267;text-transform:uppercase;margin-bottom:4px;">CATATAN PELANGGAN</div>
                <div id="detailNoteText" style="font-size:12.5px;color:#1F1B18;">{{ $activeOrder && $activeOrder->catatan ? $activeOrder->catatan : 'Tidak ada catatan khusus dari pelanggan.' }}</div>
            </div>

            <!-- Rejection Reason Alert (Visible if Rejected or Cancelled) -->
            <div id="detailAlasanDitolakBox" style="display:{{ $activeOrder && in_array($activeOrder->Status, ['Tolak', 'Dibatalkan']) ? 'block' : 'none' }};background:#FCEAE4;border:1px solid #EAA092;border-radius:10px;padding:12px 14px;margin-bottom:14px;">
                <div style="font-size:10px;font-weight:700;color:#C7472D;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">CATATAN PENOLAKAN / PEMBATALAN</div>
                <div id="detailAlasanDitolakText" style="font-size:12px;font-weight:600;color:#1F1B18;">{{ $activeOrder->alasan_ditolak ?? 'Bukti pembayaran ditolak / pesanan dibatalkan.' }}</div>
            </div>

            <!-- Bukti Pembayaran Header & Card -->
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                <span style="font-size:13.5px;font-weight:700;">Bukti Pembayaran QRIS</span>
                <span id="detailBuktiStatusPill" class="status-pill {{ $activeOrder && $activeOrder->payment && $activeOrder->payment->Status === 'Terverifikasi' ? 'status-green' : 'status-yellow' }}" style="font-size:10.5px;">
                    {{ $activeOrder && $activeOrder->payment ? $activeOrder->payment->Status : 'Belum diunggah' }}
                </span>
            </div>

            @php
                $activeBuktiFile = $activeOrder->payment->bukti_bayar ?? '';
                if (!empty($activeBuktiFile) && file_exists(public_path('uploads/bukti/' . $activeBuktiFile))) {
                    $activeBuktiUrl = asset('uploads/bukti/' . $activeBuktiFile);
                } elseif (!empty($activeBuktiFile) && file_exists(public_path('images/' . $activeBuktiFile))) {
                    $activeBuktiUrl = asset('images/' . $activeBuktiFile);
                } else {
                    $activeBuktiUrl = asset('images/qr-demo.png');
                }
            @endphp

            <!-- Bukti Preview Card with View & Download Buttons -->
            <div style="background-color:#FAF7F2;border:1px solid #EAE3D8;border-radius:12px;padding:14px;margin-bottom:16px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                    <img id="detailBuktiThumb" src="{{ $activeBuktiUrl }}" alt="Bukti Transfer" style="width:58px;height:58px;object-fit:cover;border-radius:8px;border:1px solid #E5DEC9;cursor:pointer;" onclick="openViewBuktiModal()">
                    <div style="flex:1;min-width:0;">
                        <div id="detailBuktiFilename" style="font-size:12.5px;font-weight:700;word-break:break-all;">{{ $activeBuktiFile ?: 'Belum ada bukti diunggah' }}</div>
                        <div style="font-size:11px;color:#9A9186;margin-top:2px;">Scan QRIS / Bukti Transfer Pembeli</div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                    <button type="button" class="btn-outline-white" style="justify-content:center;font-size:12px;padding:8px;" onclick="openViewBuktiModal()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span>Lihat Penuh</span>
                    </button>
                    <a id="btnDownloadBukti" href="{{ route('pesanan.download.bukti', $activeOrder->id_order ?? 1) }}" class="btn-outline-white" style="justify-content:center;font-size:12px;padding:8px;text-decoration:none;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                        <span>Download</span>
                    </a>
                </div>
            </div>

            <!-- Form Tindakan Verifikasi & Update Status Mandiri -->
            <form id="verifyOrderForm" action="{{ route('pesanan.verifikasi', $activeOrder->id_order ?? 1) }}" method="POST">
                @csrf
                <input type="hidden" name="aksi" id="verifyActionInput" value="verifikasi">
                <input type="hidden" name="alasan_ditolak" id="hiddenAlasanDitolak" value="">

                <!-- Quick Action Buttons when Pending -->
                <div id="quickVerifyButtons" style="display:{{ $activeOrder && $activeOrder->Status === 'Menunggu verifikasi' ? 'block' : 'none' }};margin-bottom:14px;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px;">
                        <button type="button" class="btn-primary-brand" style="justify-content:center;font-size:12px;padding:10px;" onclick="submitAksi('bakar')">
                            🔥 Mulai Bakar
                        </button>
                        <button type="button" class="btn-primary-brand" style="background:#2E6F4E;justify-content:center;font-size:12px;padding:10px;" onclick="submitAksi('selesai')">
                            ✓ Selesai
                        </button>
                    </div>
                    <button type="button" class="btn-outline-white" style="width:100%;color:#C7472D;border-color:#F1D4CA;justify-content:center;font-size:12.5px;padding:9px;" onclick="openTolakModal()">
                        ✕ Tolak Bukti Bayar
                    </button>
                </div>

                <!-- Update Status Pesanan Secara Mandiri -->
                <div style="background:#FAF7F2;border:1px solid #EAE3D8;border-radius:10px;padding:12px 14px;">
                    <label class="form-label" style="font-size:11.5px;color:#7A7267;margin-bottom:6px;">Ubah Status Pesanan Secara Mandiri:</label>
                    <div style="display:flex;gap:8px;">
                        <select id="selectStatusMandiri" class="form-input" style="font-size:12px;font-weight:600;flex:1;">
                            <option value="Proses" {{ $activeOrder && in_array($activeOrder->Status, ['Proses', 'Sedang dibakar']) ? 'selected' : '' }}>🔥 Proses (Sedang dibakar)</option>
                            <option value="Siap diambil" {{ $activeOrder && $activeOrder->Status === 'Siap diambil' ? 'selected' : '' }}>🍗 Siap Diambil di Warung</option>
                            <option value="Selesai" {{ $activeOrder && $activeOrder->Status === 'Selesai' ? 'selected' : '' }}>🟢 Selesai (Sudah diserahkan)</option>
                            <option value="Menunggu verifikasi" {{ $activeOrder && $activeOrder->Status === 'Menunggu verifikasi' ? 'selected' : '' }}>🟡 Menunggu verifikasi</option>
                            <option value="Tolak" {{ $activeOrder && $activeOrder->Status === 'Tolak' ? 'selected' : '' }}>🔴 Tolak</option>
                            <option value="Dibatalkan" {{ $activeOrder && $activeOrder->Status === 'Dibatalkan' ? 'selected' : '' }}>⚪ Dibatalkan</option>
                        </select>
                        <button type="button" class="btn-primary-brand" onclick="applyManualStatus()" style="white-space:nowrap;padding:0 14px;font-size:12px;">
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pencatatan Langsung Kasir (POS) Sesuai Laporan Bab 3 -->
    <div id="posModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:80;align-items:center;justify-content:center;padding:20px;">
        <div class="card" style="width:100%;max-width:480px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                <div>
                    <h2 class="card-title">Pencatatan Kasir Langsung (POS Lapak)</h2>
                    <p class="card-subtitle">Tersimpan ke tabel MySQL `order` & `transaksi_penjualan` + update SAW</p>
                </div>
                <button type="button" onclick="document.getElementById('posModal').style.display='none'" style="background:none;border:none;font-size:20px;cursor:pointer;">×</button>
            </div>

            <form action="{{ route('pesanan.pos') }}" method="POST">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;" class="form-group">
                    <div>
                        <label class="form-label">ID Pelanggan (Tabel 3.1) *</label>
                        <input type="text" name="customer_id" class="form-input" value="CUST0025" required>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Jual *</label>
                        <input type="date" name="tgl_jual" class="form-input" value="2026-10-07" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Pelanggan *</label>
                    <input type="text" name="nama_customer" class="form-input" placeholder="Nama pembeli di lapak..." required>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;" class="form-group">
                    <div>
                        <label class="form-label">Produk Utama (3 Alternatif) *</label>
                        <select name="produk" class="form-input">
                            <option value="Pentol">Pentol</option>
                            <option value="Campur(pentol+tahu)">Campur(pentol+tahu)</option>
                            <option value="Tahu">Tahu</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Varian Bumbu (4 Varian) *</label>
                        <select name="variant" class="form-input">
                            <option value="Pedas">Pedas</option>
                            <option value="Manis(kecap)">Manis(kecap)</option>
                            <option value="Kacang">Kacang</option>
                            <option value="Original">Original</option>
                        </select>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;" class="form-group">
                    <div>
                        <label class="form-label">Jumlah (Tusuk: 5–50) *</label>
                        <input type="number" name="jumlah" class="form-input" value="15" min="5" step="5" required>
                    </div>
                    <div>
                        <label class="form-label">Kondisi Cuaca</label>
                        <select name="cuaca" class="form-input">
                            <option value="Cerah">Cerah</option>
                            <option value="Berawan">Berawan</option>
                            <option value="Hujan Ringan">Hujan Ringan</option>
                            <option value="Hujan Deras">Hujan Deras</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-primary-brand" style="width:100%;padding:12px;margin-top:6px;">
                    ✓ Simpan Transaksi POS & Perbarui Skor SAW
                </button>
            </form>
        </div>
    </div>

    <div class="page-footer-note">Pentol Bakar 99 · Ruang Operasional & Penjualan Warung Pusat.</div>

    <!-- Modal Tolak Bukti Pembayaran -->
    <div id="modalTolakBukti" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.55);z-index:90;align-items:center;justify-content:center;padding:20px;">
        <div class="card" style="width:100%;max-width:440px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                <div>
                    <h2 class="card-title" style="color:#C7472D;">Tolak Pembayaran</h2>
                    <p class="card-subtitle" style="margin-top:2px;">Tiket: <strong id="modalTolakTiket">PB-...</strong></p>
                </div>
                <button type="button" onclick="closeTolakModal()" style="background:none;border:none;font-size:22px;cursor:pointer;color:#7A7267;">×</button>
            </div>

            <div style="margin-bottom:12px;">
                <label class="form-label">Alasan Penolakan Pembayaran (Wajib) *</label>
                <textarea id="modalInputAlasan" class="form-textarea" style="min-height:85px;" placeholder="Tuliskan alasan penolakan, contoh: Bukti transfer buram, nominal kurang Rp5.000, atau mutasi belum masuk."></textarea>
                <div style="font-size:11px;color:#9A9186;margin-top:4px;">Alasan ini akan langsung tampil di halaman tiket pembeli.</div>
            </div>

            <!-- Quick Reason Chips -->
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;font-weight:700;color:#7A7267;margin-bottom:6px;">PILIHAN CEPAT:</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    <button type="button" class="btn-outline-white" style="font-size:11px;padding:4px 8px;" onclick="setAlasan('Nominal transfer tidak sesuai dengan total tagihan.')">Nominal tidak sesuai</button>
                    <button type="button" class="btn-outline-white" style="font-size:11px;padding:4px 8px;" onclick="setAlasan('Foto bukti transfer buram / tidak terbaca.')">Bukti buram</button>
                    <button type="button" class="btn-outline-white" style="font-size:11px;padding:4px 8px;" onclick="setAlasan('Mutasi pembayaran QRIS belum masuk ke rekening warung.')">Mutasi belum masuk</button>
                    <button type="button" class="btn-outline-white" style="font-size:11px;padding:4px 8px;" onclick="setAlasan('Rekening tujuan tidak sesuai atau salah scan QR.')">Salah rekening tujuan</button>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1.3fr;gap:10px;">
                <button type="button" class="btn-outline-white" style="justify-content:center;" onclick="closeTolakModal()">Batal</button>
                <button type="button" class="btn-primary-brand" style="background:#C7472D;justify-content:center;" onclick="confirmTolak()">
                    Konfirmasi Tolak
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Lihat Ukuran Penuh Bukti Pembayaran -->
    <div id="modalViewBukti" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:90;align-items:center;justify-content:center;padding:20px;">
        <div class="card" style="width:100%;max-width:520px;text-align:center;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:800;">Bukti Transfer Pembeli</h3>
                <button type="button" onclick="closeViewBuktiModal()" style="background:none;border:none;font-size:22px;cursor:pointer;color:#7A7267;">×</button>
            </div>

            <div style="background:#F6F1E9;border-radius:10px;padding:10px;margin-bottom:14px;max-height:65vh;overflow:auto;display:flex;align-items:center;justify-content:center;">
                <img id="modalFullBuktiImg" src="" alt="Bukti Pembayaran Penuh" style="max-width:100%;max-height:60vh;object-fit:contain;border-radius:8px;">
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;">
                <button type="button" class="btn-outline-white" onclick="closeViewBuktiModal()">Tutup</button>
                <a id="modalDownloadBuktiBtn" href="#" class="btn-primary-brand" style="text-decoration:none;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    <span>Download Gambar</span>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let currentOrderId = {{ $activeOrder->id_order ?? 1 }};
    let currentOrderTiket = '{{ $activeOrder->tiket ?? "PB-071026-024" }}';
    let currentBuktiUrl = '{{ $activeBuktiUrl }}';

    function selectOrderRow(row, orderId, id, name, phone, total, qty, statusText, statusClass, note, bukti, waktuAmbil, buktiUrl, alasanDitolak) {
        document.querySelectorAll('#orderListTable tbody tr').forEach(r => r.classList.remove('row-selected'));
        row.classList.add('row-selected');

        currentOrderId = orderId;
        currentOrderTiket = id;
        currentBuktiUrl = buktiUrl;

        document.getElementById('verifyOrderForm').action = '/pesanan/' + orderId + '/verifikasi';
        document.getElementById('btnDownloadBukti').href = '/pesanan/' + orderId + '/download-bukti';
        document.getElementById('modalDownloadBuktiBtn').href = '/pesanan/' + orderId + '/download-bukti';

        document.getElementById('detailOrderId').textContent = id;
        document.getElementById('detailCustomerName').textContent = name;
        document.getElementById('detailCustomerPhone').textContent = phone;
        document.getElementById('detailPickupTime').textContent = 'Ambil di warung · ' + waktuAmbil;
        document.getElementById('detailTotalLabel').textContent = 'Total · ' + qty;
        document.getElementById('detailTotalVal').textContent = total;
        document.getElementById('detailNoteText').textContent = note || 'Tidak ada catatan khusus dari pelanggan.';
        document.getElementById('detailBuktiFilename').textContent = bukti;
        document.getElementById('detailBuktiThumb').src = buktiUrl;
        document.getElementById('modalFullBuktiImg').src = buktiUrl;

        const badge = document.getElementById('detailOrderStatus');
        badge.className = 'status-pill ' + statusClass;
        badge.textContent = statusText;

        // Tampilkan / sembunyikan kotak alasan ditolak / dibatalkan
        const tolakBox = document.getElementById('detailAlasanDitolakBox');
        const tolakText = document.getElementById('detailAlasanDitolakText');
        if ((statusText === 'Tolak' || statusText === 'Dibatalkan') && alasanDitolak) {
            tolakBox.style.display = 'block';
            tolakText.textContent = alasanDitolak;
        } else {
            tolakBox.style.display = 'none';
        }

        // Tampilkan tombol cepat verifikasi hanya jika status Menunggu verifikasi
        const quickButtons = document.getElementById('quickVerifyButtons');
        quickButtons.style.display = (statusText === 'Menunggu verifikasi') ? 'block' : 'none';

        // Sesuaikan select status mandiri
        const sel = document.getElementById('selectStatusMandiri');
        if (statusText === 'Proses' || statusText === 'Sedang dibakar') sel.value = 'Proses';
        else if (statusText === 'Siap diambil') sel.value = 'Siap diambil';
        else if (statusText === 'Selesai') sel.value = 'Selesai';
        else if (statusText === 'Tolak') sel.value = 'Tolak';
        else if (statusText === 'Dibatalkan') sel.value = 'Dibatalkan';
        else sel.value = 'Menunggu verifikasi';

        // Update items container from data-items
        const items = JSON.parse(row.dataset.items || '[]');
        let itemsHtml = '';
        items.forEach(it => {
            itemsHtml += `
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <div style="display:flex;align-items:center;gap:11px;">
                        <img src="${it.thumb}" alt="${it.nama}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                        <div>
                            <div style="font-size:13px;font-weight:700;">${it.nama}</div>
                            <div style="font-size:11.5px;color:#7A7267;">${it.qty} × Rp${it.harga}</div>
                        </div>
                    </div>
                    <span style="font-size:13px;font-weight:700;">Rp${it.total}</span>
                </div>
            `;
        });
        if (itemsHtml) {
            document.getElementById('detailItemsContainer').innerHTML = itemsHtml;
        }
    }

    function submitAksi(aksi) {
        document.getElementById('verifyActionInput').value = aksi;
        document.getElementById('verifyOrderForm').submit();
    }

    function applyManualStatus() {
        const statusVal = document.getElementById('selectStatusMandiri').value;
        if (statusVal === 'tolak' || statusVal === 'Tolak') {
            openTolakModal();
            return;
        }
        submitAksi(statusVal);
    }

    function openTolakModal() {
        document.getElementById('modalTolakTiket').textContent = currentOrderTiket;
        document.getElementById('modalInputAlasan').value = '';
        document.getElementById('modalTolakBukti').style.display = 'flex';
    }

    function closeTolakModal() {
        document.getElementById('modalTolakBukti').style.display = 'none';
    }

    function setAlasan(text) {
        document.getElementById('modalInputAlasan').value = text;
    }

    function confirmTolak() {
        const alasan = document.getElementById('modalInputAlasan').value.trim();
        if (!alasan) {
            alert('Silakan tuliskan alasan penolakan pembayaran.');
            return;
        }
        document.getElementById('verifyActionInput').value = 'tolak';
        document.getElementById('hiddenAlasanDitolak').value = alasan;
        document.getElementById('verifyOrderForm').submit();
    }

    function openViewBuktiModal() {
        document.getElementById('modalFullBuktiImg').src = currentBuktiUrl;
        document.getElementById('modalDownloadBuktiBtn').href = '/pesanan/' + currentOrderId + '/download-bukti';
        document.getElementById('modalViewBukti').style.display = 'flex';
    }

    function closeViewBuktiModal() {
        document.getElementById('modalViewBukti').style.display = 'none';
    }

    function filterOrdersByStatus(status, btn) {
        document.querySelectorAll('#orderFilterTabs .order-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('#orderListTable tbody tr').forEach(tr => {
            if (status === 'all' || tr.dataset.status === status) {
                tr.style.display = '';
            } else {
                tr.style.display = 'none';
            }
        });
    }

    function searchOrderRows() {
        const q = document.getElementById('orderSearchInput').value.toLowerCase();
        document.querySelectorAll('#orderListTable tbody tr').forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    }
</script>
@endpush
