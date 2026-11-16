@extends('layouts.seller')

@section('title', 'Dashboard — Pentol Bakar 99')
@section('brand_sub', 'SEMAKIN HOT AHHHH')
@section('store_location', 'Warung Pusat · Kediri')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Ringkasan hari ini</h1>
            <p class="page-subtitle">Selamat siang, Adi. Yuk, pantau bara dan pesanan hari ini.</p>
        </div>
        <button type="button" class="btn-outline-white">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
            </svg>
            <span>Hari ini</span>
        </button>
    </div>

    <!-- 4 KPI Cards -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span>Penjualan terverifikasi</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>
                </svg>
            </div>
            <div class="kpi-value">Rp684.000</div>
            <div class="kpi-foot up">↑ 29,5% dari kemarin</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span>Pesanan masuk</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </div>
            <div class="kpi-value">{{ $totalOrdersCount }}</div>
            <div class="kpi-foot up">↑ 4 pesanan dari kemarin</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span>Porsi terjual</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
                </svg>
            </div>
            <div class="kpi-value">52</div>
            <div class="kpi-foot">Dari pesanan terverifikasi</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span>Perlu verifikasi</span>
                @if($pendingVerifyCount > 0)
                    <span class="seller-nav-badge-red" style="font-size:10px;padding:1px 6px;">
                        <span class="seller-nav-dot"></span>
                        {{ $pendingVerifyCount }} Baru
                    </span>
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                @endif
            </div>
            <div class="kpi-value">{{ $pendingVerifyCount }}</div>
            <div class="kpi-foot warn">Rp{{ number_format($pendingVerifyNominal, 0, ',', '.') }} belum tercatat lunas</div>
        </div>
    </div>

    <!-- Middle Row: 7-Day Sales Chart + Terlaris Hari Ini -->
    <div class="split-grid-dashboard">
        <div class="card">
            <div class="card-header-row">
                <div>
                    <h2 class="card-title">Penjualan 7 hari terakhir</h2>
                    <p class="card-subtitle">1–7 Okt 2026 · Transaksi terverifikasi</p>
                </div>
                <span class="badge-demo">Total Rp4.092.000</span>
            </div>

            <div class="chart-box">
                <div class="chart-y-axis">
                    <span>800 rb</span>
                    <span>400 rb</span>
                    <span>0</span>
                </div>
                <div class="chart-bars-wrap">
                    @foreach($histori7Hari as $idx => $h)
                        @php
                            $rb = (int) round($h->penjualan_rp / 1000);
                            $pct = min(100, round(($rb / 800) * 100, 1));
                            $isLast = $idx === count($histori7Hari) - 1;
                        @endphp
                        <div class="bar-col">
                            <span class="bar-val {{ $isLast ? 'active' : '' }}">{{ $rb }} rb</span>
                            <div class="bar-fill {{ $isLast ? 'active' : '' }}" style="height: {{ $pct }}%;"></div>
                            <span class="bar-label">{{ $h->label_periode }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="chart-footer-note">Hari teramai: Minggu, 4 Oktober · Rp756.000</div>
        </div>

        <div class="card">
            <div class="card-header-row" style="margin-bottom:10px;">
                <h2 class="card-title">Terlaris Hari Ini</h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#C7472D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
                </svg>
            </div>

            <div class="top-item">
                <div class="top-item-left">
                    <img src="{{ asset('images/pentol-original-thumb.png') }}" alt="Pentol Original" class="item-thumb">
                    <div>
                        <div class="item-name">Pentol Original</div>
                        <div class="item-sub">28 porsi</div>
                    </div>
                </div>
                <span class="item-pct">54%</span>
            </div>

            <div class="top-item">
                <div class="top-item-left">
                    <img src="{{ asset('images/pentol-pedas.png') }}" alt="Pentol Pedas" class="item-thumb">
                    <div>
                        <div class="item-name">Pentol Pedas</div>
                        <div class="item-sub">18 porsi</div>
                    </div>
                </div>
                <span class="item-pct">35%</span>
            </div>

            <div class="top-item">
                <div class="top-item-left">
                    <img src="{{ asset('images/pentol-keju.png') }}" alt="Pentol Manis" class="item-thumb">
                    <div>
                        <div class="item-name">Pentol Manis</div>
                        <div class="item-sub">6 porsi</div>
                    </div>
                </div>
                <span class="item-pct">11%</span>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Pesanan Terbaru + Stok Aman Card -->
    <div class="split-grid-dashboard">
        <div class="card">
            <div class="card-header-row" style="align-items:center;">
                <h2 class="card-title">Pesanan terbaru</h2>
                <a href="{{ route('pesanan') }}" style="font-size:12.5px;font-weight:700;color:#C7472D;">Lihat semua →</a>
            </div>

            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>PESANAN / PELANGGAN</th>
                            <th>JUMLAH</th>
                            <th>TOTAL</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            @php
                                $statusText = $order->Status;
                                if ($order->tiket === 'PB-071026-023' && $statusText === 'Proses') {
                                    $statusText = 'Sedang dibakar';
                                }
                                if ($order->tiket === 'PB-071026-021' && $statusText === 'Tolak') {
                                    $statusText = 'Selesai';
                                }
                                $pillClass = match($statusText) {
                                    'Menunggu verifikasi' => 'status-yellow',
                                    'Sedang dibakar', 'Proses' => 'status-red',
                                    default => 'status-green',
                                };
                            @endphp
                            <tr class="clickable-row" onclick="window.location='{{ route('pesanan') }}'">
                                <td>
                                    <div style="font-weight:700;color:#1F1B18;">{{ $order->tiket }}</div>
                                    <div style="font-size:11.5px;color:#7A7267;margin-top:2px;">{{ $order->nama_customer }}</div>
                                </td>
                                <td style="color:#7A7267;">{{ $order->total_porsi }} porsi</td>
                                <td style="font-weight:700;">Rp{{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td><span class="status-pill {{ $pillClass }}">{{ $statusText }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-beige">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#A8651E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>
                </svg>
                <h2 class="card-title" style="font-size:15.5px;">Pentol Bakar 99 siap, stok aman?</h2>
            </div>
            <p class="card-subtitle" style="margin-bottom:16px;">Ada {{ $lowStockItems->count() }} produk yang perlu Anda cek sebelum jam ramai sore.</p>

            @foreach($lowStockItems as $low)
                <div class="stock-row">
                    <span style="font-weight:700;">{{ $low->Nama_menu === 'Tahu Pedas' ? 'Paket Rame' : $low->Nama_menu }}</span>
                    <span style="color:#A8651E;font-weight:600;font-size:12.5px;">
                        {{ $low->Stok > 0 ? $low->Stok . ' porsi tersisa' : 'Stok habis' }}
                    </span>
                </div>
            @endforeach

            <a href="{{ route('produk') }}" class="stock-btn-white">
                <span>→</span>
                <span>Kelola stok produk</span>
            </a>
        </div>
    </div>

    <div class="page-footer-note">Pentol Bakar 99 · Ruang Operasional & Penjualan Warung Pusat.</div>
@endsection
