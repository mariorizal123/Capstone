@extends('layouts.seller')

@section('title', 'Analitik & Prediksi — Pentol Bakar 99')
@section('brand_sub', 'DIBAKAR. BIKIN NAGIH.')
@section('store_location', 'Warung Pusat · Malang')
@section('breadcrumb', 'Analitik & prediksi')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Analitik & prediksi</h1>
            <p class="page-subtitle">Pahami menu favorit dan rencanakan stok berdasarkan histori penjualan demo.</p>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <button type="button" class="btn-outline-white" onclick="document.getElementById('sawMlDetailPanel').style.display = document.getElementById('sawMlDetailPanel').style.display === 'none' ? 'block' : 'none'">
                <span>📊 Detail SAW & ML ({{ number_format($totalTransaksiDataset, 0, ',', '.') }} Data MySQL)</span>
            </button>
            <button type="button" class="btn-outline-white">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
                </svg>
                <span>1–7 Okt 2026</span>
            </button>
        </div>
    </div>

    <!-- 4 KPI Cards (Persis Gambar Analitik dan prediksi penjualan.png) -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top"><span>Penjualan 1–7 Okt</span></div>
            <div class="kpi-value">Rp4.092.000</div>
            <div class="kpi-foot">Hanya transaksi terverifikasi</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top"><span>Tusuk terjual</span></div>
            <div class="kpi-value">312</div>
            <div class="kpi-foot">3 produk terjual minggu ini</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top"><span>Menu paling laris</span></div>
            <div class="kpi-value md-text">Pentol Original</div>
            <div class="kpi-foot">178 tusuk · 57% penjualan</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top"><span>Estimasi 8–14 Okt</span></div>
            <div class="kpi-value brand-text">{{ $rencana7Hari->sum('prediksi_tusuk') }} tusuk</div>
            <div class="kpi-foot">Bukan jaminan penjualan</div>
        </div>
    </div>

    <!-- Main 2-Col Grid -->
    <div class="split-grid-dashboard" style="grid-template-columns: 1.72fr 1fr;">
        <!-- Left Column -->
        <div>
            <div class="card" style="margin-bottom: 20px;">
                <div class="card-header-row" style="align-items:center;">
                    <h2 class="card-title">Prediksi kebutuhan porsi</h2>
                    <span class="status-pill status-red">Estimasi · Data contoh</span>
                </div>

                <!-- Sub-info Box -->
                <div style="background-color:#FAF7F2;border-radius:10px;padding:12px 16px;display:grid;grid-template-columns:1.2fr 1fr;gap:12px;margin-bottom:14px;">
                    <div>
                        <div style="font-size:10px;font-weight:600;color:#9A9186;letter-spacing:0.05em;text-transform:uppercase;">MODEL DEMO</div>
                        <div style="font-size:12.5px;font-weight:700;margin-top:3px;">Regresi tren + pola hari mingguan</div>
                    </div>
                    <div>
                        <div style="font-size:10px;font-weight:600;color:#9A9186;letter-spacing:0.05em;text-transform:uppercase;">PERIODE ESTIMASI</div>
                        <div style="font-size:12.5px;font-weight:700;margin-top:3px;">8–14 Oktober 2026</div>
                    </div>
                </div>

                <!-- Legend -->
                <div style="display:flex;align-items:center;gap:20px;font-size:11.5px;color:#7A7267;margin-bottom:10px;">
                    <span style="display:inline-flex;align-items:center;gap:6px;">
                        <span style="width:14px;height:2.5px;background:#1F1B18;display:inline-block;"></span>
                        Histori terverifikasi
                    </span>
                    <span style="display:inline-flex;align-items:center;gap:6px;">
                        <span style="width:14px;height:2.5px;background:#C7472D;display:inline-block;"></span>
                        Estimasi penjualan
                    </span>
                    <span>Satuan: porsi</span>
                </div>

                <!-- SVG Line Chart -->
                <div style="width:100%;overflow-x:auto;">
                    <svg viewBox="0 0 600 220" style="width:100%;height:auto;display:block;">
                        <rect x="315" y="14" width="265" height="166" rx="6" fill="#F9EAE4" />

                        <g font-size="10.5" fill="#9A9186" font-family="Plus Jakarta Sans, sans-serif">
                            <text x="4" y="29">80</text>
                            <line x1="32" y1="25" x2="580" y2="25" stroke="#EFEAE1" stroke-width="1"/>

                            <text x="4" y="69">60</text>
                            <line x1="32" y1="65" x2="580" y2="65" stroke="#EFEAE1" stroke-width="1"/>

                            <text x="4" y="109">40</text>
                            <line x1="32" y1="105" x2="580" y2="105" stroke="#EFEAE1" stroke-width="1"/>

                            <text x="4" y="149">20</text>
                            <line x1="32" y1="145" x2="580" y2="145" stroke="#EFEAE1" stroke-width="1"/>

                            <text x="4" y="184">0</text>
                            <line x1="32" y1="180" x2="580" y2="180" stroke="#E5DEC9" stroke-width="1"/>
                        </g>

                        <polyline
                            fill="none"
                            stroke="#1F1B18"
                            stroke-width="2.4"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            points="50,111 95,103 140,89 185,68 230,105 270,101 315,78"
                        />

                        <polyline
                            fill="none"
                            stroke="#C7472D"
                            stroke-width="2.4"
                            stroke-dasharray="4 4"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            points="315,78 355,76 392,71 428,53 452,27 485,63 518,68 552,55"
                        />

                        <g font-size="10.5" fill="#7A7267" text-anchor="middle" font-family="Plus Jakarta Sans, sans-serif">
                            <text x="50" y="200">1 Okt</text>
                            <text x="140" y="200">3 Okt</text>
                            <text x="230" y="200">5 Okt</text>
                            <text x="315" y="200">7 Okt</text>
                            <text x="392" y="200">9 Okt</text>
                            <text x="452" y="200">11 Okt</text>
                            <text x="552" y="200">14 Okt</text>
                        </g>
                    </svg>
                </div>

                <div style="font-size:11.5px;color:#7A7267;margin-top:12px;line-height:1.5;">
                    Histori: 10 Sep–7 Okt 2026 (28 hari, 1.260 tusuk). Dibuat 7 Okt 2026, 14:00 WIB. Grafik menampilkan 7 hari histori terakhir + 7 hari estimasi.
                </div>
            </div>

            <!-- Ringkasan Performa Model -->
            <div class="card">
                <div class="card-header-row" style="align-items:center;">
                    <h2 class="card-title">Ringkasan performa model</h2>
                    <span class="badge-demo">Evaluasi demo</span>
                </div>

                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:14px;">
                    <div>
                        <div style="font-size:24px;font-weight:800;">12,8%</div>
                        <div style="font-size:11.5px;color:#9A9186;margin-top:2px;">MAPE · galat relatif</div>
                    </div>
                    <div>
                        <div style="font-size:24px;font-weight:800;">6,4 porsi</div>
                        <div style="font-size:11.5px;color:#9A9186;margin-top:2px;">MAE · galat rata-rata</div>
                    </div>
                    <div>
                        <div style="font-size:24px;font-weight:800;">14 hari</div>
                        <div style="font-size:11.5px;color:#9A9186;margin-top:2px;">Periode pengujian</div>
                    </div>
                </div>

                <div style="font-size:11.5px;color:#7A7267;">
                    Latih: 10–23 Sep · Uji: 24 Sep–7 Okt. Semua hasil di atas adalah data contoh, bukan performa model nyata atau klaim akurasi.
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div>
            <!-- Produk Terlaris -->
            <div class="card" style="margin-bottom: 20px;">
                <h2 class="card-title">Produk terlaris</h2>
                <p class="card-subtitle" style="margin-bottom:16px;">1–7 Okt 2026 · 312 porsi terverifikasi</p>

                <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                    <span style="font-size:12.5px;font-weight:700;color:#7A7267;width:12px;">1</span>
                    <img src="{{ asset('images/pentol-original-thumb.png') }}" alt="Pentol Original" class="item-thumb">
                    <div style="flex:1;">
                        <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;">
                            <span style="font-weight:700;">Pentol Original</span>
                            <span style="color:#7A7267;">999 tusuk</span>
                        </div>
                        <div style="height:5px;background:#F1EADF;border-radius:99px;overflow:hidden;">
                            <div style="width:57%;height:100%;background:#C7472D;border-radius:99px;"></div>
                        </div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                    <span style="font-size:12.5px;font-weight:700;color:#7A7267;width:12px;">2</span>
                    <img src="{{ asset('images/pentol-pedas.png') }}" alt="Pentol Pedas" class="item-thumb">
                    <div style="flex:1;">
                        <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;">
                            <span style="font-weight:700;">Pentol Pedas</span>
                            <span style="color:#7A7267;">100 tusuk</span>
                        </div>
                        <div style="height:5px;background:#F1EADF;border-radius:99px;overflow:hidden;">
                            <div style="width:32%;height:100%;background:#7A5A46;border-radius:99px;"></div>
                        </div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                    <span style="font-size:12.5px;font-weight:700;color:#7A7267;width:12px;">3</span>
                    <img src="{{ asset('images/pentol-keju.png') }}" alt="Pentol Manis" class="item-thumb">
                    <div style="flex:1;">
                        <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;">
                            <span style="font-weight:700;">Pentol Manis</span>
                            <span style="color:#7A7267;">20 tusuk</span>
                        </div>
                        <div style="height:5px;background:#F1EADF;border-radius:99px;overflow:hidden;">
                            <div style="width:12%;height:100%;background:#D3AB8A;border-radius:99px;"></div>
                        </div>
                    </div>
                </div>

                <div style="font-size:11.5px;color:#9A9186;padding-top:6px;">Paket : 0 porsi · stok habis</div>
            </div>

            <!-- Rencana Stok 7 Hari (Dari Database MySQL prediksi_penjualan) -->
            <div class="card">
                <h2 class="card-title" style="margin-bottom:14px;">Rencana stok 7 hari</h2>

                <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;">
                    @foreach($rencana7Hari as $row)
                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#7A7267;">{{ $row->label_periode }}</span>
                            <span style="font-weight:700;">{{ $row->prediksi_tusuk }} tusuk</span>
                        </div>
                    @endforeach
                </div>

                <div style="border-top:1px solid #F0EAE1;margin-top:14px;padding-top:14px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;font-weight:700;">Total estimasi</span>
                    <span style="font-size:15px;font-weight:800;color:#C7472D;">{{ $rencana7Hari->sum('prediksi_tusuk') }} tusuk</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Lengkap SPK SAW & Machine Learning Sesuai Laporan Capstone & Notebook (Dapat Dibuka/Tutup) -->
    <div id="sawMlDetailPanel" style="display:none;margin-top:20px;margin-bottom:20px;">
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header-row" style="align-items:center;">
                <div>
                    <h2 class="card-title">Matriks Peringkat SAW 12 Alternatif Produk-Varian (Database MySQL: {{ number_format($totalTransaksiDataset, 0, ',', '.') }} Transaksi · {{ number_format($totalUnitDataset, 0, ',', '.') }} Tusuk)</h2>
                    <p class="card-subtitle">Kriteria Benefit: C1 Kuantitas (0.25), C2 Frekuensi (0.20), C3 Pelanggan Unik (0.15), C4 Rata Beli (0.10), C5 Momentum 3 Bln (0.15), C6 Prediksi 30 Hari (0.15)</p>
                </div>
                <a href="{{ route('analitik', ['recalc_saw' => 1]) }}" class="btn-primary-brand" style="padding:8px 14px;font-size:12px;">
                    ↻ Hitung Ulang SAW dari MySQL
                </a>
            </div>

            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>RANK</th>
                            <th>ALTERNATIF PRODUK - VARIAN</th>
                            <th>C1 (UNIT)</th>
                            <th>C2 (TRX)</th>
                            <th>C3 (UNIK)</th>
                            <th>C4 (RATA)</th>
                            <th>C5 (3 BLN)</th>
                            <th>C6 (30 HR)</th>
                            <th>SKOR PREFERENSI (V)</th>
                            <th>MONTE CARLO TOP-3</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sawProdukVarian as $s)
                            <tr class="{{ $s->peringkat <= 3 ? 'row-selected' : '' }}">
                                <td><span class="status-pill {{ $s->peringkat <= 3 ? 'status-red' : 'status-neutral' }}">#{{ $s->peringkat }}</span></td>
                                <td style="font-weight:700;">{{ $s->alternatif }}</td>
                                <td>{{ number_format($s->c1_kuantitas, 0, ',', '.') }}</td>
                                <td>{{ number_format($s->c2_frekuensi, 0, ',', '.') }}</td>
                                <td>{{ $s->c3_pelanggan_unik }}</td>
                                <td>{{ number_format($s->c4_rata_beli, 2, ',', '.') }}</td>
                                <td>{{ number_format($s->c5_momentum_3bln, 0, ',', '.') }}</td>
                                <td>{{ number_format($s->c6_prediksi_30hari, 1, ',', '.') }}</td>
                                <td style="font-weight:800;color:#C7472D;">{{ number_format($s->skor_preferensi_v, 4) }}</td>
                                <td><span class="status-pill {{ $s->prob_top_3 >= 90 ? 'status-green' : 'status-neutral' }}">{{ number_format($s->prob_top_3, 0) }}%</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Perencanaan Stok Mingguan 4 Minggu ke Depan & Alokasi Bumbu (Gradient Boosting & Random Forest) -->
        <div class="split-grid-dashboard" style="grid-template-columns:1fr 1fr;">
            <div class="card">
                <h2 class="card-title" style="margin-bottom:4px;">Prediksi Stok Mingguan (4 Minggu ke Depan — Gradient Boosting)</h2>
                <p class="card-subtitle" style="margin-bottom:14px;">Evaluasi Backtest Harian: MAPE = 13,01% · WAPE = 13,37% · MAE = 123,2 tusuk</p>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>MINGGU</th>
                                <th>ESTIMASI</th>
                                <th>BUFFER (+10%)</th>
                                <th>PENTOL (48,9%)</th>
                                <th>CAMPUR (31,4%)</th>
                                <th>TAHU (19,7%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prediksiMingguanNov as $pm)
                                <tr>
                                    <td style="font-weight:700;">{{ $pm->label_periode }}</td>
                                    <td>{{ number_format($pm->prediksi_tusuk, 0, ',', '.') }}</td>
                                    <td style="font-weight:700;color:#C7472D;">{{ number_format($pm->stok_buffer_10, 0, ',', '.') }}</td>
                                    <td>{{ number_format($pm->stok_pentol, 0, ',', '.') }}</td>
                                    <td>{{ number_format($pm->stok_campur, 0, ',', '.') }}</td>
                                    <td>{{ number_format($pm->stok_tahu, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <h2 class="card-title" style="margin-bottom:4px;">Rencana Kebutuhan Stok Harian & Bumbu (1–7 Nov 2026)</h2>
                <p class="card-subtitle" style="margin-bottom:14px;">Proporsi Empiris SAW: Pedas 42% · Manis 26,6% · Kacang 19,1% · Original 12,3%</p>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>HARI / TGL</th>
                                <th>STOK (+10%)</th>
                                <th>PEDAS</th>
                                <th>MANIS</th>
                                <th>KACANG</th>
                                <th>ORIGINAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prediksiHarianNov as $ph)
                                <tr>
                                    <td style="font-weight:700;">{{ $ph->label_periode }}</td>
                                    <td style="font-weight:700;color:#C7472D;">{{ number_format($ph->stok_buffer_10, 0, ',', '.') }} tsk</td>
                                    <td>{{ $ph->bumbu_pedas }}</td>
                                    <td>{{ $ph->bumbu_manis }}</td>
                                    <td>{{ $ph->bumbu_kacang }}</td>
                                    <td>{{ $ph->bumbu_original }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Yellow Note Banner -->
    <div style="background-color:#FDF3DC;border-radius:12px;padding:14px 18px;display:flex;align-items:center;gap:12px;font-size:12.5px;color:#8D571D;margin-top:4px;">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
            <path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/>
        </svg>
        <span>Untuk perencanaan, bukan kepastian. Pertimbangkan stok bahan, cuaca, promo, dan pesanan aktual sebelum menambah produksi. Model pada desain ini tidak dijalankan.</span>
    </div>

    <div class="page-footer-note">Pentol Bakar99 · Seluruh metrik, pelanggan, dan transaksi adalah data.</div>
@endsection
