<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\PeringkatSaw;
use Illuminate\Support\Facades\DB;

class SawAndForecastService
{
    /**
     * Hitung ulang matriks keputusan X, matriks ternormalisasi R, dan skor preferensi V
     * untuk metode Simple Additive Weighting (SAW) langsung dari tabel MySQL transaksi_penjualan.
     */
    public function recalculateSaw(array $weights = [0.25, 0.20, 0.15, 0.10, 0.15, 0.15]): array
    {
        $sumW = array_sum($weights);
        if ($sumW <= 0) {
            $weights = [0.25, 0.20, 0.15, 0.10, 0.15, 0.15];
        } else {
            $weights = array_map(fn ($w) => $w / $sumW, $weights);
        }

        // Query agregat 12 alternatif produk-varian dari MySQL
        $rows = DB::table('transaksi_penjualan')
            ->selectRaw("
                produk,
                variant,
                CONCAT(produk, ' - ', variant) as alternatif,
                SUM(jumlah) as c1_kuantitas,
                COUNT(*) as c2_frekuensi,
                COUNT(DISTINCT customer_id) as c3_pelanggan_unik,
                AVG(jumlah) as c4_rata_beli,
                SUM(CASE WHEN tgl_jual >= '2026-08-01' THEN jumlah ELSE 0 END) as c5_momentum_3bln
            ")
            ->groupBy('produk', 'variant')
            ->get();

        if ($rows->isEmpty()) {
            return [];
        }

        $items = [];
        foreach ($rows as $r) {
            $c5 = (int) $r->c5_momentum_3bln;
            $items[] = [
                'produk' => $r->produk,
                'variant' => $r->variant,
                'alternatif' => $r->alternatif,
                'c1_kuantitas' => (int) $r->c1_kuantitas,
                'c2_frekuensi' => (int) $r->c2_frekuensi,
                'c3_pelanggan_unik' => (int) $r->c3_pelanggan_unik,
                'c4_rata_beli' => round((float) $r->c4_rata_beli, 2),
                'c5_momentum_3bln' => $c5,
                'c6_prediksi_30hari' => round($c5 / 3.0, 1),
            ];
        }

        $maxC1 = max(array_column($items, 'c1_kuantitas')) ?: 1;
        $maxC2 = max(array_column($items, 'c2_frekuensi')) ?: 1;
        $maxC3 = max(array_column($items, 'c3_pelanggan_unik')) ?: 1;
        $maxC4 = max(array_column($items, 'c4_rata_beli')) ?: 1;
        $maxC5 = max(array_column($items, 'c5_momentum_3bln')) ?: 1;
        $maxC6 = max(array_column($items, 'c6_prediksi_30hari')) ?: 1;

        foreach ($items as &$item) {
            $item['r1'] = round($item['c1_kuantitas'] / $maxC1, 4);
            $item['r2'] = round($item['c2_frekuensi'] / $maxC2, 4);
            $item['r3'] = round($item['c3_pelanggan_unik'] / $maxC3, 4);
            $item['r4'] = round($item['c4_rata_beli'] / $maxC4, 4);
            $item['r5'] = round($item['c5_momentum_3bln'] / $maxC5, 4);
            $item['r6'] = round($item['c6_prediksi_30hari'] / $maxC6, 4);

            $v = ($item['r1'] * $weights[0])
               + ($item['r2'] * $weights[1])
               + ($item['r3'] * $weights[2])
               + ($item['r4'] * $weights[3])
               + ($item['r5'] * $weights[4])
               + ($item['r6'] * $weights[5]);
            $item['skor_preferensi_v'] = round($v, 4);
        }
        unset($item);

        usort($items, fn ($a, $b) => $b['skor_preferensi_v'] <=> $a['skor_preferensi_v']);

        foreach ($items as $idx => &$item) {
            $rank = $idx + 1;
            $item['peringkat'] = $rank;

            PeringkatSaw::where('tipe', 'produk_varian')
                ->where('alternatif', $item['alternatif'])
                ->update([
                    'c1_kuantitas' => $item['c1_kuantitas'],
                    'c2_frekuensi' => $item['c2_frekuensi'],
                    'c3_pelanggan_unik' => $item['c3_pelanggan_unik'],
                    'c4_rata_beli' => $item['c4_rata_beli'],
                    'c5_momentum_3bln' => $item['c5_momentum_3bln'],
                    'c6_prediksi_30hari' => $item['c6_prediksi_30hari'],
                    'r1' => $item['r1'],
                    'r2' => $item['r2'],
                    'r3' => $item['r3'],
                    'r4' => $item['r4'],
                    'r5' => $item['r5'],
                    'r6' => $item['r6'],
                    'skor_preferensi_v' => $item['skor_preferensi_v'],
                    'peringkat' => $rank,
                ]);

            MenuItem::where('produk', $item['produk'])
                ->where('variant', $item['variant'])
                ->update([
                    'skor_saw' => $item['skor_preferensi_v'],
                    'peringkat_saw' => $rank,
                ]);
        }
        unset($item);

        return $items;
    }
}

