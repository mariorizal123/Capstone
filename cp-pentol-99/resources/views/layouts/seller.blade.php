<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pentol Bakar 99 — Ruang Penjual')</title>
    <link rel="stylesheet" href="{{ asset('css/pentol.css') }}">
</head>
<body>
    @php
        $newOrdersCount = \App\Models\Order::where('Status', 'Menunggu verifikasi')->count();
    @endphp

    <div id="sidebarBackdrop" class="sidebar-backdrop" onclick="toggleSellerSidebar()"></div>
    <div class="seller-shell">
        <!-- Left Sidebar -->
        <aside id="sellerSidebar" class="seller-sidebar">
            <div class="brand-row">
                <div class="brand-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-title">Pentol Bakar 99</div>
                    <div class="brand-sub">@yield('brand_sub', 'DIBAKAR. BIKIN NAGIH.')</div>
                </div>
            </div>

            <div class="store-box">
                <div class="store-box-label">RUANG PENJUAL</div>
                <div class="store-box-name">@yield('store_location', 'Warung Pusat · Malang')</div>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('produk') }}" class="sidebar-link {{ request()->routeIs('produk') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>
                    </svg>
                    <span>Produk</span>
                </a>
                <a href="{{ route('analitik') }}" class="sidebar-link {{ request()->routeIs('analitik') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>
                    </svg>
                    <span>Analitik & prediksi</span>
                </a>
                <a href="{{ route('pesanan') }}" class="sidebar-link {{ request()->routeIs('pesanan') ? 'active' : '' }}" style="position:relative;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6"/><path d="M16 12H8"/><path d="M13 16H8"/>
                    </svg>
                    <span style="flex:1;">Pesanan & transaksi</span>
                    @if($newOrdersCount > 0)
                        <span class="seller-nav-badge-red" title="{{ $newOrdersCount }} Pesanan Baru Masuk">
                            <span class="seller-nav-dot"></span>
                            {{ $newOrdersCount }}
                        </span>
                    @endif
                </a>
            </nav>

            <div class="etalase-box">
                <div class="etalase-title">Etalase siap menerima pesanan</div>
                <div class="etalase-desc">Bagikan katalog ke pelanggan Anda.</div>
                <a href="{{ route('katalog') }}" class="etalase-link">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                    </svg>
                    <span>Lihat katalog pembeli</span>
                </a>
            </div>

            <div class="sidebar-user">
                <div class="user-avatar">AP</div>
                <div>
                    <div class="user-name">Adi Pratama</div>
                    <div class="user-role">Pemilik warung</div>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="seller-main">
            <header class="seller-topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-menu-btn" onclick="toggleSellerSidebar()" aria-label="Menu">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>
                    <span class="breadcrumb-muted">Ruang penjual</span>
                    <span class="breadcrumb-sep">/</span>
                    <span class="breadcrumb-current">@yield('breadcrumb', 'Dashboard')</span>
                </div>
                <div class="topbar-right">
                    <span class="topbar-date">Rabu, 7 Oktober 2026</span>
                    <a href="{{ route('pesanan') }}" class="topbar-bell" aria-label="Notifikasi Pesanan" style="position:relative;text-decoration:none;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                        </svg>
                        @if($newOrdersCount > 0)
                            <span class="bell-badge-red" title="{{ $newOrdersCount }} Pesanan Baru Masuk">{{ $newOrdersCount }}</span>
                        @endif
                    </a>
                </div>
            </header>

            <main class="seller-content">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
    <script>
        function toggleSellerSidebar() {
            const sidebar = document.getElementById('sellerSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('open');
        }
    </script>
</body>
</html>
