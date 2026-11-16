@extends('layouts.seller')

@section('title', 'Kelola Produk — Pentol Bakar 99')
@section('brand_sub', 'DIBAKAR. BIKIN NAGIH.')
@section('store_location', 'Warung Pusat · Kediri')
@section('breadcrumb', 'Produk')

@section('content')
    @if(session('success'))
        <div style="background:#E7F3EC;border:1px solid #B7DFC7;color:#2E6F4E;padding:12px 16px;border-radius:10px;font-size:13px;font-weight:600;margin-bottom:18px;">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="page-header">
        <div>
            <h1 class="page-title">Kelola produk</h1>
            <p class="page-subtitle">Atur menu, harga, dan stok. Perubahan tampil di katalog pembeli.</p>
        </div>
        <button type="button" class="btn-primary-brand" onclick="switchProductTab('add')">
            <span>+</span>
            <span>Tambah produk</span>
        </button>
    </div>

    <!-- 4 Compact KPI Strip -->
    <div class="kpi-strip">
        <div class="kpi-strip-card">
            <span class="kpi-strip-num">{{ $totalProduk }}</span>
            <span class="kpi-strip-label">Total produk</span>
        </div>
        <div class="kpi-strip-card">
            <span class="kpi-strip-num">{{ $produkTersedia }}</span>
            <span class="kpi-strip-label">Produk tersedia</span>
        </div>
        <div class="kpi-strip-card">
            <span class="kpi-strip-num">{{ $stokSiapJual }}</span>
            <span class="kpi-strip-label">Stok siap jual (porsi)</span>
        </div>
        <div class="kpi-strip-card">
            <span class="kpi-strip-num brand-text">{{ $perluPerhatian }}</span>
            <span class="kpi-strip-label">Perlu perhatian</span>
        </div>
    </div>

    <div class="split-grid-dashboard" style="grid-template-columns: 1.72fr 1fr;">
        <!-- Left Column: Product Table + Info Box -->
        <div>
            <div class="card" style="margin-bottom: 18px;">
                <div class="card-header-row" style="align-items:center;">
                    <h2 class="card-title">Daftar produk</h2>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <button type="button" onclick="toggleAll12Products()" class="badge-demo" style="border:none;cursor:pointer;" id="btnToggle12">
                            Lihat 12 Menu SAW ({{ $allProducts->count() }})
                        </button>
                        <span class="badge-demo">{{ $featuredProducts->count() }} produk</span>
                    </div>
                </div>

                <div class="filter-row">
                    <div class="search-box">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9A9186" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" id="productSearchInput" placeholder="Cari nama atau kode produk..." oninput="filterProductTable()">
                    </div>
                    <select id="statusFilterSelect" onchange="filterProductTable()" class="btn-outline-white" style="padding:9px 14px;outline:none;">
                        <option value="all">Semua status</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Stok menipis">Stok menipis</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>

                <div style="overflow-x:auto;">
                    <table class="data-table" id="productTable">
                        <thead>
                            <tr>
                                <th>PRODUK</th>
                                <th>HARGA</th>
                                <th>STOK</th>
                                <th>STATUS</th>
                                <th style="width:40px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allProducts as $idx => $prod)
                                @php
                                    if ($prod->Stok <= 0 || !$prod->is_available) {
                                        $statusLabel = 'Habis';
                                        $statusClass = 'status-neutral';
                                    } elseif ($prod->Stok <= 10) {
                                        $statusLabel = 'Stok menipis';
                                        $statusClass = 'status-yellow';
                                    } else {
                                        $statusLabel = 'Aktif';
                                        $statusClass = 'status-green';
                                    }
                                    $subInfo = match($prod->kode_produk) {
                                        'PRD-001' => 'PRD-001 · 5 butir · Kecap manis',
                                        'PRD-002' => 'PRD-002 · 5 butir · Sambal bara',
                                        'PRD-003' => 'PRD-003 · 5 butir · Saus keju',
                                        'PRD-004' => 'PRD-004 · 20 butir · Dua saus',
                                        default => "{$prod->kode_produk} · {$prod->isi_tusuk} butir · {$prod->variant} (SAW #{$prod->peringkat_saw})",
                                    };
                                @endphp
                                <tr class="clickable-row {{ $idx === 0 ? 'row-selected' : '' }} {{ !$prod->is_featured ? 'extra-saw-row' : '' }}"
                                    style="{{ !$prod->is_featured ? 'display:none;' : '' }}"
                                    data-status="{{ $statusLabel }}"
                                    onclick="selectProductRow(this, {{ $prod->id_Menu_item }}, '{{ addslashes($prod->Nama_menu) }}', '{{ addslashes($prod->deskripsi) }}', 'Rp {{ number_format($prod->harga_per_tusuk, 0, ',', '.') }}', '{{ $prod->Stok }}', '{{ addslashes($prod->kategori) }}', '{{ asset($prod->foto) }}', {{ $prod->is_available ? 'true' : 'false' }}, '{{ addslashes($prod->produk) }}', '{{ addslashes($prod->variant) }}', {{ $prod->Harga }})">
                                    <td>
                                        <div style="display:flex;align-items:center;gap:12px;">
                                            <img src="{{ asset($prod->foto) }}" alt="{{ $prod->Nama_menu }}" class="item-thumb">
                                            <div>
                                                <div class="item-name">{{ $prod->Nama_menu }}</div>
                                                <div class="item-sub">{{ $subInfo }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="font-weight:700;">Rp{{ number_format($prod->Harga, 0, ',', '.') }}</td>
                                    <td>
                                        <div style="font-weight:700;font-size:14px;{{ $prod->Stok <= 10 ? 'color:#A8651E;' : '' }}">{{ $prod->Stok }}</div>
                                        <div style="font-size:11px;color:#9A9186;">Tusuk</div>
                                    </td>
                                    <td><span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                    <td style="text-align:right;color:{{ $idx === 0 ? '#C7472D' : '#7A7267' }};">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;padding-top:12px;border-top:1px solid #F2EDE4;font-size:12px;">
                    <span id="productCountFooter" style="color:#7A7267;">Menampilkan {{ $featuredProducts->count() }} dari {{ $featuredProducts->count() }} produk</span>
                    <span style="color:#C7472D;font-weight:600;">Diperbarui 14:20 WIB</span>
                </div>
            </div>

            <div class="card-beige" style="padding:18px 22px;">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7A7267" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
                    </svg>
                    <span style="font-size:14px;font-weight:700;">Stok dihitung per tusuk</span>
                </div>
                <div style="font-size:12.5px;color:#7A7267;padding-left:26px;">Satu tusuk berharga Rp.1000,00</div>
            </div>
        </div>

        <!-- Right Column: Edit / Add Product Form (Tersambung ke MySQL) -->
        @php $first = $featuredProducts->first(); @endphp
        <div class="card">
            <div class="segmented-tabs">
                <button type="button" id="tabAddBtn" class="seg-tab" onclick="switchProductTab('add')">Tambah baru</button>
                <button type="button" id="tabEditBtn" class="seg-tab active" onclick="switchProductTab('edit')">Edit produk</button>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <h2 class="card-title" id="editorHeading">{{ $first->Nama_menu ?? 'Pentol Original' }}</h2>
                <button type="button" style="background:none;border:none;font-size:18px;color:#7A7267;cursor:pointer;">×</button>
            </div>

            <form action="{{ route('produk.simpan') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id_Menu_item" id="fieldId" value="{{ $first->id_Menu_item ?? 1 }}">
                <input type="hidden" name="is_available" id="fieldAvailable" value="1">

                <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;">
                    <img id="editorPhoto" src="{{ asset($first->foto ?? 'images/pentol-original.png') }}" alt="Foto Produk" style="width:74px;height:70px;border-radius:12px;object-fit:cover;">
                    <div>
                        <label for="fotoUploadInput" style="font-size:12.5px;font-weight:700;color:#C7472D;cursor:pointer;display:block;">Ganti foto produk</label>
                        <input type="file" id="fotoUploadInput" name="foto_upload" accept="image/*" style="display:none;" onchange="previewSelectedPhoto(this)">
                        <div style="font-size:11px;color:#9A9186;margin-top:3px;">JPG / PNG · Maks. 2 MB Rasio 1:1 disarankan</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama produk *</label>
                    <input type="text" name="Nama_menu" id="fieldName" class="form-input" value="{{ $first->Nama_menu ?? 'Pentol Original' }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="fieldDesc" class="form-textarea">{{ $first->deskripsi ?? 'Pentol bakar berbalut kecap manis, gurih dengan aroma bara.' }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;" class="form-group">
                    <div>
                        <label class="form-label">Harga per tusuk *</label>
                        <input type="text" name="harga_per_tusuk" id="fieldPrice" class="form-input" value="Rp {{ number_format($first->harga_per_tusuk ?? 1000, 0, ',', '.') }}">
                    </div>
                    <div>
                        <label class="form-label">Stok (tusuk) *</label>
                        <input type="number" name="Stok" id="fieldStock" class="form-input" value="{{ $first->Stok ?? 48 }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" id="fieldCategory" class="form-input" value="{{ $first->kategori ?? 'Pentol bakar' }}">
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0 18px;">
                    <div>
                        <div style="font-size:12.5px;font-weight:700;">Tampilkan di katalog</div>
                        <div style="font-size:11px;color:#9A9186;margin-top:2px;">Produk aktif dan dapat dipesan</div>
                    </div>
                    <button type="button" id="catalogToggle" onclick="toggleAvailableSwitch()" style="width:42px;height:24px;border-radius:999px;background:#C7472D;border:none;position:relative;cursor:pointer;">
                        <span id="catalogToggleKnob" style="position:absolute;right:3px;top:3px;width:18px;height:18px;border-radius:50%;background:#FFFFFF;transition:all 0.15s;"></span>
                    </button>
                </div>

                <button type="submit" class="btn-primary-brand" style="width:100%;padding:12px;margin-bottom:10px;">
                    <span>✓</span>
                    <span>Simpan perubahan</span>
                </button>
                <button type="button" class="btn-outline-white" style="width:100%;justify-content:center;padding:11px;" onclick="window.location.reload()">
                    Batal
                </button>
            </form>
        </div>
    </div>

    <div class="page-footer-note">Pentol Bakar99 · Seluruh metrik, pelanggan, dan transaksi adalah data demo.</div>
@endsection

@push('scripts')
<script>
    let showAll12 = false;

    function selectProductRow(row, id, name, desc, price, stock, category, imgUrl, available) {
        document.querySelectorAll('#productTable tbody tr').forEach(r => r.classList.remove('row-selected'));
        row.classList.add('row-selected');
        document.getElementById('tabEditBtn').classList.add('active');
        document.getElementById('tabAddBtn').classList.remove('active');
        document.getElementById('fieldId').value = id;
        document.getElementById('editorHeading').textContent = name;
        document.getElementById('fieldName').value = name;
        document.getElementById('fieldDesc').value = desc;
        document.getElementById('fieldPrice').value = price;
        document.getElementById('fieldStock').value = stock;
        document.getElementById('fieldCategory').value = category;
        document.getElementById('editorPhoto').src = imgUrl;
        setAvailableUI(available);
    }

    function setAvailableUI(isAvail) {
        const inp = document.getElementById('fieldAvailable');
        const btn = document.getElementById('catalogToggle');
        const knob = document.getElementById('catalogToggleKnob');
        inp.value = isAvail ? '1' : '0';
        btn.style.background = isAvail ? '#C7472D' : '#CFC7BD';
        knob.style.right = isAvail ? '3px' : '21px';
    }

    function toggleAvailableSwitch() {
        const cur = document.getElementById('fieldAvailable').value === '1';
        setAvailableUI(!cur);
    }

    function switchProductTab(mode) {
        if (mode === 'add') {
            document.getElementById('tabAddBtn').classList.add('active');
            document.getElementById('tabEditBtn').classList.remove('active');
            document.getElementById('fieldId').value = '';
            document.getElementById('editorHeading').textContent = 'Tambah produk baru';
            document.getElementById('fieldName').value = '';
            document.getElementById('fieldDesc').value = '';
            document.getElementById('fieldPrice').value = 'Rp 1.000';
            document.getElementById('fieldStock').value = '25';
            document.getElementById('fieldCategory').value = 'Pentol bakar';
            setAvailableUI(true);
        } else {
            document.getElementById('tabEditBtn').classList.add('active');
            document.getElementById('tabAddBtn').classList.remove('active');
        }
    }

    function toggleAll12Products() {
        showAll12 = !showAll12;
        document.querySelectorAll('.extra-saw-row').forEach(tr => {
            tr.style.display = showAll12 ? '' : 'none';
        });
        document.getElementById('btnToggle12').textContent = showAll12 ? 'Tampilkan 4 Produk Utama' : 'Lihat 12 Menu SAW (12)';
        document.getElementById('productCountFooter').textContent = showAll12 ? 'Menampilkan 12 dari 12 produk (3 Produk × 4 Varian)' : 'Menampilkan 4 dari 4 produk';
    }

    function filterProductTable() {
        const q = document.getElementById('productSearchInput').value.toLowerCase();
        const st = document.getElementById('statusFilterSelect').value;
        document.querySelectorAll('#productTable tbody tr').forEach(tr => {
            if (!showAll12 && tr.classList.contains('extra-saw-row') && q === '') {
                tr.style.display = 'none';
                return;
            }
            const matchText = tr.textContent.toLowerCase().includes(q);
            const matchStatus = st === 'all' || tr.dataset.status === st;
            tr.style.display = (matchText && matchStatus) ? '' : 'none';
        });
    }

    function previewSelectedPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => document.getElementById('editorPhoto').src = e.target.result;
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
