<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\DetailPenerimaan;
use App\Models\DetailPurchaseOrder;
use App\Models\DetailTransaksi;
use App\Models\JejakPerubahan;
use App\Models\Pemasok;
use App\Models\Penerimaan;
use App\Models\Pengguna;
use App\Models\PurchaseOrder;
use App\Models\Retur;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengguna (Sesuai UAT #1, #2, #3 & Studi Kasus)
        $owner = Pengguna::create([
            'nama' => 'Budi Santoso (Pemilik)',
            'username' => 'owner',
            'password_hash' => Hash::make('password123'),
            'peran' => 'pemilik',
            'aktif' => true,
        ]);

        $gudang = Pengguna::create([
            'nama' => 'Andi Wijaya (Admin Gudang)',
            'username' => 'gudang1',
            'password_hash' => Hash::make('password123'),
            'peran' => 'admin_gudang',
            'aktif' => true,
        ]);

        $rina = Pengguna::create([
            'nama' => 'Rina',
            'username' => 'kasir1',
            'password_hash' => Hash::make('password123'),
            'peran' => 'kasir',
            'aktif' => true,
        ]);

        // 2. Data Barang Uji (Exact dari Bagian B soal SAS)
        $barangs = [
            [
                'kode' => 'B001',
                'nama' => 'Beras 5 kg',
                'kategori' => 'Sembako',
                'satuan' => 'Karung',
                'harga_beli' => 62000,
                'harga_jual' => 68000,
                'stok' => 40,
                'stok_minimum' => 10,
                'aktif' => true,
            ],
            [
                'kode' => 'B002',
                'nama' => 'Minyak 1 L',
                'kategori' => 'Sembako',
                'satuan' => 'Pouch',
                'harga_beli' => 16000,
                'harga_jual' => 18000,
                'stok' => 60,
                'stok_minimum' => 15,
                'aktif' => true,
            ],
            [
                'kode' => 'B003',
                'nama' => 'Teh Botol',
                'kategori' => 'Minuman',
                'satuan' => 'Botol',
                'harga_beli' => 3800,
                'harga_jual' => 5000,
                'stok' => 120,
                'stok_minimum' => 24,
                'aktif' => true,
            ],
            [
                'kode' => 'B004',
                'nama' => 'Air Mineral 600 ml',
                'kategori' => 'Minuman',
                'satuan' => 'Botol',
                'harga_beli' => 2000,
                'harga_jual' => 3000,
                'stok' => 10,
                'stok_minimum' => 24,
                'aktif' => true,
            ],
            [
                'kode' => 'B005',
                'nama' => 'Gula 1 kg',
                'kategori' => 'Sembako',
                'satuan' => 'Bungkus',
                'harga_beli' => 14000,
                'harga_jual' => 16000,
                'stok' => 8,
                'stok_minimum' => 12,
                'aktif' => true,
            ],
        ];

        foreach ($barangs as $item) {
            Barang::create($item);
        }

        // 3. 12 Pemasok Tetap (Sesuai Gambaran Usaha & UAT #10)
        $pemasokList = [
            ['nama' => 'PT Sumber Sembako Nusantara', 'kontak' => '021-7410001', 'alamat' => 'Jl. Raya Serpong No. 10', 'kategori_produk' => 'Sembako'],
            ['nama' => 'CV Tirta Segar Abadi', 'kontak' => '021-7410002', 'alamat' => 'Jl. Bintaro Utama Blok A2', 'kategori_produk' => 'Minuman'],
            ['nama' => 'PT Mitra Pangan Sejahtera', 'kontak' => '021-7410003', 'alamat' => 'Jl. Ciledug Raya No. 88', 'kategori_produk' => 'Sembako'],
            ['nama' => 'UD Karya Snack Mandiri', 'kontak' => '021-7410004', 'alamat' => 'Jl. Ciputat Raya No. 45', 'kategori_produk' => 'Makanan Ringan'],
            ['nama' => 'PT Minuman Sehat Indonesia', 'kontak' => '021-7410005', 'alamat' => 'Kawasan Industri Cikupa', 'kategori_produk' => 'Minuman'],
            ['nama' => 'CV Berkah Grosir Sembako', 'kontak' => '021-7410006', 'alamat' => 'Pasar Induk Cipinang', 'kategori_produk' => 'Sembako'],
            ['nama' => 'PT Bersih Wangi Persada', 'kontak' => '021-7410007', 'alamat' => 'Jl. Daan Mogot KM 12', 'kategori_produk' => 'Perlengkapan Mandi'],
            ['nama' => 'CV Rumah Tangga Makmur', 'kontak' => '021-7410008', 'alamat' => 'Jl. Pamulang Permai No. 19', 'kategori_produk' => 'Kebutuhan Rumah Tangga'],
            ['nama' => 'UD Biskuit & Roti Jaya', 'kontak' => '021-7410009', 'alamat' => 'Jl. Pondok Aren No. 23', 'kategori_produk' => 'Makanan Ringan'],
            ['nama' => 'PT Distributor Teh & Kopi Prima', 'kontak' => '021-7410010', 'alamat' => 'Jl. TB Simatupang No. 55', 'kategori_produk' => 'Minuman'],
            ['nama' => 'CV Sinar Minyak & Gula', 'kontak' => '021-7410011', 'alamat' => 'Jl. BSD Boulevard No. 7', 'kategori_produk' => 'Sembako'],
            ['nama' => 'PT Aneka Kebutuhan Harian', 'kontak' => '021-7410012', 'alamat' => 'Jl. Kesehatan Bintaro No. 3', 'kategori_produk' => 'Kebutuhan Rumah Tangga'],
        ];

        $pemasokModels = [];
        foreach ($pemasokList as $p) {
            $pemasokModels[] = Pemasok::create($p);
        }

        // Akun Aktor Pemasok (terhubung ke CV Tirta Segar Abadi — Bukti Kejadian 3)
        Pengguna::create([
            'nama' => 'CV Tirta Segar Abadi (Pemasok)',
            'username' => 'pemasok1',
            'password_hash' => Hash::make('password123'),
            'peran' => 'pemasok',
            'pemasok_id' => $pemasokModels[1]->id,
            'aktif' => true,
        ]);

        // 4. Shift Rina (Bukti Kejadian 5: Modal Rp200.000, Uang Fisik Rp308.050, selisih -Rp5.000, terkunci)
        $shiftRina = Shift::create([
            'kasir_id' => $rina->id,
            'nama_shift' => 'Shift 1 (07:00 - 14:00)',
            'waktu_buka' => '2026-12-05 07:00:00',
            'waktu_tutup' => '2026-12-05 14:00:00',
            'modal_awal' => 200000,
            'pengeluaran_kas' => 0,
            'izin_pengeluaran_pemilik' => false,
            'uang_fisik' => 308050,
            'selisih' => -5000, // Seharusnya 200.000 + 113.050 = 313.050 -> Fisik 308.050 -> Selisih -5.000
            'terkunci' => true,
            'catatan_klarifikasi' => 'Terdapat catatan di laci: "ambil Rp5.000" tanpa waktu, tujuan, atau persetujuan pemilik. Perlu klarifikasi.',
        ]);

        // 5. Transaksi TRX-20261205-0007 (Bukti Kejadian 1)
        $trx7 = Transaksi::create([
            'no_transaksi' => 'TRX-20261205-0007',
            'kunci_idempoten' => null,
            'shift_id' => $shiftRina->id,
            'kasir_id' => $rina->id,
            'waktu' => '2026-12-05 09:41:00',
            'subtotal' => 119000,
            'diskon' => 5950,
            'total' => 113050,
            'metode_bayar' => 'tunai',
            'nominal_bayar' => 120000,
            'kembalian' => 6950,
            'status' => 'lunas',
        ]);

        DetailTransaksi::create([
            'transaksi_id' => $trx7->id,
            'kode_barang' => 'B001',
            'nama_barang' => 'Beras 5 kg',
            'jumlah' => 1,
            'harga_satuan' => 68000,
            'harga_beli' => 62000,
        ]);
        DetailTransaksi::create([
            'transaksi_id' => $trx7->id,
            'kode_barang' => 'B002',
            'nama_barang' => 'Minyak 1 L',
            'jumlah' => 2,
            'harga_satuan' => 18000,
            'harga_beli' => 16000,
        ]);
        DetailTransaksi::create([
            'transaksi_id' => $trx7->id,
            'kode_barang' => 'B003',
            'nama_barang' => 'Teh Botol',
            'jumlah' => 3,
            'harga_satuan' => 5000,
            'harga_beli' => 3800,
        ]);

        // 6. Transaksi TRX-20261205-0008 (Bukti Kejadian 2: Diduga duplikat akibat jaringan putus-nyambung tanpa kunci idempoten)
        $trx8 = Transaksi::create([
            'no_transaksi' => 'TRX-20261205-0008',
            'kunci_idempoten' => null,
            'shift_id' => $shiftRina->id,
            'kasir_id' => $rina->id,
            'waktu' => '2026-12-05 09:42:00',
            'subtotal' => 119000,
            'diskon' => 5950,
            'total' => 113050,
            'metode_bayar' => 'tunai',
            'nominal_bayar' => 120000,
            'kembalian' => 6950,
            'status' => 'lunas',
        ]);

        DetailTransaksi::create([
            'transaksi_id' => $trx8->id,
            'kode_barang' => 'B001',
            'nama_barang' => 'Beras 5 kg',
            'jumlah' => 1,
            'harga_satuan' => 68000,
            'harga_beli' => 62000,
        ]);
        DetailTransaksi::create([
            'transaksi_id' => $trx8->id,
            'kode_barang' => 'B002',
            'nama_barang' => 'Minyak 1 L',
            'jumlah' => 2,
            'harga_satuan' => 18000,
            'harga_beli' => 16000,
        ]);
        DetailTransaksi::create([
            'transaksi_id' => $trx8->id,
            'kode_barang' => 'B003',
            'nama_barang' => 'Teh Botol',
            'jumlah' => 3,
            'harga_satuan' => 5000,
            'harga_beli' => 3800,
        ]);

        // 7. Purchase Order & Penerimaan Barang (Bukti Kejadian 3: Faktur 24 Air Mineral, 22 baik, 2 penyok, menunggu verifikasi)
        $po = PurchaseOrder::create([
            'no_po' => 'PO-20261204-0001',
            'pemasok_id' => $pemasokModels[1]->id, // CV Tirta Segar Abadi
            'tanggal' => '2026-12-04',
            'status' => 'diterima',
            'catatan' => 'Restock Air Mineral 600 ml karena stok di bawah batas minimum (10/24).',
            'dibuat_oleh' => $gudang->id,
        ]);

        DetailPurchaseOrder::create([
            'purchase_order_id' => $po->id,
            'kode_barang' => 'B004',
            'jumlah_pesan' => 24,
            'harga_beli_estimasi' => 2000,
        ]);

        // PO tambahan berstatus menunggu pengiriman untuk demo Portal Pemasok
        $poAktif = PurchaseOrder::create([
            'no_po' => 'PO-20261205-0002',
            'pemasok_id' => $pemasokModels[1]->id, // CV Tirta Segar Abadi
            'tanggal' => '2026-12-05',
            'status' => 'menunggu_penerimaan',
            'catatan' => 'Pesanan restock tambahan Air Mineral 600 ml dan Teh Botol.',
            'dibuat_oleh' => $gudang->id,
        ]);

        DetailPurchaseOrder::create([
            'purchase_order_id' => $poAktif->id,
            'kode_barang' => 'B004',
            'jumlah_pesan' => 48,
            'harga_beli_estimasi' => 2000,
        ]);

        $penerimaan = Penerimaan::create([
            'no_faktur' => 'FKT-20261205-001',
            'purchase_order_id' => $po->id,
            'pemasok_id' => $pemasokModels[1]->id,
            'tanggal' => '2026-12-05',
            'status_verifikasi' => 'menunggu',
            'status_bayar' => 'utang_dagang',
            'jatuh_tempo' => '2027-01-04',
            'total_nilai' => 48000,
            'dibuat_oleh' => $gudang->id,
            'diverifikasi_oleh' => null,
        ]);

        DetailPenerimaan::create([
            'penerimaan_id' => $penerimaan->id,
            'kode_barang' => 'B004',
            'jumlah_faktur' => 24,
            'jumlah_baik' => 22,
            'jumlah_rusak' => 2,
            'harga_beli' => 2000,
            'catatan' => '22 botol kondisi baik, 2 botol penyok saat pengiriman. Menunggu keputusan pemilik.',
        ]);

        // 8. Retur Pelanggan (Bukti Kejadian 4: 1 Teh Botol bocor dari TRX-20261205-0007, menunggu persetujuan pemilik)
        Retur::create([
            'no_retur' => 'RTR-20261206-0001',
            'transaksi_id' => $trx7->id,
            'kode_barang' => 'B003',
            'jumlah' => 1,
            'alasan' => 'Kemasan botol bocor saat dibawa pulang (dalam batas waktu 2 hari, membawa struk sah).',
            'tindakan' => 'refund',
            'layak_jual' => false,
            'nilai_retur' => 5000,
            'status' => 'menunggu',
            'diajukan_oleh' => $rina->id,
            'disetujui_oleh' => null,
        ]);

        // 9. Jejak Perubahan awal
        JejakPerubahan::catat(
            'penerimaan',
            'buat_penerimaan',
            null,
            ['no_faktur' => 'FKT-20261205-001', 'barang' => 'B004', 'baik' => 22, 'rusak' => 2, 'status' => 'menunggu'],
            'Pencatatan penerimaan barang dari CV Tirta Segar Abadi; 2 botol penyok menunggu verifikasi pemilik.',
            $gudang->id
        );
    }
}
