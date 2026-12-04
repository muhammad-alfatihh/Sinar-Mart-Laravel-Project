<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\JejakPerubahan;
use App\Models\Pemasok;
use App\Models\Penerimaan;
use App\Models\Pengguna;
use App\Models\PurchaseOrder;
use App\Models\Retur;
use App\Models\Shift;
use App\Models\Transaksi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SinarMartUatTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $owner;
    protected Pengguna $gudang;
    protected Pengguna $kasir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->owner = Pengguna::where('username', 'owner')->firstOrFail();
        $this->gudang = Pengguna::where('username', 'gudang1')->firstOrFail();
        $this->kasir = Pengguna::where('username', 'kasir1')->firstOrFail();
    }

    public function test_uat_01_02_03_04_authentication_and_role_access_control(): void
    {
        // UAT #1: Login Kasir
        $this->post('/login', ['username' => 'kasir1', 'password' => 'password123'])
            ->assertRedirect(route('dashboard.kasir'));

        $this->get('/pos')->assertOk();
        $this->get('/shift')->assertOk();
        $this->get('/retur')->assertOk();

        // UAT #4: Kasir diblokir dari Master Barang dan Laporan Laba Kotor
        $this->get('/barang')
            ->assertStatus(403)
            ->assertSee('Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini');

        $this->get('/laporan/laba-kotor')
            ->assertStatus(403)
            ->assertSee('Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini');

        $this->post('/logout')->assertRedirect(route('login'));

        // UAT #2: Login Admin Gudang
        $this->post('/login', ['username' => 'gudang1', 'password' => 'password123'])
            ->assertRedirect(route('dashboard.gudang'));

        $this->get('/barang')->assertOk();
        $this->get('/po')->assertOk();
        $this->get('/penerimaan')->assertOk();
        $this->get('/pos')->assertStatus(403);
        $this->get('/laporan/laba-kotor')->assertStatus(403);

        $this->post('/logout');

        // UAT #3: Login Pemilik (Owner) akses penuh
        $this->post('/login', ['username' => 'owner', 'password' => 'password123'])
            ->assertRedirect(route('dashboard.pemilik'));

        $this->get('/dashboard')->assertOk();
        $this->get('/barang')->assertOk();
        $this->get('/penerimaan')->assertOk();
        $this->get('/transaksi')->assertOk();
        $this->get('/laporan/penjualan')->assertOk();
        $this->get('/laporan/laba-kotor')->assertOk();
        $this->get('/laporan/jejak-perubahan')->assertOk();
    }

    public function test_uat_05_06_07_08_barang_crud_validation_and_soft_deactivate(): void
    {
        // UAT #5: Admin Gudang daftar barang baru dengan barcode unik
        $this->actingAs($this->gudang)
            ->post('/barang', [
                'kode' => '8991001',
                'nama' => 'Biskuit Roma',
                'kategori' => 'Makanan Ringan',
                'satuan' => 'Pcs',
                'harga_beli' => 6000,
                'harga_jual' => 7500,
                'stok' => 50,
            ])
            ->assertRedirect(route('barang.index'));

        $barang = Barang::where('kode', '8991001')->firstOrFail();
        $this->assertEquals('Biskuit Roma', $barang->nama);
        $this->assertEquals(50, $barang->stok);

        // UAT #6: Validasi duplikasi barcode
        $this->actingAs($this->gudang)
            ->post('/barang', [
                'kode' => '8991001',
                'nama' => 'Duplikat',
                'kategori' => 'Umum',
                'satuan' => 'Pcs',
                'harga_beli' => 5000,
                'harga_jual' => 6000,
                'stok' => 10,
            ])
            ->assertSessionHasErrors(['kode' => 'Kode barcode sudah digunakan']);

        // UAT #7: Pemilik menetapkan harga jual < harga beli ditolak tanpa otorisasi khusus
        $this->actingAs($this->owner)
            ->put("/barang/{$barang->id}", [
                'kode' => '8991001',
                'nama' => 'Biskuit Roma',
                'kategori' => 'Makanan Ringan',
                'satuan' => 'Pcs',
                'harga_beli' => 6000,
                'harga_jual' => 5500,
                'stok_minimum' => 10,
            ])
            ->assertSessionHasErrors('harga_jual');

        // Harga jual Rp7.500 & stok min 10 berhasil disimpan
        $this->actingAs($this->owner)
            ->put("/barang/{$barang->id}", [
                'kode' => '8991001',
                'nama' => 'Biskuit Roma',
                'kategori' => 'Makanan Ringan',
                'satuan' => 'Pcs',
                'harga_beli' => 6000,
                'harga_jual' => 7500,
                'stok_minimum' => 10,
            ])
            ->assertRedirect(route('barang.index'));

        $barang->refresh();
        $this->assertEquals(7500, $barang->harga_jual);
        $this->assertEquals(10, $barang->stok_minimum);

        // UAT #8: Pembaruan harga jual tidak mengubah riwayat transaksi lama & soft deactivate
        $beras = Barang::where('kode', 'B001')->firstOrFail();
        $this->actingAs($this->owner)
            ->put("/barang/{$beras->id}", [
                'kode' => 'B001',
                'nama' => 'Beras 5 kg',
                'kategori' => 'Sembako',
                'satuan' => 'Karung',
                'harga_beli' => 62000,
                'harga_jual' => 70000,
                'stok_minimum' => 10,
            ]);

        // Riwayat transaksi lama tetap Rp68.000
        $oldDetail = DetailTransaksi::where('kode_barang', 'B001')->firstOrFail();
        $this->assertEquals(68000, $oldDetail->harga_satuan);

        // Nonaktifkan barang -> tidak muncul di pencarian POS
        $this->actingAs($this->owner)
            ->patch("/barang/{$barang->id}/toggle-status")
            ->assertRedirect(route('barang.index'));

        $this->assertFalse($barang->fresh()->aktif);

        $this->actingAs($this->kasir)
            ->getJson('/pos/cari-barang?q=8991001')
            ->assertOk()
            ->assertJsonCount(0);
    }

    public function test_uat_09_10_11_12_13_restock_po_receiving_verification_and_credit(): void
    {
        // UAT #9: Monitoring peringatan stok menipis
        $this->actingAs($this->gudang)
            ->get('/barang/stok-menipis')
            ->assertOk()
            ->assertSee('Air Mineral 600 ml')
            ->assertSee('Gula 1 kg');

        // UAT #10: Pembuatan Purchase Order (PO) ke salah satu dari 12 pemasok tetap
        $this->assertEquals(12, Pemasok::count());
        $pemasok = Pemasok::firstOrFail();

        $this->actingAs($this->gudang)
            ->post('/po', [
                'pemasok_id' => $pemasok->id,
                'tanggal' => '2026-12-06',
                'items' => [
                    ['kode_barang' => 'B005', 'jumlah_pesan' => 20],
                ],
            ])
            ->assertRedirect(route('po.index'));

        $po = PurchaseOrder::whereDate('tanggal', '2026-12-06')->firstOrFail();
        $this->assertStringStartsWith('PO-20261206-', $po->no_po);
        $this->assertEquals('menunggu_penerimaan', $po->status);

        // UAT #11 & #13: Pencatatan penerimaan barang (24 faktur, 22 baik, 2 rusak) + Utang Dagang tempo 30 hari
        $stokSebelum = Barang::where('kode', 'B004')->value('stok'); // 10

        $this->actingAs($this->gudang)
            ->post('/penerimaan', [
                'no_faktur' => 'FKT-UAT-011',
                'pemasok_id' => $pemasok->id,
                'tanggal' => '2026-12-06',
                'status_bayar' => 'utang_dagang',
                'jatuh_tempo' => '2027-01-05',
                'items' => [
                    [
                        'kode_barang' => 'B004',
                        'jumlah_faktur' => 24,
                        'jumlah_baik' => 22,
                        'jumlah_rusak' => 2,
                        'catatan' => '2 botol penyok',
                    ],
                ],
            ]);

        $penerimaan = Penerimaan::where('no_faktur', 'FKT-UAT-011')->firstOrFail();
        $this->assertEquals('menunggu', $penerimaan->status_verifikasi);
        $this->assertEquals('utang_dagang', $penerimaan->status_bayar);
        $this->assertEquals('2027-01-05', $penerimaan->jatuh_tempo->format('Y-m-d'));

        // Stok BELUM bertambah sebelum diverifikasi Pemilik!
        $this->assertEquals($stokSebelum, Barang::where('kode', 'B004')->value('stok'));

        // UAT #12: Pemilik memverifikasi penerimaan -> stok bertambah 22 SAJA, 2 rusak klaim retur pemasok
        $this->actingAs($this->owner)
            ->post("/penerimaan/{$penerimaan->id}/verifikasi", [
                'keputusan' => 'disetujui',
                'tindak_lanjut_rusak' => 'klaim_retur_pemasok',
                'catatan_verifikasi' => '22 botol baik masuk stok, 2 penyok klaim retur pemasok.',
            ])
            ->assertRedirect(route('penerimaan.show', $penerimaan));

        $this->assertEquals($stokSebelum + 22, Barang::where('kode', 'B004')->value('stok'));
        $this->assertEquals('disetujui', $penerimaan->fresh()->status_verifikasi);
        $this->assertDatabaseHas('jejak_perubahan', ['tabel' => 'penerimaan', 'aksi' => 'verifikasi_disetujui']);
    }

    public function test_uat_14_15_16_17_18_19_20_21_22_23_shift_pos_payment_immutability_and_sync(): void
    {
        // UAT #14: Buka shift kasir & tolak shift kedua saat masih aktif
        $this->actingAs($this->kasir)
            ->post('/shift/buka', [
                'nama_shift' => 'Shift 1 (07:00 - 14:00)',
                'modal_awal' => 200000,
            ])
            ->assertRedirect(route('shift.index'));

        $this->actingAs($this->kasir)
            ->post('/shift/buka', [
                'nama_shift' => 'Shift 2 (14:00 - 21:00)',
                'modal_awal' => 200000,
            ])
            ->assertSessionHasErrors('shift');

        $activeShift = $this->kasir->activeShift();
        $this->assertNotNull($activeShift);

        // UAT #15: Scan barcode / cari barang
        $this->actingAs($this->kasir)
            ->getJson('/pos/cari-barang?q=B001')
            ->assertOk()
            ->assertJsonFragment(['kode' => 'B001', 'nama' => 'Beras 5 kg', 'harga_jual' => 68000]);

        // UAT #17: Validasi stok tidak mencukupi
        $this->actingAs($this->kasir)
            ->postJson('/pos/transaksi', [
                'metode_bayar' => 'tunai',
                'nominal_bayar' => 5000000,
                'items' => [
                    ['kode_barang' => 'B005', 'jumlah' => 999],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'Jumlah melebihi stok yang tersedia (Gula 1 kg: diminta 999, tersedia 8).']);

        // UAT #19 & #20: Diskon otomatis 5% > Rp100.000 (Bukti Kasus 1) & tolak tunai kurang (Rp100.000)
        $kasus1Items = [
            ['kode_barang' => 'B001', 'jumlah' => 1], // 68.000
            ['kode_barang' => 'B002', 'jumlah' => 2], // 36.000
            ['kode_barang' => 'B003', 'jumlah' => 3], // 15.000 -> Subtotal 119.000, Diskon 5% = 5.950, Total = 113.050
        ];

        $this->actingAs($this->kasir)
            ->postJson('/pos/transaksi', [
                'metode_bayar' => 'tunai',
                'nominal_bayar' => 100000,
                'diskon_manual' => 50000, // Harus diabaikan karena bukan pemilik
                'items' => $kasus1Items,
            ])
            ->assertStatus(422);

        // Bayar Rp120.000 -> diterima, kembalian Rp6.950, stok terpotong, nomor TRX otomatis (UAT #18)
        $resp = $this->actingAs($this->kasir)
            ->postJson('/pos/transaksi', [
                'metode_bayar' => 'tunai',
                'nominal_bayar' => 120000,
                'items' => $kasus1Items,
            ])
            ->assertStatus(201);

        $trxData = $resp->json('transaksi');
        $this->assertMatchesRegularExpression('/^TRX-\d{8}-\d{4}$/', $trxData['no_transaksi']);
        $this->assertEquals(119000, $trxData['subtotal']);
        $this->assertEquals(5950, $trxData['diskon']);
        $this->assertEquals(113050, $trxData['total']);
        $this->assertEquals(6950, $trxData['kembalian']);

        // Struk dapat dicetak (Inertia component Pos/Struk)
        $this->actingAs($this->kasir)
            ->get("/transaksi/{$trxData['id']}/struk")
            ->assertOk()
            ->assertSee('Pos\/Struk', false)
            ->assertSee($trxData['no_transaksi']);

        // UAT #21: Pembayaran Non-Tunai (QRIS) dengan no_referensi
        $respQris = $this->actingAs($this->kasir)
            ->postJson('/pos/transaksi', [
                'metode_bayar' => 'qris',
                'no_referensi' => 'QRIS-REF-9988',
                'items' => [
                    ['kode_barang' => 'B003', 'jumlah' => 2],
                ],
            ])
            ->assertStatus(201);

        $this->assertEquals('lunas', $respQris->json('transaksi.status'));
        $this->assertEquals('QRIS-REF-9988', $respQris->json('transaksi.no_referensi'));

        // UAT #22: Immutability transaksi lunas (tidak boleh diubah/dihapus)
        $this->actingAs($this->kasir)
            ->deleteJson("/transaksi/{$trxData['id']}")
            ->assertStatus(403);

        // UAT #23: Sinkronisasi Offline-to-Online idempotent (mencegah duplikasi)
        $stokB003SebelumSync = Barang::where('kode', 'B003')->value('stok');
        $syncPayload = [
            'kunci_idempoten' => 'OFFLINE-DESKTOP-KEY-001',
            'shift_id' => $activeShift->id,
            'kasir_id' => $this->kasir->id,
            'metode_bayar' => 'tunai',
            'nominal_bayar' => 10000,
            'items' => [['kode_barang' => 'B003', 'jumlah' => 2]],
        ];

        $this->postJson('/api/transaksi/sync', $syncPayload)
            ->assertStatus(201)
            ->assertJson(['status' => 'synced', 'duplicate_prevented' => false]);

        // Kirim ulang payload sama (simulasi jaringan putus-nyambung)
        $this->postJson('/api/transaksi/sync', $syncPayload)
            ->assertStatus(200)
            ->assertJson(['status' => 'already_synced', 'duplicate_prevented' => true]);

        // Pastikan hanya 1 transaksi tersimpan dan stok hanya berkurang sekali (2, bukan 4)
        $this->assertEquals(1, Transaksi::where('kunci_idempoten', 'OFFLINE-DESKTOP-KEY-001')->count());
        $this->assertEquals($stokB003SebelumSync - 2, Barang::where('kode', 'B003')->value('stok'));
    }

    public function test_uat_24_25_retur_rules_and_damaged_stock_isolation(): void
    {
        // Buat transaksi 3 hari lalu (melewati batas 2 hari)
        $shift = Shift::firstOrFail();
        $trxLama = Transaksi::create([
            'no_transaksi' => 'TRX-20261101-0001',
            'shift_id' => $shift->id,
            'kasir_id' => $this->kasir->id,
            'waktu' => now()->subDays(3),
            'subtotal' => 5000,
            'diskon' => 0,
            'total' => 5000,
            'metode_bayar' => 'tunai',
            'nominal_bayar' => 5000,
            'kembalian' => 0,
            'status' => 'lunas',
        ]);
        DetailTransaksi::create([
            'transaksi_id' => $trxLama->id,
            'kode_barang' => 'B003',
            'nama_barang' => 'Teh Botol',
            'jumlah' => 1,
            'harga_satuan' => 5000,
            'harga_beli' => 3800,
        ]);

        // UAT #24: Retur hari ke-3 ditolak!
        $this->actingAs($this->kasir)
            ->post('/retur', [
                'no_transaksi' => 'TRX-20261101-0001',
                'kode_barang' => 'B003',
                'jumlah' => 1,
                'alasan' => 'Bocor',
                'tindakan' => 'refund',
                'layak_jual' => 0,
            ])
            ->assertSessionHasErrors('no_transaksi');

        // Retur tanpa nomor transaksi sah ditolak!
        $this->actingAs($this->kasir)
            ->post('/retur', [
                'no_transaksi' => 'TRX-TIDAK-ADA',
                'kode_barang' => 'B003',
                'jumlah' => 1,
                'alasan' => 'Bocor',
                'tindakan' => 'refund',
                'layak_jual' => 0,
            ])
            ->assertSessionHasErrors('no_transaksi');

        // Transaksi hari ke-1 (sah) -> retur diterima ke antrean pemilik
        $trxBaru = Transaksi::create([
            'no_transaksi' => 'TRX-20261204-0099',
            'shift_id' => $shift->id,
            'kasir_id' => $this->kasir->id,
            'waktu' => now()->subDay(),
            'subtotal' => 10000,
            'diskon' => 0,
            'total' => 10000,
            'metode_bayar' => 'tunai',
            'nominal_bayar' => 10000,
            'kembalian' => 0,
            'status' => 'lunas',
        ]);
        DetailTransaksi::create([
            'transaksi_id' => $trxBaru->id,
            'kode_barang' => 'B003',
            'nama_barang' => 'Teh Botol',
            'jumlah' => 2,
            'harga_satuan' => 5000,
            'harga_beli' => 3800,
        ]);

        $this->actingAs($this->kasir)
            ->post('/retur', [
                'no_transaksi' => 'TRX-20261204-0099',
                'kode_barang' => 'B003',
                'jumlah' => 1,
                'alasan' => 'Teh Botol bocor',
                'tindakan' => 'refund',
                'layak_jual' => 0,
            ])
            ->assertRedirect(route('retur.index'));

        $returRusak = Retur::where('transaksi_id', $trxBaru->id)->firstOrFail();

        // UAT #25: Pemilik menyetujui retur barang rusak -> stok TIDAK bertambah!
        $stokB003 = Barang::where('kode', 'B003')->value('stok');
        $this->actingAs($this->owner)
            ->post("/retur/{$returRusak->id}/verifikasi", [
                'keputusan' => 'disetujui',
                'catatan_pemilik' => 'Disetujui refund, barang bocor dicatat sebagai kerugian.',
            ])
            ->assertRedirect(route('retur.index'));

        $this->assertEquals($stokB003, Barang::where('kode', 'B003')->value('stok'));
        $this->assertEquals('disetujui', $returRusak->fresh()->status);
    }

    public function test_uat_26_27_28_closing_shift_reports_and_gross_profit(): void
    {
        // UAT #26: Tutup shift & rekonsiliasi selisih laci (Bukti Kasus 5)
        $this->actingAs($this->kasir)->post('/shift/buka', [
            'nama_shift' => 'Shift 1 (07:00 - 14:00)',
            'modal_awal' => 200000,
        ]);
        $shift = $this->kasir->activeShift();

        // Buat transaksi tunai Rp113.050
        $this->actingAs($this->kasir)->postJson('/pos/transaksi', [
            'metode_bayar' => 'tunai',
            'nominal_bayar' => 120000,
            'items' => [
                ['kode_barang' => 'B001', 'jumlah' => 1],
                ['kode_barang' => 'B002', 'jumlah' => 2],
                ['kode_barang' => 'B003', 'jumlah' => 3],
            ],
        ])->assertStatus(201);

        // Tutup shift dengan uang fisik Rp308.050 dan pengeluaran kas Rp5.000 dengan izin Pemilik -> selisih Rp0 & terkunci
        $this->actingAs($this->kasir)
            ->post("/shift/{$shift->id}/tutup", [
                'uang_fisik' => 308050,
                'pengeluaran_kas' => 5000,
                'izin_pengeluaran_pemilik' => 1,
                'catatan_klarifikasi' => 'Pengeluaran Rp5.000 dengan izin Pemilik',
            ])
            ->assertRedirect(route('shift.index'));

        $shift->refresh();
        $this->assertTrue($shift->terkunci);
        $this->assertEquals(0, $shift->selisih);

        // UAT #27: Laporan Penjualan Berkala (Harian, Mingguan, Bulanan)
        $this->actingAs($this->owner)->get('/laporan/penjualan?periode=harian')->assertOk()->assertSee('Laporan\/Penjualan', false)->assertSee('113050');
        $this->actingAs($this->owner)->get('/laporan/penjualan?periode=mingguan')->assertOk();
        $this->actingAs($this->owner)->get('/laporan/penjualan?periode=bulanan')->assertOk();

        // UAT #28: Laporan Laba Kotor per barang & analisis stok menipis eksklusif Pemilik
        $this->actingAs($this->owner)
            ->get('/laporan/laba-kotor')
            ->assertOk()
            ->assertSee('Beras 5 kg')
            ->assertSee('Air Mineral 600 ml');
    }

    public function test_actor_pemasok_login_portal_confirmation_and_rbac_isolation(): void
    {
        // Login Pemasok (pemasok1 -> CV Tirta Segar Abadi)
        $this->post('/login', ['username' => 'pemasok1', 'password' => 'password123'])
            ->assertRedirect(route('dashboard.pemasok'));

        // Dapat mengakses Portal Pemasok dan melihat PO / Faktur miliknya
        $this->get('/pemasok/dashboard')
            ->assertOk()
            ->assertSee('Dashboard\/Pemasok', false)
            ->assertSee('CV Tirta Segar Abadi')
            ->assertSee('PO-20261205-0002')
            ->assertSee('FKT-20261205-001');

        // Konfirmasi pengiriman PO oleh Pemasok tercatat ke jejak_perubahan
        $poAktif = PurchaseOrder::where('no_po', 'PO-20261205-0002')->firstOrFail();
        $this->post("/pemasok/po/{$poAktif->id}/konfirmasi", [
            'catatan_pengiriman' => 'Armada berangkat pukul 08:00 WIB, estimasi tiba 10:00 WIB.',
        ])->assertRedirect();

        $this->assertStringContainsString('Armada berangkat', $poAktif->fresh()->catatan);
        $this->assertDatabaseHas('jejak_perubahan', ['aksi' => 'konfirmasi_pengiriman_pemasok']);

        // Proteksi RBAC: Pemasok diblokir dari modul internal toko (403)
        $this->get('/barang')->assertStatus(403);
        $this->get('/pos')->assertStatus(403);
        $this->get('/laporan/laba-kotor')->assertStatus(403);
    }
}
