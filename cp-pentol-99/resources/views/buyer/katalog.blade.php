@extends('layouts.buyer')

@section('title', 'Katalog Pembeli — Pentol Bakar 99')
@section('tagline', 'Semakin HOT, Semakin AHHH')
@section('step', '1')

@section('content')
    <form id="catalogCartForm" action="{{ route('katalog.keranjang') }}" method="POST">
        @csrf

        <div class="buyer-body">
            <!-- Location Row -->
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                <div style="display:flex;align-items:center;gap:7px;font-size:13px;font-weight:700;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#C7472D" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span>Warung Pusat · Malang</span>
                </div>
                <span class="status-pill status-green" style="font-size:11px;padding:3px 10px;">Buka Sekarang</span>
            </div>

            <!-- Hero Banner -->
            <div style="margin-bottom:12px;">
                <img src="{{ asset('images/hero-banner.png') }}" alt="Bara hangat, rasa yang dekat." style="width:100%;display:block;border-radius:16px;">
            </div>

            <!-- Store Info Row -->
            <div style="display:flex;align-items:center;gap:16px;font-size:11.5px;color:#7A7267;margin-bottom:14px;">
                <span style="display:inline-flex;align-items:center;gap:6px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/></svg>
                    Ambil di warung
                </span>
                <span style="display:inline-flex;align-items:center;gap:6px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Dibakar ±15–20 menit
                </span>
            </div>

            <!-- Quick Ticket Tracking Bar -->
            <a href="{{ route('lacak.tiket') }}" class="track-quick-banner">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="track-quick-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                            <path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:12.5px;font-weight:700;color:#1F1B18;">Sudah pesan pentol sebelumnya?</div>
                        <div style="font-size:11px;color:#7A7267;">Cek status pembakaran & tiket di sini</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:4px;font-size:12px;font-weight:700;color:#C7472D;white-space:nowrap;">
                    <span>Lacak</span>
                    <span>→</span>
                </div>
            </a>

            @if(session('error'))
                <div style="background:#FCEAE4;border:1px solid #F1D4CA;color:#C7472D;padding:10px 14px;border-radius:10px;font-size:12px;font-weight:600;margin-bottom:14px;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- Section Heading -->
            <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.02em;margin-bottom:4px;">Mau yang mana hari ini?</h1>
            <p style="font-size:13px;color:#7A7267;margin-bottom:14px;">Produk terlaris kami siapkan di urutan teratas untuk Anda.</p>

            <!-- Category Filter Pills -->
            <div style="display:flex;gap:8px;overflow-x:auto;padding-bottom:6px;margin-bottom:18px;">
                <button type="button" class="cat-pill" onclick="setCatPill(this, 'all')" style="background:#FBECE5;color:#C7472D;border:none;border-radius:99px;padding:7px 13px;font-size:12px;font-weight:700;white-space:nowrap;cursor:pointer;">Semua menu</button>
                <button type="button" class="cat-pill" onclick="setCatPill(this, 'terlaris')" style="background:#F1EADF;color:#6E655B;border:none;border-radius:99px;padding:7px 13px;font-size:12px;font-weight:600;white-space:nowrap;cursor:pointer;">🔥 Terlaris</button>
                <button type="button" class="cat-pill" onclick="setCatPill(this, 'pentol')" style="background:#F1EADF;color:#6E655B;border:none;border-radius:99px;padding:7px 13px;font-size:12px;font-weight:600;white-space:nowrap;cursor:pointer;">Pentol bakar</button>
                <button type="button" class="cat-pill" onclick="setCatPill(this, 'paket')" style="background:#F1EADF;color:#6E655B;border:none;border-radius:99px;padding:7px 13px;font-size:12px;font-weight:600;white-space:nowrap;cursor:pointer;">Paket berbagi</button>
                <button type="button" class="cat-pill" onclick="setCatPill(this, 'tahu')" style="background:#F1EADF;color:#6E655B;border:none;border-radius:99px;padding:7px 13px;font-size:12px;font-weight:600;white-space:nowrap;cursor:pointer;">Tahu bakar</button>
            </div>

            <!-- Sub-heading -->
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                <div>
                    <h2 style="font-size:16px;font-weight:800;">Daftar Menu Pentol 99</h2>
                    <span style="font-size:11.5px;color:#9A9186;">Diurutkan dari produk paling laris</span>
                </div>
                <span class="status-pill status-red" style="font-size:10px;">{{ $allMenus->count() }} Pilihan Menu</span>
            </div>

            <!-- Product Cards Grid (Dynamic from Database) -->
            <div class="catalog-grid" id="catalogGrid">
                @foreach($allMenus as $menu)
                    @php
                        $currQty = (int) ($cart[$menu->id_Menu_item] ?? 0);
                        $maxPorsi = intdiv(max(0, $menu->Stok), max(1, $menu->isi_tusuk));
                        $isOutOfStock = ($menu->Stok <= 0 || $maxPorsi <= 0 || !$menu->is_available);

                        // Kategori data filter
                        $catAttr = 'all';
                        if ($menu->peringkat_saw !== null && $menu->peringkat_saw <= 3) {
                            $catAttr .= ' terlaris';
                        }
                        $catLower = strtolower($menu->kategori . ' ' . $menu->produk . ' ' . $menu->Nama_menu);
                        if (str_contains($catLower, 'pentol')) $catAttr .= ' pentol';
                        if (str_contains($catLower, 'paket') || str_contains($catLower, 'campur') || str_contains($catLower, 'berbagi')) $catAttr .= ' paket';
                        if (str_contains($catLower, 'tahu')) $catAttr .= ' tahu';

                        $rankClass = match($menu->peringkat_saw) {
                            1 => 'badge-rank-1',
                            2 => 'badge-rank-2',
                            3 => 'badge-rank-3',
                            default => null,
                        };
                        $rankLabel = match($menu->peringkat_saw) {
                            1 => '🔥 Terlaris #1',
                            2 => '⭐ Terlaris #2',
                            3 => '👍 Terlaris #3',
                            default => null,
                        };
                    @endphp

                    <!-- Hidden Input for Form Submission -->
                    <input type="hidden" name="items[{{ $menu->id_Menu_item }}]" id="inputItem_{{ $menu->id_Menu_item }}" value="{{ $currQty }}" data-price="{{ $menu->Harga }}" data-max="{{ $maxPorsi }}">

                    <div class="catalog-card {{ $isOutOfStock ? 'regular-border' : '' }}" data-cat="{{ $catAttr }}" id="card_{{ $menu->id_Menu_item }}">
                        <div class="catalog-card-image-wrap">
                            <img src="{{ asset($menu->foto_card ?: $menu->foto) }}" alt="{{ $menu->Nama_menu }}" class="catalog-card-img" style="{{ $isOutOfStock ? 'filter: grayscale(80%); opacity:0.8;' : '' }}">
                            @if($rankClass && !$isOutOfStock)
                                <div class="badge-rank-top {{ $rankClass }}">{{ $rankLabel }}</div>
                            @elseif($isOutOfStock)
                                <div class="badge-rank-top" style="background:#4A443E;">Habis</div>
                            @endif
                        </div>

                        <div class="catalog-card-title">{{ $menu->Nama_menu }}</div>
                        <div class="catalog-card-desc">{{ Str::limit($menu->deskripsi, 48) }}</div>

                        <!-- Real Stock Indicator -->
                        @if($isOutOfStock)
                            <div class="catalog-card-stock" style="color:#C7472D;font-weight:700;">Stok habis</div>
                        @else
                            <div class="catalog-card-stock">
                                {{ $menu->Stok }} tusuk ({{ $maxPorsi }} porsi)
                            </div>
                        @endif

                        <div class="catalog-card-price">Rp{{ number_format($menu->Harga, 0, ',', '.') }}</div>

                        <!-- Button / Stepper Controls -->
                        @if($isOutOfStock)
                            <button type="button" class="btn-disabled-stok" disabled>Stok habis</button>
                        @else
                            <!-- Tombol Tambah ke Keranjang Awal -->
                            <button type="button" class="btn-tambah" id="btnTambah_{{ $menu->id_Menu_item }}" onclick="addToCart({{ $menu->id_Menu_item }})" style="{{ $currQty > 0 ? 'display:none;' : '' }}">
                                <span>+</span>
                                <span>Tambah ke Keranjang</span>
                            </button>

                            <!-- Stepper Jumlah yang Ingin Dibeli -->
                            <div class="qty-control-peach" id="qtyControl_{{ $menu->id_Menu_item }}" style="{{ $currQty > 0 ? 'display:flex;' : 'display:none;' }}">
                                <button type="button" onclick="updateCardQty({{ $menu->id_Menu_item }}, -1)" title="Kurangi">−</button>
                                <span id="qtyDisplay_{{ $menu->id_Menu_item }}" style="font-weight:800;">{{ $currQty }}</span>
                                <button type="button" onclick="updateCardQty({{ $menu->id_Menu_item }}, 1)" title="Tambah">+</button>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Bottom Checkout Sticky Panel -->
        <div style="background-color:#FFFFFF;border-top:1px solid #EAE3D8;padding:16px 20px 20px;position:sticky;bottom:0;z-index:30;box-shadow:0 -4px 16px rgba(0,0,0,0.04);">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <div>
                    <div id="cartSummaryCount" style="font-size:11.5px;color:#7A7267;">0 porsi · 0 menu dipilih</div>
                    <div id="cartSummaryTotal" style="font-size:22px;font-weight:800;color:#1F1B18;margin-top:2px;">Rp0</div>
                </div>
                <span id="cartStatusPill" class="status-pill status-neutral">Pilih menu dahulu</span>
            </div>

            <button type="submit" id="btnSubmitCart" class="btn-primary-brand" style="width:100%;padding:13px;font-size:14px;border-radius:11px;" disabled>
                <span>→</span>
                <span>Lanjut ke Pesanan</span>
            </button>
        </div>
    </form>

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
        <div>Bara hangat dari Kediri & Malang, nikmat sampai tusuk terakhir.</div>
    </footer>
@endsection

@push('scripts')
<script>
    function setCatPill(btn, filter) {
        document.querySelectorAll('.cat-pill').forEach(b => {
            b.style.background = '#F1EADF';
            b.style.color = '#6E655B';
            b.style.fontWeight = '600';
        });
        btn.style.background = '#FBECE5';
        btn.style.color = '#C7472D';
        btn.style.fontWeight = '700';

        document.querySelectorAll('#catalogGrid .catalog-card').forEach(card => {
            if (filter === 'all' || (card.dataset.cat && card.dataset.cat.includes(filter))) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function addToCart(itemId) {
        const inp = document.getElementById('inputItem_' + itemId);
        const max = parseInt(inp.dataset.max, 10);

        if (max <= 0) {
            alert('Maaf, stok menu ini sedang habis.');
            return;
        }

        inp.value = 1;
        document.getElementById('qtyDisplay_' + itemId).textContent = '1';
        document.getElementById('btnTambah_' + itemId).style.display = 'none';
        document.getElementById('qtyControl_' + itemId).style.display = 'flex';

        recalculateCart();
    }

    function updateCardQty(itemId, delta) {
        const inp = document.getElementById('inputItem_' + itemId);
        const max = parseInt(inp.dataset.max, 10);
        let current = parseInt(inp.value, 10) || 0;
        let nextVal = current + delta;

        if (nextVal > max) {
            alert('Maaf, jumlah pesanan melebihi stok yang tersedia (Maksimal ' + max + ' porsi).');
            return;
        }

        if (nextVal <= 0) {
            inp.value = 0;
            document.getElementById('qtyDisplay_' + itemId).textContent = '0';
            document.getElementById('qtyControl_' + itemId).style.display = 'none';
            document.getElementById('btnTambah_' + itemId).style.display = 'flex';
        } else {
            inp.value = nextVal;
            document.getElementById('qtyDisplay_' + itemId).textContent = nextVal;
        }

        recalculateCart();
    }

    function recalculateCart() {
        let totalPorsi = 0;
        let menuCount = 0;
        let totalRp = 0;

        document.querySelectorAll('input[id^="inputItem_"]').forEach(inp => {
            const qty = parseInt(inp.value, 10) || 0;
            const price = parseInt(inp.dataset.price, 10) || 0;
            if (qty > 0) {
                totalPorsi += qty;
                menuCount++;
                totalRp += (qty * price);
            }
        });

        const countText = document.getElementById('cartSummaryCount');
        const totalText = document.getElementById('cartSummaryTotal');
        const pill = document.getElementById('cartStatusPill');
        const submitBtn = document.getElementById('btnSubmitCart');

        countText.textContent = totalPorsi + ' porsi · ' + menuCount + ' menu dipilih';
        totalText.textContent = 'Rp' + totalRp.toLocaleString('id-ID');

        if (totalPorsi > 0) {
            pill.className = 'status-pill status-green';
            pill.textContent = 'Siap dipesan';
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
        } else {
            pill.className = 'status-pill status-neutral';
            pill.textContent = 'Pilih menu dahulu';
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.5';
            submitBtn.style.cursor = 'not-allowed';
        }
    }

    // Hitung saat halaman pertama kali dibuka
    document.addEventListener('DOMContentLoaded', function () {
        recalculateCart();
    });
</script>
@endpush
