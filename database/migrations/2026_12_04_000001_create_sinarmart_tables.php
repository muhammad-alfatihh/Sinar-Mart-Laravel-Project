<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemasok', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('kontak', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('kategori_produk', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('username', 60)->unique();
            $table->string('password_hash');
            $table->enum('peran', ['pemilik', 'kasir', 'admin_gudang', 'pemasok']);
            $table->foreignId('pemasok_id')->nullable()->constrained('pemasok')->nullOnDelete();
            $table->boolean('aktif')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama', 150);
            $table->string('kategori', 80)->default('Umum');
            $table->string('satuan', 40)->default('Pcs');
            $table->unsignedBigInteger('harga_beli')->default(0);
            $table->unsignedBigInteger('harga_jual')->default(0);
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('purchase_order', function (Blueprint $table) {
            $table->id();
            $table->string('no_po', 40)->unique();
            $table->foreignId('pemasok_id')->constrained('pemasok')->restrictOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['menunggu_penerimaan', 'diterima', 'dibatalkan'])->default('menunggu_penerimaan');
            $table->text('catatan')->nullable();
            $table->foreignId('dibuat_oleh')->constrained('pengguna')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('detail_purchase_order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_order')->cascadeOnDelete();
            $table->string('kode_barang', 50);
            $table->foreign('kode_barang')->references('kode')->on('barang')->restrictOnDelete();
            $table->integer('jumlah_pesan');
            $table->unsignedBigInteger('harga_beli_estimasi')->default(0);
            $table->timestamps();
        });

        Schema::create('penerimaan', function (Blueprint $table) {
            $table->id();
            $table->string('no_faktur', 60)->unique();
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_order')->nullOnDelete();
            $table->foreignId('pemasok_id')->constrained('pemasok')->restrictOnDelete();
            $table->date('tanggal');
            $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->enum('status_bayar', ['tunai', 'utang_dagang'])->default('tunai');
            $table->date('jatuh_tempo')->nullable();
            $table->unsignedBigInteger('total_nilai')->default(0);
            $table->foreignId('dibuat_oleh')->constrained('pengguna')->restrictOnDelete();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_penerimaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penerimaan_id')->constrained('penerimaan')->cascadeOnDelete();
            $table->string('kode_barang', 50);
            $table->foreign('kode_barang')->references('kode')->on('barang')->restrictOnDelete();
            $table->integer('jumlah_faktur');
            $table->integer('jumlah_baik');
            $table->integer('jumlah_rusak')->default(0);
            $table->unsignedBigInteger('harga_beli')->default(0);
            $table->text('catatan')->nullable();
            $table->string('tindak_lanjut_rusak', 60)->nullable();
            $table->timestamps();
        });

        Schema::create('shift', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kasir_id')->constrained('pengguna')->restrictOnDelete();
            $table->string('nama_shift', 50)->default('Shift 1');
            $table->dateTime('waktu_buka');
            $table->dateTime('waktu_tutup')->nullable();
            $table->unsignedBigInteger('modal_awal')->default(0);
            $table->unsignedBigInteger('pengeluaran_kas')->default(0);
            $table->boolean('izin_pengeluaran_pemilik')->default(false);
            $table->unsignedBigInteger('uang_fisik')->nullable();
            $table->bigInteger('selisih')->nullable();
            $table->boolean('terkunci')->default(false);
            $table->text('catatan_klarifikasi')->nullable();
            $table->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi', 40)->unique();
            $table->string('kunci_idempoten', 100)->nullable()->unique();
            $table->foreignId('shift_id')->constrained('shift')->restrictOnDelete();
            $table->foreignId('kasir_id')->constrained('pengguna')->restrictOnDelete();
            $table->dateTime('waktu');
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('diskon')->default(0);
            $table->unsignedBigInteger('total');
            $table->enum('metode_bayar', ['tunai', 'qris', 'transfer'])->default('tunai');
            $table->string('no_referensi', 100)->nullable();
            $table->unsignedBigInteger('nominal_bayar');
            $table->unsignedBigInteger('kembalian')->default(0);
            $table->enum('status', ['lunas', 'diduga_duplikat'])->default('lunas');
            $table->text('catatan_status')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $table->string('kode_barang', 50);
            $table->foreign('kode_barang')->references('kode')->on('barang')->restrictOnDelete();
            $table->string('nama_barang', 150);
            $table->integer('jumlah');
            $table->unsignedBigInteger('harga_satuan');
            $table->unsignedBigInteger('harga_beli');
            $table->timestamps();
        });

        Schema::create('retur', function (Blueprint $table) {
            $table->id();
            $table->string('no_retur', 40)->unique();
            $table->foreignId('transaksi_id')->constrained('transaksi')->restrictOnDelete();
            $table->string('kode_barang', 50);
            $table->foreign('kode_barang')->references('kode')->on('barang')->restrictOnDelete();
            $table->integer('jumlah');
            $table->text('alasan');
            $table->enum('tindakan', ['refund', 'tukar_barang'])->default('refund');
            $table->boolean('layak_jual')->default(false);
            $table->unsignedBigInteger('nilai_retur')->default(0);
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->foreignId('diajukan_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->text('catatan_pemilik')->nullable();
            $table->timestamps();
        });

        Schema::create('jejak_perubahan', function (Blueprint $table) {
            $table->id();
            $table->dateTime('waktu');
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('tabel', 60);
            $table->string('aksi', 60);
            $table->text('nilai_lama')->nullable();
            $table->text('nilai_baru')->nullable();
            $table->text('alasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jejak_perubahan');
        Schema::dropIfExists('retur');
        Schema::dropIfExists('detail_transaksi');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('shift');
        Schema::dropIfExists('detail_penerimaan');
        Schema::dropIfExists('penerimaan');
        Schema::dropIfExists('detail_purchase_order');
        Schema::dropIfExists('purchase_order');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('pengguna');
        Schema::dropIfExists('pemasok');
    }
};
