@extends('layouts.buyer')

@section('title', 'Ringkasan Pesanan — Pentol Bakar 99')
@section('tagline', 'Konfirmasi Pesanan')
@section('step', '2')

@section('content')
    <form action="{{ route('pesanan.checkout') }}" method="POST">
        @csrf
        <div class="buyer-body">
            <a href="{{ route('katalog') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:#C7472D;margin-bottom:10px;">
                <span>←</span>
                <span>Kembali ke menu</span>
            </a>

            @if(session('error'))
                <div style="background:#FCEAE4;border:1px solid #F1D4CA;color:#C7472D;padding:10px 14px;border-radius:10px;font-size:12px;font-weight:600;margin-bottom:14px;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <h1 style="font-size:24px;font-weight:800;letter-spacing:-0.025em;margin-bottom:4px;">Pesananmu, siap dibakar.</h1>
            <p style="font-size:13px;color:#7A7267;margin-bottom:18px;">Periksa kembali jumlah menu dan lengkapi data pemesan di bawah.</p>

            <!-- Card 1: Menu pilihanmu -->
            <div class="card" style="padding:18px;margin-bottom:14px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <h2 style="font-size:15.5px;font-weight:800;">Menu Pilihan Anda</h2>
                    <span id="summaryBadgeTusuk" class="status-pill status-red" style="font-size:11px;">{{ $totalTusuk }} tusuk</span>
                </div>

                @foreach($cartItems as $idx => $ci)
                    @php
                        $m = $ci['menu'];
                        $max = $ci['max_porsi'];
                    @endphp
                    <div style="{{ !$loop->last ? 'padding-bottom:14px;border-bottom:1px solid #F0EAE1;margin-bottom:14px;' : '' }}">
                        <input type="hidden" name="qty[{{ $m->id_Menu_item }}]" id="hiddenQty_{{ $m->id_Menu_item }}" value="{{ $ci['qty'] }}" data-price="{{ $m->Harga }}" data-max="{{ $max }}" data-tusuk="{{ $m->isi_tusuk }}">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                            <img src="{{ asset($m->foto_card ?: $m->foto) }}" alt="{{ $m->Nama_menu }}" style="width:58px;height:58px;border-radius:12px;object-fit:cover;">
                            <div>
                                <div style="font-size:14px;font-weight:700;">{{ $m->Nama_menu }}</div>
                                <div style="font-size:11.5px;color:#7A7267;margin-top:2px;">Isi {{ $m->isi_tusuk }} tusuk · Rp{{ number_format($m->Harga, 0, ',', '.') }}/porsi</div>
                                <div id="subText_{{ $m->id_Menu_item }}" style="font-size:13.5px;font-weight:800;color:#C7472D;margin-top:3px;">Rp{{ number_format($ci['subtotal'], 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;">
                            <div>
                                <span style="font-size:12px;color:#7A7267;">Jumlah porsi</span>
                                <div style="font-size:10.5px;color:#9A9186;">(Maksimal: {{ $max }} porsi)</div>
                            </div>
                            <div style="display:inline-flex;align-items:center;justify-content:space-between;width:104px;border:1px solid #E5DEC9;border-radius:8px;padding:5px 12px;background:#FAF7F2;">
                                <button type="button" onclick="updateSummaryItem({{ $m->id_Menu_item }}, -1)" style="background:none;border:none;color:#C7472D;font-weight:700;font-size:16px;cursor:pointer;">−</button>
                                <span id="sumQty_{{ $m->id_Menu_item }}" style="font-size:13px;font-weight:800;">{{ $ci['qty'] }}</span>
                                <button type="button" onclick="updateSummaryItem({{ $m->id_Menu_item }}, 1)" style="background:none;border:none;color:#C7472D;font-weight:700;font-size:16px;cursor:pointer;">+</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Card 2: Catatan untuk penjual -->
            <div class="card" style="padding:18px;margin-bottom:14px;">
                <label class="form-label" style="margin-bottom:6px;">Catatan untuk Penjual</label>
                <textarea name="catatan" class="form-textarea" style="min-height:74px;" placeholder="Tuliskan catatan pesanan (contoh: saus dipisah, tingkat pedas sedang, minta tusuk lebih, dll)">{{ old('catatan') }}</textarea>
                <div style="font-size:11.5px;color:#9A9186;margin-top:6px;">Catatan ini tersimpan langsung di database dan dibaca kasir.</div>
            </div>

            <!-- Card 3: Data pelanggan -->
            <div class="card" style="padding:18px;margin-bottom:14px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:14px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C7472D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                    <h2 style="font-size:15.5px;font-weight:800;">Data Pemesan</h2>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama_customer" class="form-input" value="{{ old('nama_customer') }}" placeholder="Masukkan nama Anda" required>
                </div>

                <div class="form-group" style="margin-bottom:6px;">
                    <label class="form-label">Nomor WhatsApp Aktif *</label>
                    <input type="text" name="No_hp" class="form-input" value="{{ old('No_hp') }}" placeholder="Contoh: 081234567890" required>
                </div>
                <div style="font-size:11.5px;color:#9A9186;">Digunakan untuk konfirmasi pesanan dan notifikasi pengambilan.</div>
            </div>

            <!-- Card 4: Cara menerima -->
            <div class="card" style="padding:18px;margin-bottom:14px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                    <h2 style="font-size:15.5px;font-weight:800;">Pengambilan Pesanan</h2>
                    <span class="status-pill status-red">Ambil di Warung</span>
                </div>

                <div style="display:flex;align-items:flex-start;gap:8px;margin-bottom:14px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#C7472D" stroke-width="2.2" style="margin-top:2px;flex-shrink:0;">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                    </svg>
                    <div>
                        <div style="font-size:13px;font-weight:700;">Pentol Bakar 99 · Warung Pusat</div>
                        <div style="font-size:11.5px;color:#7A7267;margin-top:2px;">Jl. Soekarno Hatta No. 18, Malang (Buka 10:00–21:00 WIB)</div>
                    </div>
                </div>

                <div>
                    <label class="form-label">Perkiraan Waktu Pengambilan</label>
                    <input type="text" name="waktu_ambil" class="form-input" value="{{ old('waktu_ambil', date('d M Y') . ' · ' . date('H:i', strtotime('+30 minutes')) . ' WIB') }}" placeholder="Contoh: 15:30 WIB">
                </div>
            </div>

            <!-- Card 5: Ringkasan biaya -->
            <div class="card" style="padding:18px;margin-bottom:18px;">
                <h2 style="font-size:15.5px;font-weight:800;margin-bottom:12px;">Rincian Pembayaran</h2>

                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px;">
                    <span id="sumSubtotalLabel" style="color:#7A7267;">Subtotal · {{ $totalTusuk }} tusuk ({{ $totalPorsi }} porsi)</span>
                    <span id="sumSubtotalVal" style="font-weight:700;">Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px;padding-bottom:12px;border-bottom:1px solid #F0EAE1;">
                    <span style="color:#7A7267;">Biaya Pelayanan</span>
                    <span style="font-weight:700;color:#2E6F4E;">GRATIS</span>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;">
                    <span style="font-size:14.5px;font-weight:800;">Total Tagihan</span>
                    <span id="sumGrandTotalVal" style="font-size:22px;font-weight:800;color:#C7472D;">Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" id="btnSubmitCheckout" class="btn-primary-brand" style="width:100%;padding:13px;font-size:14px;border-radius:11px;margin-bottom:14px;">
                <span>→</span>
                <span>Lanjut ke Pembayaran QRIS</span>
            </button>

            <div style="text-align:center;font-size:11.5px;color:#9A9186;">
                Pesanan akan langsung masuk ke panel dapur warung untuk diverifikasi.
            </div>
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
        <div>Hangat dari bara api, nikmat sampai tusuk terakhir.</div>
    </footer>
@endsection

@push('scripts')
<script>
    function updateSummaryItem(id, delta) {
        const inp = document.getElementById('hiddenQty_' + id);
        const span = document.getElementById('sumQty_' + id);
        const max = parseInt(inp.dataset.max, 10);
        let q = parseInt(inp.value, 10) + delta;

        if (q > max) {
            alert('Maaf, pesanan melebihi stok yang tersedia (Maksimal ' + max + ' porsi).');
            return;
        }

        if (q <= 0) {
            if (confirm('Hapus menu ini dari pesanan?')) {
                q = 0;
            } else {
                return;
            }
        }

        inp.value = q;
        span.textContent = q;
        const price = parseInt(inp.dataset.price, 10);
        document.getElementById('subText_' + id).textContent = 'Rp' + (q * price).toLocaleString('id-ID');

        let totalPorsi = 0;
        let totalTusuk = 0;
        let totalHarga = 0;

        document.querySelectorAll('input[id^="hiddenQty_"]').forEach(el => {
            const qty = parseInt(el.value, 10);
            const pr = parseInt(el.dataset.price, 10);
            const t = parseInt(el.dataset.tusuk, 10) || 5;
            totalPorsi += qty;
            totalTusuk += (qty * t);
            totalHarga += (qty * pr);
        });

        document.getElementById('summaryBadgeTusuk').textContent = totalTusuk + ' tusuk';
        document.getElementById('sumSubtotalLabel').textContent = 'Subtotal · ' + totalTusuk + ' tusuk (' + totalPorsi + ' porsi)';
        document.getElementById('sumSubtotalVal').textContent = 'Rp' + totalHarga.toLocaleString('id-ID');
        document.getElementById('sumGrandTotalVal').textContent = 'Rp' + totalHarga.toLocaleString('id-ID');

        const btn = document.getElementById('btnSubmitCheckout');
        if (totalPorsi === 0) {
            btn.disabled = true;
            btn.style.opacity = '0.5';
            btn.style.cursor = 'not-allowed';
        } else {
            btn.disabled = false;
            btn.style.opacity = '1';
            btn.style.cursor = 'pointer';
        }
    }
</script>
@endpush
