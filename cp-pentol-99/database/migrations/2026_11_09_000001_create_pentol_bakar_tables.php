<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Admin (Tabel 3.2 Laporan)
        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id_Admin');
            $table->string('Username', 60)->unique();
            $table->string('Password', 255);
            $table->string('nama_lengkap', 100)->default('Adi Pratama');
            $table->string('jabatan', 60)->default('Pemilik warung');
            $table->timestamps();
        });

        // 2. Tabel Menu_item (Tabel 3.2 Laporan)
        Schema::create('menu_item', function (Blueprint $table) {
            $table->increments('id_Menu_item');
            $table->string('kode_produk', 20)->unique();
            $table->string('Nama_menu', 100);
            $table->string('produk', 50); // Pentol, Campur(pentol+tahu), Tahu
            $table->string('variant', 50); // Pedas, Manis(kecap), Kacang, Original
            $table->string('kategori', 60)->default('Pentol bakar');
            $table->text('deskripsi')->nullable();
            $table->integer('isi_tusuk')->default(5);
            $table->integer('Harga')->default(12000);
            $table->integer('harga_per_tusuk')->default(1000);
            $table->integer('Stok')->default(48); // dalam tusuk
            $table->string('foto', 255)->default('images/pentol-original.png');
            $table->string('foto_card', 255)->default('images/pentol-original-card.png');
            $table->string('badge', 60)->nullable();
            $table->decimal('skor_saw', 8, 4)->default(0);
            $table->integer('peringkat_saw')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false); // 4 produk utama di katalog/kelola
            $table->timestamps();
        });

        // 3. Tabel Kategori_produk (Tabel 3.2 Laporan)
        Schema::create('kategori_produk', function (Blueprint $table) {
            $table->increments('id_Kategori_produk');
            $table->string('produk', 60); // Pentol, Campur(pentol+tahu), Tahu
            $table->unsignedInteger('Menu_item_id_Menu_item')->nullable();
            $table->integer('total_transaksi')->default(0);
            $table->integer('total_unit')->default(0);
            $table->decimal('rata_unit', 8, 2)->default(0);
            $table->decimal('pangsa_pasar', 6, 2)->default(0);
            $table->decimal('skor_saw', 8, 4)->default(0);
            $table->integer('peringkat_saw')->default(1);
            $table->timestamps();
        });

        // 4. Tabel Varian_menu (Tabel 3.2 Laporan)
        Schema::create('varian_menu', function (Blueprint $table) {
            $table->increments('id_Varian_menu');
            $table->unsignedInteger('Menu_item_id_Menu_item')->nullable();
            $table->string('variant', 60); // Pedas, Manis(kecap), Kacang, Original
            $table->integer('total_transaksi')->default(0);
            $table->integer('total_unit')->default(0);
            $table->decimal('pangsa_pasar', 6, 2)->default(0);
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });

        // 5. Tabel Payment (Tabel 3.2 Laporan)
        Schema::create('payment', function (Blueprint $table) {
            $table->increments('id_Payment');
            $table->string('metode', 40)->default('QRIS');
            $table->integer('nominal')->default(0);
            $table->string('penerima', 100)->default('Pentol Bakar 99');
            $table->string('pengirim', 100)->nullable();
            $table->string('bukti_bayar', 255)->nullable();
            $table->string('ukuran_file', 40)->default('248 KB');
            $table->string('Status', 40)->default('Sudah diunggah'); // Sudah diunggah, Terverifikasi, Ditolak
            $table->string('waktu_unggah', 60)->nullable();
            $table->timestamps();
        });

        // 6. Tabel Order_history (Tabel 3.2 Laporan)
        Schema::create('order_history', function (Blueprint $table) {
            $table->increments('id_Order_history');
            $table->unsignedInteger('order_id')->nullable();
            $table->string('Status', 50);
            $table->string('catatan', 255)->nullable();
            $table->dateTime('Tgl_diubah')->nullable();
            $table->unsignedInteger('Admin_id_Admin')->nullable();
            $table->timestamps();
        });

        // 7. Tabel order (Tabel 3.2 Laporan)
        Schema::create('order', function (Blueprint $table) {
            $table->increments('id_order');
            $table->string('tiket', 40)->unique(); // PB-071026-024
            $table->string('customer_id', 30)->default('CUST0001');
            $table->string('nama_customer', 100);
            $table->string('No_hp', 30)->default('0812-0000-2407');
            $table->string('kanal', 30)->default('Online QRIS'); // Online QRIS / POS Lapak
            $table->string('metode_ambil', 50)->default('Ambil di warung');
            $table->string('waktu_ambil', 80)->default('7 Okt 2026, 15:00 WIB');
            $table->string('jam_pesan', 20)->default('14:32 WIB');
            $table->text('catatan')->nullable();
            $table->integer('total_porsi')->default(1);
            $table->integer('total_tusuk')->default(5);
            $table->string('ringkasan_jumlah', 40)->default('3 porsi');
            $table->integer('total_harga')->default(0);
            $table->string('Status', 40)->default('Menunggu verifikasi'); // Menunggu verifikasi, Sedang dibakar, Proses, Selesai, Tolak
            $table->dateTime('create_at')->nullable();
            $table->unsignedInteger('Payment_id_Payment')->nullable();
            $table->unsignedInteger('Order_history_id_Order_history')->nullable();
            $table->timestamps();
        });

        // 8. Tabel Order_item (Tabel 3.2 Laporan)
        Schema::create('order_item', function (Blueprint $table) {
            $table->increments('id_Order_item');
            $table->unsignedInteger('Menu_item_id_Menu_item')->nullable();
            $table->unsignedInteger('order_id_order');
            $table->string('nama_menu', 100);
            $table->string('produk', 50)->default('Pentol');
            $table->string('variant', 50)->default('Original');
            $table->integer('jumlah')->default(1); // porsi
            $table->integer('jumlah_tusuk')->default(5);
            $table->integer('harga_satuan')->default(12000);
            $table->integer('Total_harga')->default(12000);
            $table->timestamps();
        });

        // 9. Tabel transaksi_penjualan (Tabel 3.1 Laporan: 38.384 baris dataset 2025-2026)
        Schema::create('transaksi_penjualan', function (Blueprint $table) {
            $table->increments('id');
            $table->string('id_transaksi', 25)->index(); // CUST0001 / TRX...
            $table->string('customer_id', 20)->index();
            $table->date('tgl_jual')->index();
            $table->string('produk', 40)->index(); // Pentol, Campur(pentol+tahu), Tahu
            $table->string('variant', 40)->index(); // Pedas, Manis(kecap), Kacang, Original
            $table->integer('jumlah'); // 5, 10, ..., 50 tusuk
            $table->string('cuaca', 30)->default('Cerah');
        });

        // 10. Tabel kalender_operasional_cuaca (Sheet Kalender_Operasional_Cuaca: 669 hari)
        Schema::create('kalender_operasional_cuaca', function (Blueprint $table) {
            $table->increments('id');
            $table->date('tanggal')->unique();
            $table->string('hari', 20);
            $table->string('bulan', 25);
            $table->string('status_operasional', 20); // Buka / Libur
            $table->string('cuaca', 30);
            $table->string('keterangan', 120)->nullable();
            $table->integer('jumlah_transaksi')->default(0);
            $table->integer('total_unit')->default(0);
        });

        // 11. Tabel rekap_bulanan (Sheet Rekap_Bulanan: 22 bulan)
        Schema::create('rekap_bulanan', function (Blueprint $table) {
            $table->increments('id');
            $table->string('bulan', 25);
            $table->integer('tahun');
            $table->integer('total_hari');
            $table->integer('hari_buka');
            $table->integer('hari_libur');
            $table->integer('hari_cerah');
            $table->integer('hari_berawan');
            $table->integer('hari_hujan_ringan');
            $table->integer('hari_hujan_deras');
            $table->integer('total_transaksi');
            $table->integer('total_unit_terjual');
        });

        // 12. Tabel peringkat_saw (Hasil Model SPK SAW 12 Alternatif & 3 Produk)
        Schema::create('peringkat_saw', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tipe', 20)->default('produk_varian'); // produk_varian (12) / produk_utama (3)
            $table->string('alternatif', 80);
            $table->string('produk', 50);
            $table->string('variant', 50)->nullable();
            $table->integer('c1_kuantitas');
            $table->integer('c2_frekuensi');
            $table->integer('c3_pelanggan_unik');
            $table->decimal('c4_rata_beli', 8, 2);
            $table->integer('c5_momentum_3bln');
            $table->decimal('c6_prediksi_30hari', 10, 1);
            $table->decimal('r1', 8, 4);
            $table->decimal('r2', 8, 4);
            $table->decimal('r3', 8, 4);
            $table->decimal('r4', 8, 4);
            $table->decimal('r5', 8, 4);
            $table->decimal('r6', 8, 4);
            $table->decimal('skor_preferensi_v', 8, 4);
            $table->integer('peringkat');
            $table->decimal('prob_juara_1', 6, 2)->default(0);
            $table->decimal('prob_top_3', 6, 2)->default(0);
        });

        // 13. Tabel prediksi_penjualan (Hasil Model ML Random Forest & Gradient Boosting)
        Schema::create('prediksi_penjualan', function (Blueprint $table) {
            $table->increments('id');
            $table->string('horison', 20); // harian_7hari / mingguan_4minggu / histori_7hari
            $table->string('label_periode', 60); // Kam, 8 Okt / Minggu 1 (Nov 2026)
            $table->date('tanggal')->nullable();
            $table->string('hari', 25)->nullable();
            $table->integer('prediksi_tusuk');
            $table->integer('stok_buffer_10');
            $table->integer('stok_pentol')->default(0);
            $table->integer('stok_campur')->default(0);
            $table->integer('stok_tahu')->default(0);
            $table->integer('bumbu_pedas')->default(0);
            $table->integer('bumbu_manis')->default(0);
            $table->integer('bumbu_kacang')->default(0);
            $table->integer('bumbu_original')->default(0);
            $table->integer('penjualan_rp')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediksi_penjualan');
        Schema::dropIfExists('peringkat_saw');
        Schema::dropIfExists('rekap_bulanan');
        Schema::dropIfExists('kalender_operasional_cuaca');
        Schema::dropIfExists('transaksi_penjualan');
        Schema::dropIfExists('order_item');
        Schema::dropIfExists('order');
        Schema::dropIfExists('order_history');
        Schema::dropIfExists('payment');
        Schema::dropIfExists('varian_menu');
        Schema::dropIfExists('kategori_produk');
        Schema::dropIfExists('menu_item');
        Schema::dropIfExists('admin');
    }
};

