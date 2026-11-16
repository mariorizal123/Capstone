<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pentol Bakar 99')</title>
    <link rel="stylesheet" href="{{ asset('css/pentol.css') }}">
</head>
<body>
    <div class="buyer-outer">
        <div class="buyer-container">
            <!-- Top Brand Bar -->
            <header class="buyer-topbar">
                <a href="{{ route('katalog') }}" style="display:flex;align-items:center;gap:11px;">
                    <div class="brand-icon" style="width:38px;height:38px;border-radius:10px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:17.5px;font-weight:800;color:#1F1B18;letter-spacing:-0.02em;line-height:1.15;">Pentol Bakar 99</div>
                        <div style="font-size:10px;font-weight:500;color:#8E857B;margin-top:2px;">@yield('tagline', 'Semakin HOT, Semakin AHHH')</div>
                    </div>
                </a>
                <div class="buyer-topbar-actions">
                    <a href="{{ route('lacak.tiket') }}" class="buyer-track-btn {{ request()->routeIs('lacak.tiket') ? 'active' : '' }}" title="Lacak Status Tiket Pesanan">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                            <path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>
                        </svg>
                        <span>Lacak Tiket</span>
                    </a>
                    <a href="{{ route('pesanan.pembeli') }}" class="buyer-bag-btn" aria-label="Keranjang Belanja">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </a>
                </div>
            </header>

            <!-- 4-Step Indicator / Buyer Nav -->
            @php $step = (int) View::yieldContent('step', 1); @endphp
            <nav class="buyer-stepper">
                <a href="{{ route('katalog') }}" class="step-item {{ $step === 1 ? 'active' : '' }}">
                    <span class="step-circle {{ $step >= 1 ? 'done' : '' }}">1</span>
                    <span>Pilih menu</span>
                </a>
                <a href="{{ route('pesanan.pembeli') }}" class="step-item {{ $step === 2 ? 'active' : '' }}">
                    <span class="step-circle {{ $step >= 2 ? 'done' : '' }}">2</span>
                    <span>Pesanan</span>
                </a>
                <a href="{{ route('pembayaran.pembeli') }}" class="step-item {{ $step === 3 ? 'active' : '' }}">
                    <span class="step-circle {{ $step >= 3 ? 'done' : '' }}">3</span>
                    <span>Pembayaran</span>
                </a>
                <a href="{{ route('lacak.tiket') }}" class="step-item {{ $step === 4 ? 'active' : '' }}">
                    <span class="step-circle {{ $step >= 4 ? 'done' : '' }}">4</span>
                    <span>Lacak Tiket</span>
                </a>
            </nav>

            @yield('content')
        </div>
    </div>
    @stack('scripts')
</body>
</html>
