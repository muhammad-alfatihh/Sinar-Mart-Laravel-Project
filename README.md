# Sistem Manajemen Inventaris, Kasir & Pelaporan — Toko Sinar Mart

Aplikasi web dinamis berbasis **Laravel 13** + **MySQL (Laragon)** untuk **Toko Sinar Mart** (SAS Pemrograman Web 2 — Kelas XI RPL, SMK Bina Informatika Bintaro).

---

## 1. Cara Instalasi & Menjalankan di Laragon

### Prasyarat
- **Laragon** dengan **PHP 8.3+** (`C:\laragon\bin\php\php-8.3.x`) dan **MySQL 8.x**
- Service **Apache/Nginx** dan **MySQL** di Laragon dalam keadaan berjalan (**Start All**)

### Langkah Instalasi
1. Letakkan proyek di `C:\laragon\www\SinarMart`.
2. Pastikan file `.env` sudah terkonfigurasi ke MySQL Laragon:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sinarmart
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Buat database `sinarmart` di MySQL (atau impor berkas ekspor `database/sinarmart.sql`).
4. Jalankan migrasi & seeder data uji studi kasus (menggunakan PHP 8.3 Laragon):
   ```powershell
   php artisan migrate:fresh --seed
   ```
5. Buka aplikasi melalui browser:
   - Virtual host Laragon: `http://sinarmart.test` (atau `http://localhost/SinarMart/public`)
   - Atau jalankan server lokal: `php artisan serve` lalu buka `http://127.0.0.1:8000`

### Menjalankan Pengujian Otomatis (28 Skenario UAT)
```powershell
php vendor/phpunit/phpunit/phpunit tests/Feature/SinarMartUatTest.php
```

---

## 2. Akun Uji (Password Ter-Hash Bcrypt)

Semua akun uji menggunakan password: **`password123`**

| Peran | Username | Nama | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Pemilik (Owner)** | `owner` | Budi Santoso (Pemilik) | Akses penuh semua modul, penetapan harga & stok min, verifikasi penerimaan, persetujuan retur, cek duplikat, laporan penjualan & laba kotor, jejak perubahan |
| **Admin Gudang** | `gudang1` | Andi Wijaya (Admin Gudang) | Master barang (CRUD & nonaktifkan), peringatan stok menipis, Purchase Order (PO), pencatatan penerimaan barang & utang dagang |
| **Kasir** | `kasir1` | Rina | Buka/tutup shift kasir, POS transaksi penjualan, cetak struk, pengajuan retur pelanggan |
| **Pemasok** | `pemasok1` | CV Tirta Segar Abadi (Pemasok) | Portal Pemasok: melihat PO masuk, konfirmasi pengiriman, memantau status faktur/verifikasi, utang dagang, dan klaim barang rusak |

---

## 3. Matriks Peran – Fitur (Sesuai Aturan Bisnis 10)

| Modul / Fitur | Pemilik (Owner) | Admin Gudang | Kasir |
| :--- | :---: | :---: | :---: |
| Login & Logout (Password Hash + Sesi Aman) | Ya | Ya | Ya |
| Dashboard Pemilik (Omzet, Laba Kotor, Terlaris, Alert) | Ya | Tidak (403) | Tidak (403) |
| Dashboard Admin Gudang | Ya | Ya | Tidak (403) |
| Dashboard Kasir | Ya | Tidak (403) | Ya |
| P1: Master Barang (Tambah, Ubah, Nonaktifkan) | Ya | Ya | Tidak (403) |
| P1: Penetapan Harga Jual < Harga Beli (Otorisasi) & Stok Min | Ya | Tidak | Tidak (403) |
| P2: Monitoring Peringatan Stok Menipis (Aturan 8) | Ya | Ya | Tidak (403) |
| P2: Purchase Order (PO) ke 12 Pemasok Tetap | Ya | Ya | Tidak (403) |
| P2: Pencatatan Penerimaan Barang & Kartu Utang Dagang | Ya | Ya | Tidak (403) |
| P2: Verifikasi Penerimaan (Tambah Stok = Jumlah Baik Saja) | Ya | Tidak (403) | Tidak (403) |
| P3–P4: POS Penjualan, Diskon 5% (>Rp100.000), Tunai/QRIS/Transfer | Ya | Tidak (403) | Ya |
| P3–P4: Diskon Manual Lainnya (Aturan 3) | Ya | Tidak | Terkunci |
| P4: Sinkronisasi Offline-to-Online Idempoten (`POST /api/transaksi/sync`) | Sistem / API | Sistem / API | Sistem / API |
| P5: Pengajuan Retur Pelanggan (Wajib Struk, Maks 2 Hari) | Ya | Tidak (403) | Ya |
| P5: Persetujuan Retur (Layak Jual +Stok; Rusak = Kerugian) | Ya | Tidak (403) | Tidak (403) |
| P6: Buka / Tutup Shift Kasir (1 Shift Aktif per Kasir) | Ya | Tidak (403) | Ya |
| P6: Status Transaksi & Penanda Diduga Duplikat (Wajib Alasan) | Ya | Tidak (403) | Tidak (403) |
| P6: Laporan Penjualan Berkala (Harian/Mingguan/Bulanan) | Ya | Tidak (403) | Tidak (403) |
| P6: Laporan Laba Kotor per Barang & Analisis Stok Menipis | Ya | Tidak (403) | Tidak (403) |
| Jejak Perubahan (Audit Trail) | Ya | Tidak (403) | Tidak (403) |

---

## 4. Daftar Halaman & Rute Utama

| Metode | URL | Deskripsi | Akses Peran |
| :--- | :--- | :--- | :--- |
| `GET/POST` | `/login`, `/logout` | Autentikasi pengguna | Guest / Auth |
| `GET` | `/dashboard` | Dashboard Pemilik | `pemilik` |
| `GET` | `/gudang/dashboard` | Dashboard Admin Gudang | `admin_gudang`, `pemilik` |
| `GET` | `/kasir/dashboard` | Dashboard Kasir | `kasir`, `pemilik` |
| `GET/POST/PUT/PATCH` | `/barang`, `/barang/stok-menipis` | Master Barang & Restock Alert | `admin_gudang`, `pemilik` |
| `GET/POST` | `/po`, `/po/create` | Purchase Order ke 12 Pemasok | `admin_gudang`, `pemilik` |
| `GET/POST` | `/penerimaan`, `/penerimaan/{id}` | Penerimaan Barang & Utang Dagang | `admin_gudang`, `pemilik` |
| `POST` | `/penerimaan/{id}/verifikasi` | Verifikasi Penerimaan Pemilik | `pemilik` |
| `GET/POST` | `/shift`, `/shift/buka`, `/shift/{id}/tutup` | Buka/Tutup Shift & Rekonsiliasi | `kasir`, `pemilik` |
| `GET/POST` | `/pos`, `/pos/transaksi`, `/transaksi/{id}/struk` | POS Penjualan & Cetak Struk | `kasir`, `pemilik` |
| `POST` | `/api/transaksi/sync` | Sync Offline-to-Online Idempoten | API |
| `GET/POST` | `/retur`, `/retur/{id}/verifikasi` | Retur Pelanggan & Persetujuan | `kasir` (ajukan), `pemilik` (verifikasi) |
| `GET/POST` | `/transaksi`, `/transaksi/{id}/status` | Status Transaksi & Penanda Duplikat | `pemilik` |
| `GET` | `/laporan/penjualan`, `/laporan/laba-kotor`, `/laporan/jejak-perubahan` | Laporan Keuangan & Audit Trail | `pemilik` |

---

## 5. Skema Basis Data (ERD)

Database `sinarmart` terdiri dari 12 tabel inti sesuai rancangan:
1. `pengguna` (`id`, `nama`, `username`, `password_hash`, `peran`, `aktif`)
2. `barang` (`id`, `kode`, `nama`, `kategori`, `satuan`, `harga_beli`, `harga_jual`, `stok`, `stok_minimum`, `aktif`)
3. `pemasok` (`id`, `nama`, `kontak`, `alamat`, `kategori_produk`) — terisi 12 pemasok tetap
4. `purchase_order` & `detail_purchase_order`
5. `penerimaan` & `detail_penerimaan` (mencatat `jumlah_faktur`, `jumlah_baik`, `jumlah_rusak`, `status_verifikasi`, `status_bayar`, `jatuh_tempo`)
6. `shift` (`kasir_id`, `waktu_buka`, `waktu_tutup`, `modal_awal`, `pengeluaran_kas`, `uang_fisik`, `selisih`, `terkunci`, `catatan_klarifikasi`)
7. `transaksi` & `detail_transaksi` (`no_transaksi`, `kunci_idempoten`, `subtotal`, `diskon`, `total`, `metode_bayar`, `no_referensi`, `status`, snapshot `harga_satuan` & `harga_beli`)
8. `retur` (`no_retur`, `transaksi_id`, `kode_barang`, `jumlah`, `alasan`, `tindakan`, `layak_jual`, `status`, `disetujui_oleh`)
9. `jejak_perubahan` (`waktu`, `pengguna_id`, `tabel`, `aksi`, `nilai_lama`, `nilai_baru`, `alasan`)

---

## 6. Hasil Pengujian UAT (28/28 Skenario Lulus — Website Pemweb 2)

Seluruh 28 skenario pada *Lembar Uji Coba & Testing Fungsional (UAT)* telah diimplementasikan dan terverifikasi lulus 100% melalui automated feature tests (`tests/Feature/SinarMartUatTest.php` — 6 test suite, 115 assertions):

- **Autentikasi & Hak Akses (UAT #1–#4)**: Login multi-user (`kasir1`, `gudang1`, `owner`) dengan password ter-hash, proteksi URL HTTP 403 dengan pesan `"Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini"`.
- **P1. Data Barang & Harga (UAT #5–#8)**: Registrasi barcode unik, tolak duplikat (`"Kode barcode sudah digunakan"`), validasi harga jual vs harga beli (otorisasi Pemilik), update harga tidak mengubah riwayat lama, nonaktifkan barang (soft-deactivate).
- **P2. Pengadaan & Penerimaan (UAT #9–#13)**: Alert stok menipis, PO otomatis ke 12 pemasok tetap, pencatatan fisik 22 baik / 2 penyok tertahan `menunggu`, verifikasi Pemilik menambah stok hanya 22 baik, pembayaran tunai & utang dagang dengan tanggal jatuh tempo.
- **P3–P4. Transaksi Kasir, Pembayaran & Sync (UAT #14–#23)**: 1 kasir 1 shift aktif, scan barcode & keranjang, validasi stok tidak cukup, nomor `TRX-YYYYMMDD-XXXX` otomatis, diskon otomatis 5% > Rp100.000, validasi tunai kurang & kembalian Rp6.950, QRIS/Transfer dengan referensi, immutability transaksi lunas, dan sinkronisasi offline-to-online idempoten.
- **P5. Retur Barang (UAT #24–#25)**: Validasi nomor struk & batas maksimal 2 hari, persetujuan Pemilik memisahkan barang layak jual (+stok) dan rusak/bocor (kerugian, tidak masuk stok).
- **P6. Tutup Kasir & Pelaporan (UAT #26–#28)**: Rekonsiliasi selisih laci & penguncian shift, laporan penjualan berkala (Harian/Mingguan/Bulanan) dengan grafik & cetak, serta laporan laba kotor per barang eksklusif Pemilik.
