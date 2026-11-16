import os
import openpyxl
import subprocess

excel_path = r"D:\kuliah\semester 7\model\dataset_penjualan_2025_2026_lengkap (1).xlsx"
sql_out_path = r"c:\Users\ASUS\OneDrive\Desktop\cp-pentol-99\database\dataset_pentol_bakar_99.sql"

wb = openpyxl.load_workbook(excel_path, read_only=True, data_only=True)

def esc(val):
    if val is None:
        return "NULL"
    s = str(val).replace("\\", "\\\\").replace("'", "\\'")
    return f"'{s}'"

with open(sql_out_path, "w", encoding="utf-8") as f:
    f.write("-- =====================================================================\n")
    f.write("-- MYSQL DATASET & DATABASE DUMP: UMKM PENTOL BAKAR 99 MANTAP (2025-2026)\n")
    f.write("-- Sesuai Laporan Capstone Project & Modeling SAW + Machine Learning\n")
    f.write("-- =====================================================================\n\n")
    f.write("USE `db_pentol_bakar_99`;\n")
    f.write("SET FOREIGN_KEY_CHECKS = 0;\n")
    f.write("TRUNCATE TABLE `admin`;\n")
    f.write("TRUNCATE TABLE `menu_item`;\n")
    f.write("TRUNCATE TABLE `kategori_produk`;\n")
    f.write("TRUNCATE TABLE `varian_menu`;\n")
    f.write("TRUNCATE TABLE `payment`;\n")
    f.write("TRUNCATE TABLE `order_history`;\n")
    f.write("TRUNCATE TABLE `order`;\n")
    f.write("TRUNCATE TABLE `order_item`;\n")
    f.write("TRUNCATE TABLE `peringkat_saw`;\n")
    f.write("TRUNCATE TABLE `prediksi_penjualan`;\n")
    f.write("TRUNCATE TABLE `kalender_operasional_cuaca`;\n")
    f.write("TRUNCATE TABLE `rekap_bulanan`;\n")
    f.write("TRUNCATE TABLE `transaksi_penjualan`;\n\n")

    # 1. Admin
    f.write("INSERT INTO `admin` (`id_Admin`, `Username`, `Password`, `nama_lengkap`, `jabatan`, `created_at`, `updated_at`) VALUES\n")
    f.write("(1, 'admin', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Adi Pratama', 'Pemilik warung', NOW(), NOW());\n\n")

    # 2. Menu_item (4 Produk Utama sesuai Figma + 12 Alternatif Produk-Varian sesuai Laporan & Dataset)
    menu_rows = [
        # 4 Produk Utama di Katalog & Kelola Produk Figma (is_featured = 1)
        (1, 'PRD-001', 'Pentol Original', 'Pentol', 'Original', 'Pentol bakar', 'Pentol bakar berbalut kecap manis, gurih dengan aroma bara.', 5, 12000, 1000, 48, 'images/pentol-original.png', 'images/pentol-original-card.png', 'Terlaris', 0.4464, 8, 1, 1),
        (2, 'PRD-002', 'Pentol Pedas', 'Pentol', 'Pedas', 'Pentol bakar', 'Sambal khas, pedas nagih', 5, 14000, 1000, 32, 'images/pentol-pedas.png', 'images/pentol-pedas-card.png', 'Favorit pedas', 1.0000, 1, 1, 1),
        (3, 'PRD-003', 'Pentol Manis', 'Pentol', 'Manis(kecap)', 'Pentol bakar', 'Saus keju lembut & creamy / kecap manis', 5, 16000, 1000, 8, 'images/pentol-keju.png', 'images/pentol-keju.png', 'SAW #2', 0.7221, 2, 1, 1),
        (4, 'PRD-004', 'Tahu Pedas', 'Campur(pentol+tahu)', 'Pedas', 'Paket berbagi', 'Pedas & Manis · 20 butir · Dua saus', 20, 45000, 1000, 0, 'images/pentol-pedas-manis.png', 'images/pentol-pedas-manis.png', 'SAW #3', 0.7122, 3, 0, 1),
        # 8 Kombinasi Produk-Varian lainnya dari 12 alternatif SAW
        (5, 'PRD-005', 'Pentol Kacang', 'Pentol', 'Kacang', 'Pentol bakar', 'Pentol bakar bumbu kacang gurih kental.', 5, 13000, 1000, 25, 'images/pentol-original.png', 'images/pentol-original-card.png', None, 0.5300, 5, 1, 0),
        (6, 'PRD-006', 'Campur Pedas', 'Campur(pentol+tahu)', 'Pedas', 'Paket berbagi', 'Campur pentol + tahu bakar sambal pedas bara.', 10, 15000, 1000, 30, 'images/pentol-pedas.png', 'images/pentol-pedas-card.png', 'Top 3 SAW', 0.7122, 3, 1, 0),
        (7, 'PRD-007', 'Campur Manis (Kecap)', 'Campur(pentol+tahu)', 'Manis(kecap)', 'Paket berbagi', 'Campur pentol + tahu bakar kecap manis.', 10, 14000, 1000, 24, 'images/pentol-keju.png', 'images/pentol-keju.png', None, 0.5408, 4, 1, 0),
        (8, 'PRD-008', 'Campur Kacang', 'Campur(pentol+tahu)', 'Kacang', 'Paket berbagi', 'Campur pentol + tahu bakar saus kacang.', 10, 14000, 1000, 20, 'images/pentol-original.png', 'images/pentol-original-card.png', None, 0.4583, 7, 1, 0),
        (9, 'PRD-009', 'Campur Original', 'Campur(pentol+tahu)', 'Original', 'Paket berbagi', 'Campur pentol + tahu bakar bumbu original.', 10, 13000, 1000, 18, 'images/pentol-original.png', 'images/pentol-original-card.png', None, 0.3719, 11, 1, 0),
        (10, 'PRD-010', 'Tahu Bakar Pedas', 'Tahu', 'Pedas', 'Tahu bakar', 'Tahu bakar bumbu sambal pedas.', 5, 10000, 1000, 22, 'images/pentol-pedas-manis.png', 'images/pentol-pedas-manis.png', None, 0.5123, 6, 1, 0),
        (11, 'PRD-011', 'Tahu Bakar Kacang', 'Tahu', 'Kacang', 'Tahu bakar', 'Tahu bakar bumbu kacang khas Kediri.', 5, 10000, 1000, 15, 'images/pentol-keju.png', 'images/pentol-keju.png', None, 0.4072, 9, 1, 0),
        (12, 'PRD-012', 'Tahu Bakar Manis', 'Tahu', 'Manis(kecap)', 'Tahu bakar', 'Tahu bakar bumbu kecap manis gurih.', 5, 10000, 1000, 15, 'images/pentol-original.png', 'images/pentol-original-card.png', None, 0.4049, 10, 1, 0),
    ]
    f.write("INSERT INTO `menu_item` (`id_Menu_item`, `kode_produk`, `Nama_menu`, `produk`, `variant`, `kategori`, `deskripsi`, `isi_tusuk`, `Harga`, `harga_per_tusuk`, `Stok`, `foto`, `foto_card`, `badge`, `skor_saw`, `peringkat_saw`, `is_available`, `is_featured`, `created_at`, `updated_at`) VALUES\n")
    f.write(",\n".join([
        f"({r[0]}, {esc(r[1])}, {esc(r[2])}, {esc(r[3])}, {esc(r[4])}, {esc(r[5])}, {esc(r[6])}, {r[7]}, {r[8]}, {r[9]}, {r[10]}, {esc(r[11])}, {esc(r[12])}, {esc(r[13])}, {r[14]}, {r[15]}, {r[16]}, {r[17]}, NOW(), NOW())"
        for r in menu_rows
    ]) + ";\n\n")

    # 3. Kategori_produk (3 Produk Utama)
    f.write("INSERT INTO `kategori_produk` (`id_Kategori_produk`, `produk`, `Menu_item_id_Menu_item`, `total_transaksi`, `total_unit`, `rata_unit`, `pangsa_pasar`, `skor_saw`, `peringkat_saw`, `created_at`, `updated_at`) VALUES\n")
    f.write("(1, 'Pentol', 2, 17815, 269415, 15.12, 48.87, 1.0000, 1, NOW(), NOW()),\n")
    f.write("(2, 'Campur(pentol+tahu)', 6, 12125, 173075, 14.27, 31.39, 0.7362, 2, NOW(), NOW()),\n")
    f.write("(3, 'Tahu', 10, 8444, 108820, 12.89, 19.74, 0.5523, 3, NOW(), NOW());\n\n")

    # 4. Varian_menu (4 Varian Bumbu)
    f.write("INSERT INTO `varian_menu` (`id_Varian_menu`, `Menu_item_id_Menu_item`, `variant`, `total_transaksi`, `total_unit`, `pangsa_pasar`, `keterangan`, `created_at`, `updated_at`) VALUES\n")
    f.write("(1, 2, 'Pedas', 15256, 231490, 41.99, 'Sambal bara pedas nagih (Dominan 42%)', NOW(), NOW()),\n")
    f.write("(2, 3, 'Manis(kecap)', 10281, 146490, 26.57, 'Bumbu kecap manis gurih berasap (26.6%)', NOW(), NOW()),\n")
    f.write("(3, 5, 'Kacang', 7836, 105205, 19.08, 'Saus kacang gurih kental (19.1%)', NOW(), NOW()),\n")
    f.write("(4, 1, 'Original', 5011, 68125, 12.36, 'Bumbu kaldu bakar original (12.4%)', NOW(), NOW());\n\n")

    # 5. Peringkat SAW (12 Alternatif Produk-Varian + 3 Produk Utama persis dari Notebook)
    saw_rows = [
        ('produk_varian', 'Pentol - Pedas', 'Pentol', 'Pedas', 118250, 7379, 120, 16.03, 19450, 6483.3, 1.0000, 1.0000, 1.0000, 1.0000, 1.0000, 1.0000, 1.0000, 1, 100.0, 100.0),
        ('produk_varian', 'Pentol - Manis(kecap)', 'Pentol', 'Manis(kecap)', 74655, 5059, 120, 14.76, 12215, 4071.7, 0.6313, 0.6856, 1.0000, 0.9209, 0.6280, 0.6280, 0.7221, 2, 0.0, 100.0),
        ('produk_varian', 'Campur(pentol+tahu) - Pedas', 'Campur(pentol+tahu)', 'Pedas', 72080, 4852, 120, 14.86, 11960, 3986.7, 0.6096, 0.6575, 1.0000, 0.9270, 0.6149, 0.6149, 0.7122, 3, 0.0, 100.0),
        ('produk_varian', 'Campur(pentol+tahu) - Manis(kecap)', 'Campur(pentol+tahu)', 'Manis(kecap)', 45685, 3197, 120, 14.29, 7565, 2521.7, 0.3863, 0.4333, 1.0000, 0.8917, 0.3889, 0.3889, 0.5408, 4, 0.0, 0.0),
        ('produk_varian', 'Pentol - Kacang', 'Pentol', 'Kacang', 44895, 3175, 119, 14.14, 7385, 2461.7, 0.3797, 0.4303, 0.9917, 0.8824, 0.3797, 0.3797, 0.5300, 5, 0.0, 0.0),
        ('produk_varian', 'Tahu - Pedas', 'Tahu', 'Pedas', 41160, 3025, 120, 13.61, 6815, 2271.7, 0.3481, 0.4099, 1.0000, 0.8491, 0.3504, 0.3504, 0.5123, 6, 0.0, 0.0),
        ('produk_varian', 'Campur(pentol+tahu) - Kacang', 'Campur(pentol+tahu)', 'Kacang', 33755, 2487, 120, 13.57, 5610, 1870.0, 0.2855, 0.3370, 1.0000, 0.8469, 0.2884, 0.2884, 0.4583, 7, 0.0, 0.0),
        ('produk_varian', 'Pentol - Original', 'Pentol', 'Original', 31615, 2202, 119, 14.36, 5130, 1710.0, 0.2674, 0.2984, 0.9917, 0.8959, 0.2638, 0.2638, 0.4464, 8, 0.0, 0.0),
        ('produk_varian', 'Tahu - Kacang', 'Tahu', 'Kacang', 26555, 2174, 120, 12.21, 4345, 1448.3, 0.2246, 0.2946, 1.0000, 0.7622, 0.2234, 0.2234, 0.4072, 9, 0.0, 0.0),
        ('produk_varian', 'Tahu - Manis(kecap)', 'Tahu', 'Manis(kecap)', 26150, 2025, 120, 12.91, 4240, 1413.3, 0.2211, 0.2744, 1.0000, 0.8058, 0.2180, 0.2180, 0.4049, 10, 0.0, 0.0),
        ('produk_varian', 'Campur(pentol+tahu) - Original', 'Campur(pentol+tahu)', 'Original', 21555, 1589, 117, 13.57, 3595, 1198.3, 0.1823, 0.2153, 0.9750, 0.8465, 0.1848, 0.1848, 0.3719, 11, 0.0, 0.0),
        ('produk_varian', 'Tahu - Original', 'Tahu', 'Original', 14955, 1220, 117, 12.26, 2465, 821.7, 0.1265, 0.1653, 0.9750, 0.7649, 0.1267, 0.1267, 0.3234, 12, 0.0, 0.0),
        ('produk_utama', 'Pentol', 'Pentol', None, 269415, 17815, 120, 15.12, 44180, 14726.7, 1.0000, 1.0000, 1.0000, 1.0000, 1.0000, 1.0000, 1.0000, 1, 100.0, 100.0),
        ('produk_utama', 'Campur(pentol+tahu)', 'Campur(pentol+tahu)', None, 173075, 12125, 120, 14.27, 28730, 9576.7, 0.6424, 0.6806, 1.0000, 0.9439, 0.6503, 0.6503, 0.7362, 2, 0.0, 100.0),
        ('produk_utama', 'Tahu', 'Tahu', None, 108820, 8444, 120, 12.89, 17865, 5955.0, 0.4039, 0.4740, 1.0000, 0.8522, 0.4044, 0.4044, 0.5523, 3, 0.0, 100.0),
    ]
    f.write("INSERT INTO `peringkat_saw` (`tipe`, `alternatif`, `produk`, `variant`, `c1_kuantitas`, `c2_frekuensi`, `c3_pelanggan_unik`, `c4_rata_beli`, `c5_momentum_3bln`, `c6_prediksi_30hari`, `r1`, `r2`, `r3`, `r4`, `r5`, `r6`, `skor_preferensi_v`, `peringkat`, `prob_juara_1`, `prob_top_3`) VALUES\n")
    f.write(",\n".join([
        f"({esc(r[0])}, {esc(r[1])}, {esc(r[2])}, {esc(r[3])}, {r[4]}, {r[5]}, {r[6]}, {r[7]}, {r[8]}, {r[9]}, {r[10]}, {r[11]}, {r[12]}, {r[13]}, {r[14]}, {r[15]}, {r[16]}, {r[17]}, {r[18]}, {r[19]})"
        for r in saw_rows
    ]) + ";\n\n")

    # 6. Prediksi Penjualan (Histori 7 Hari, Prediksi Harian 8-14 Okt sesuai Figma, Prediksi Harian 1-7 Nov & Mingguan 4 Minggu sesuai Notebook)
    pred_rows = [
        # Histori 7 hari (1-7 Okt 2026 di Dashboard & Analitik)
        ('histori_7hari', '1 Okt', '2026-10-01', 'Kamis', 38, 42, 19, 12, 7, 16, 10, 7, 5, 480000),
        ('histori_7hari', '2 Okt', '2026-10-02', 'Jumat', 42, 46, 21, 13, 8, 18, 11, 8, 5, 528000),
        ('histori_7hari', '3 Okt', '2026-10-03', 'Sabtu', 49, 54, 24, 15, 10, 21, 13, 9, 6, 612000),
        ('histori_7hari', '4 Okt', '2026-10-04', 'Minggu', 60, 66, 29, 19, 12, 25, 16, 11, 8, 756000),
        ('histori_7hari', '5 Okt', '2026-10-05', 'Senin', 40, 44, 20, 13, 7, 17, 11, 8, 4, 504000),
        ('histori_7hari', '6 Okt', '2026-10-06', 'Selasa', 42, 46, 21, 13, 8, 18, 11, 8, 5, 528000),
        ('histori_7hari', '7 Okt', '2026-10-07', 'Rabu', 52, 57, 25, 16, 11, 22, 14, 10, 6, 684000),
        # Rencana stok 7 hari (8-14 Okt 2026 di Analitik Figma = total 428 tusuk)
        ('harian_7hari', 'Kam, 8 Okt', '2026-10-08', 'Kamis', 52, 57, 25, 16, 11, 22, 14, 10, 6, 0),
        ('harian_7hari', 'Jum, 9 Okt', '2026-10-09', 'Jumat', 54, 59, 26, 17, 11, 23, 14, 10, 7, 0),
        ('harian_7hari', 'Sab, 10 Okt', '2026-10-10', 'Sabtu', 62, 68, 30, 19, 13, 26, 16, 12, 8, 0),
        ('harian_7hari', 'Min, 11 Okt', '2026-10-11', 'Minggu', 78, 86, 38, 24, 16, 33, 21, 15, 9, 0),
        ('harian_7hari', 'Sen, 12 Okt', '2026-10-12', 'Senin', 60, 66, 29, 19, 12, 25, 16, 11, 8, 0),
        ('harian_7hari', 'Sel, 13 Okt', '2026-10-13', 'Selasa', 58, 64, 28, 18, 12, 24, 15, 11, 8, 0),
        ('harian_7hari', 'Rab, 14 Okt', '2026-10-14', 'Rabu', 64, 70, 31, 20, 13, 27, 17, 12, 8, 0),
        # Prediksi Harian 1-7 Nov 2026 (Output Notebook Cell 23)
        ('harian_nov', 'Sab, 1 Nov', '2026-11-01', 'Sabtu', 1286, 1414, 691, 444, 279, 594, 376, 270, 174, 0),
        ('harian_nov', 'Min, 2 Nov', '2026-11-02', 'Minggu', 827, 910, 445, 286, 179, 382, 242, 174, 112, 0),
        ('harian_nov', 'Sen, 3 Nov', '2026-11-03', 'Senin', 832, 915, 447, 287, 180, 384, 243, 175, 113, 0),
        ('harian_nov', 'Sel, 4 Nov', '2026-11-04', 'Selasa', 864, 951, 465, 299, 187, 399, 253, 182, 117, 0),
        ('harian_nov', 'Rab, 5 Nov', '2026-11-05', 'Rabu', 898, 987, 483, 310, 194, 415, 263, 189, 121, 0),
        ('harian_nov', 'Kam, 6 Nov', '2026-11-06', 'Kamis', 1254, 1380, 675, 433, 272, 580, 367, 264, 170, 0),
        ('harian_nov', 'Jum, 7 Nov', '2026-11-07', 'Jumat', 1366, 1502, 734, 472, 296, 631, 400, 287, 185, 0),
        # Prediksi Mingguan 4 Minggu ke Depan Nov 2026 (Output Notebook Cell 23)
        ('mingguan_4minggu', 'Minggu 1 (Nov 2026)', '2026-11-08', 'Minggu', 6424, 7066, 3456, 2219, 1392, 2968, 1880, 1350, 869, 0),
        ('mingguan_4minggu', 'Minggu 2 (Nov 2026)', '2026-11-15', 'Minggu', 6655, 7321, 3580, 2299, 1442, 3075, 1947, 1398, 900, 0),
        ('mingguan_4minggu', 'Minggu 3 (Nov 2026)', '2026-11-22', 'Minggu', 6602, 7262, 3551, 2280, 1431, 3050, 1932, 1387, 893, 0),
        ('mingguan_4minggu', 'Minggu 4 (Nov 2026)', '2026-11-29', 'Minggu', 6676, 7343, 3591, 2306, 1447, 3084, 1953, 1403, 903, 0),
    ]
    f.write("INSERT INTO `prediksi_penjualan` (`horison`, `label_periode`, `tanggal`, `hari`, `prediksi_tusuk`, `stok_buffer_10`, `stok_pentol`, `stok_campur`, `stok_tahu`, `bumbu_pedas`, `bumbu_manis`, `bumbu_kacang`, `bumbu_original`, `penjualan_rp`) VALUES\n")
    f.write(",\n".join([
        f"({esc(r[0])}, {esc(r[1])}, {esc(r[2])}, {esc(r[3])}, {r[4]}, {r[5]}, {r[6]}, {r[7]}, {r[8]}, {r[9]}, {r[10]}, {r[11]}, {r[12]}, {r[13]})"
        for r in pred_rows
    ]) + ";\n\n")

    # 7. Payment, Order, Order_item, Order_history (8 Pesanan Utama sesuai Figma)
    orders_seed = [
        (1, 'PB-071026-024', 'CUST0001', 'Nadia Putri', '0812-0000-2407', 'Online QRIS', 'Ambil di warung', '7 Okt 2026, 15:00 WIB', '14:32 WIB', 'Original: saus dipisah. Pedas: sedang. Ambil jam 15.00.', 3, 38, '3 porsi', 38000, 'Menunggu verifikasi', 'Sudah diunggah', 'bukti-PB-071026-024.jpg'),
        (2, 'PB-071026-023', 'CUST0002', 'Dimas Saputra', '0812-0000-2408', 'Online QRIS', 'Ambil di warung', '7 Okt 2026, 14:45 WIB', '14:18 WIB', 'Pedas ekstra, bumbu pisah.', 4, 52, '4 tusuk', 52000, 'Proses', 'Terverifikasi', 'bukti-PB-071026-023.jpg'),
        (3, 'PB-071026-022', 'CUST0003', 'Rani Wulandari', '0812-0000-2409', 'Online QRIS', 'Ambil di warung', '7 Okt 2026, 14:30 WIB', '14:02 WIB', 'Kecap manis sedang.', 2, 28, '2 tusuk', 28000, 'Selesai', 'Terverifikasi', 'bukti-PB-071026-022.jpg'),
        (4, 'PB-071026-021', 'CUST0004', 'Fajar Rahman', '0812-0000-2410', 'Online QRIS', 'Ambil di warung', '7 Okt 2026, 14:15 WIB', '13:54 WIB', 'Bumbu kacang & pedas.', 3, 42, '3 tusuk', 42000, 'Tolak', 'Ditolak', 'bukti-PB-071026-021.jpg'),
        (5, 'PB-071026-020', 'CUST0005', 'Salsa Maharani', '0812-0000-2411', 'Online QRIS', 'Ambil di warung', '7 Okt 2026, 14:10 WIB', '13:41 WIB', 'Original semua.', 2, 28, '2 tusuk', 28000, 'Menunggu verifikasi', 'Sudah diunggah', 'bukti-PB-071026-020.jpg'),
        (6, 'PB-071026-019', 'CUST0006', 'Bayu Prakoso', '0812-0000-2412', 'Online QRIS', 'Ambil di warung', '7 Okt 2026, 14:00 WIB', '13:25 WIB', 'Campur pedas manis.', 3, 44, '3 porsi', 44000, 'Menunggu verifikasi', 'Sudah diunggah', 'bukti-PB-071026-019.jpg'),
        (7, 'PB-071026-018', 'CUST0007', 'Ayu Lestari', '0812-0000-2413', 'POS Lapak', 'Ambil di warung', '7 Okt 2026, 13:30 WIB', '13:10 WIB', 'Pesan langsung di warung.', 2, 24, '2 tusuk', 24000, 'Selesai', 'Terverifikasi', 'bukti-PB-071026-018.jpg'),
        (8, 'PB-071026-017', 'CUST0008', 'Reza Firmansyah', '0812-0000-2414', 'POS Lapak', 'Ambil di warung', '7 Okt 2026, 13:15 WIB', '12:55 WIB', 'Bungkus pisah bumbu.', 4, 56, '4 tusuk', 56000, 'Selesai', 'Terverifikasi', 'bukti-PB-071026-017.jpg'),
    ]

    f.write("INSERT INTO `payment` (`id_Payment`, `metode`, `nominal`, `penerima`, `pengirim`, `bukti_bayar`, `ukuran_file`, `Status`, `waktu_unggah`, `created_at`, `updated_at`) VALUES\n")
    f.write(",\n".join([
        f"({o[0]}, 'QRIS', {o[13]}, 'Pentol Bakar 99', {esc(o[3])}, {esc(o[16])}, '248 KB', {esc(o[15])}, '7 Oktober 2026 · 14:35 WIB', NOW(), NOW())"
        for o in orders_seed
    ]) + ";\n\n")

    f.write("INSERT INTO `order_history` (`id_Order_history`, `order_id`, `Status`, `catatan`, `Tgl_diubah`, `Admin_id_Admin`, `created_at`, `updated_at`) VALUES\n")
    f.write(",\n".join([
        f"({o[0]}, {o[0]}, {esc(o[14])}, 'Status awal pesanan', '2026-10-07 14:35:00', 1, NOW(), NOW())"
        for o in orders_seed
    ]) + ";\n\n")

    f.write("INSERT INTO `order` (`id_order`, `tiket`, `customer_id`, `nama_customer`, `No_hp`, `kanal`, `metode_ambil`, `waktu_ambil`, `jam_pesan`, `catatan`, `total_porsi`, `total_tusuk`, `ringkasan_jumlah`, `total_harga`, `Status`, `create_at`, `Payment_id_Payment`, `Order_history_id_Order_history`, `created_at`, `updated_at`) VALUES\n")
    f.write(",\n".join([
        f"({o[0]}, {esc(o[1])}, {esc(o[2])}, {esc(o[3])}, {esc(o[4])}, {esc(o[5])}, {esc(o[6])}, {esc(o[7])}, {esc(o[8])}, {esc(o[9])}, {o[10]}, {o[11]}, {esc(o[12])}, {o[13]}, {esc(o[14])}, '2026-10-07 14:32:00', {o[0]}, {o[0]}, NOW(), NOW())"
        for o in orders_seed
    ]) + ";\n\n")

    f.write("INSERT INTO `order_item` (`Menu_item_id_Menu_item`, `order_id_order`, `nama_menu`, `produk`, `variant`, `jumlah`, `jumlah_tusuk`, `harga_satuan`, `Total_harga`, `created_at`, `updated_at`) VALUES\n")
    f.write("(1, 1, 'Pentol Original', 'Pentol', 'Original', 2, 10, 12000, 24000, NOW(), NOW()),\n")
    f.write("(2, 1, 'Pentol Pedas', 'Pentol', 'Pedas', 1, 5, 14000, 14000, NOW(), NOW()),\n")
    f.write("(1, 2, 'Pentol Original', 'Pentol', 'Original', 2, 10, 12000, 24000, NOW(), NOW()),\n")
    f.write("(2, 2, 'Pentol Pedas', 'Pentol', 'Pedas', 2, 10, 14000, 28000, NOW(), NOW()),\n")
    f.write("(2, 3, 'Pentol Pedas', 'Pentol', 'Pedas', 2, 10, 14000, 28000, NOW(), NOW()),\n")
    f.write("(2, 4, 'Pentol Pedas', 'Pentol', 'Pedas', 3, 15, 14000, 42000, NOW(), NOW()),\n")
    f.write("(2, 5, 'Pentol Pedas', 'Pentol', 'Pedas', 2, 10, 14000, 28000, NOW(), NOW()),\n")
    f.write("(3, 6, 'Pentol Manis', 'Pentol', 'Manis(kecap)', 1, 5, 16000, 16000, NOW(), NOW()),\n")
    f.write("(2, 6, 'Pentol Pedas', 'Pentol', 'Pedas', 2, 10, 14000, 28000, NOW(), NOW()),\n")
    f.write("(1, 7, 'Pentol Original', 'Pentol', 'Original', 2, 10, 12000, 24000, NOW(), NOW()),\n")
    f.write("(2, 8, 'Pentol Pedas', 'Pentol', 'Pedas', 4, 20, 14000, 56000, NOW(), NOW());\n\n")

    # 8. Kalender_Operasional_Cuaca (669 rows)
    ws_kal = wb['Kalender_Operasional_Cuaca']
    kal_batch = []
    for idx, row in enumerate(ws_kal.iter_rows(min_row=2, values_only=True), 1):
        if not row or not row[0]:
            continue
        tgl = str(row[0])[:10]
        kal_batch.append(f"({esc(tgl)}, {esc(row[1])}, {esc(row[2])}, {esc(row[3])}, {esc(row[4])}, {esc(row[5])}, {int(row[6] or 0)}, {int(row[7] or 0)})")
    f.write("INSERT INTO `kalender_operasional_cuaca` (`tanggal`, `hari`, `bulan`, `status_operasional`, `cuaca`, `keterangan`, `jumlah_transaksi`, `total_unit`) VALUES\n")
    f.write(",\n".join(kal_batch) + ";\n\n")

    # 9. Rekap_Bulanan (22 rows)
    ws_rek = wb['Rekap_Bulanan']
    rek_batch = []
    for row in ws_rek.iter_rows(min_row=2, values_only=True):
        if not row or not row[0]:
            continue
        rek_batch.append(f"({esc(row[0])}, {int(row[10])}, {int(row[1])}, {int(row[2])}, {int(row[3])}, {int(row[4])}, {int(row[5])}, {int(row[6])}, {int(row[7])}, {int(row[8])}, {int(row[9])})")
    f.write("INSERT INTO `rekap_bulanan` (`bulan`, `tahun`, `total_hari`, `hari_buka`, `hari_libur`, `hari_cerah`, `hari_berawan`, `hari_hujan_ringan`, `hari_hujan_deras`, `total_transaksi`, `total_unit_terjual`) VALUES\n")
    f.write(",\n".join(rek_batch) + ";\n\n")

    # 10. Transaksi_Penjualan (38,384 rows in chunks of 2,000)
    ws_penj = wb['Penjualan']
    chunk = []
    total_trx = 0
    for idx, row in enumerate(ws_penj.iter_rows(min_row=2, values_only=True), 1):
        if not row or not row[0]:
            continue
        cust_id = str(row[0])
        tgl_jual = str(row[1])[:10]
        produk = str(row[2])
        variant = str(row[3])
        jumlah = int(row[4])
        cuaca = str(row[5])
        chunk.append(f"({esc(cust_id)}, {esc(cust_id)}, {esc(tgl_jual)}, {esc(produk)}, {esc(variant)}, {jumlah}, {esc(cuaca)})")
        total_trx += 1
        if len(chunk) >= 2000:
            f.write("INSERT INTO `transaksi_penjualan` (`id_transaksi`, `customer_id`, `tgl_jual`, `produk`, `variant`, `jumlah`, `cuaca`) VALUES\n")
            f.write(",\n".join(chunk) + ";\n")
            chunk = []
    if chunk:
        f.write("INSERT INTO `transaksi_penjualan` (`id_transaksi`, `customer_id`, `tgl_jual`, `produk`, `variant`, `jumlah`, `cuaca`) VALUES\n")
        f.write(",\n".join(chunk) + ";\n")

    f.write("\nSET FOREIGN_KEY_CHECKS = 1;\n")

print(f"Generated SQL file with {total_trx} transactions at: {sql_out_path}")

