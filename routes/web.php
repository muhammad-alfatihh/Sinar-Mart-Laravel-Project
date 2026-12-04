<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PemasokPortalController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Redirect root to login or dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->peran) {
            'pemilik' => redirect()->route('dashboard.pemilik'),
            'admin_gudang' => redirect()->route('dashboard.gudang'),
            'kasir' => redirect()->route('dashboard.kasir'),
            'pemasok' => redirect()->route('dashboard.pemasok'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
});

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =========================================================================
// DASHBOARD PER PERAN
// =========================================================================
Route::middleware(['auth', 'role:pemilik'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pemilik'])->name('dashboard.pemilik');
});

Route::middleware(['auth', 'role:admin_gudang,pemilik'])->group(function () {
    Route::get('/gudang/dashboard', [DashboardController::class, 'gudang'])->name('dashboard.gudang');
});

Route::middleware(['auth', 'role:kasir,pemilik'])->group(function () {
    Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])->name('dashboard.kasir');
});

Route::middleware(['auth', 'role:pemasok,pemilik'])->group(function () {
    Route::get('/pemasok/dashboard', [PemasokPortalController::class, 'dashboard'])->name('dashboard.pemasok');
    Route::post('/pemasok/po/{purchaseOrder}/konfirmasi', [PemasokPortalController::class, 'konfirmasiPengiriman'])->name('pemasok.po.konfirmasi');
});

// =========================================================================
// P1 & P2: ADMIN GUDANG & PEMILIK (Master Barang, Stok, PO, Penerimaan)
// =========================================================================
Route::middleware(['auth', 'role:admin_gudang,pemilik'])->group(function () {
    // Master Barang (CRUD - Nonaktifkan, bukan hapus)
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/stok-menipis', [BarangController::class, 'stokMenipis'])->name('barang.stok-menipis');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
    Route::patch('/barang/{barang}/toggle-status', [BarangController::class, 'toggleStatus'])->name('barang.toggle-status');

    // Purchase Order (PO)
    Route::get('/po', [PurchaseOrderController::class, 'index'])->name('po.index');
    Route::get('/po/create', [PurchaseOrderController::class, 'create'])->name('po.create');
    Route::post('/po', [PurchaseOrderController::class, 'store'])->name('po.store');

    // Penerimaan Barang (Admin Gudang mencatat -> status menunggu)
    Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
    Route::get('/penerimaan/create', [PenerimaanController::class, 'create'])->name('penerimaan.create');
    Route::post('/penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');
    Route::get('/penerimaan/{penerimaan}', [PenerimaanController::class, 'show'])->name('penerimaan.show');
});

// =========================================================================
// P3, P4, P5, P6: KASIR & PEMILIK (Shift, POS, Struk, Retur)
// =========================================================================
Route::middleware(['auth', 'role:kasir,pemilik'])->group(function () {
    // Shift Kasir
    Route::get('/shift', [ShiftController::class, 'index'])->name('shift.index');
    Route::post('/shift/buka', [ShiftController::class, 'buka'])->name('shift.buka');
    Route::post('/shift/{shift}/tutup', [ShiftController::class, 'tutup'])->name('shift.tutup');

    // POS Penjualan Kasir
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::get('/pos/cari-barang', [PosController::class, 'searchBarang'])->name('pos.search');
    Route::post('/pos/transaksi', [PosController::class, 'store'])->name('pos.store');
    Route::get('/transaksi/{transaksi}/struk', [PosController::class, 'struk'])->name('transaksi.struk');

    // Proteksi Immutability Transaksi Lunas (Aturan 6 & UAT #22)
    Route::match(['put', 'patch', 'delete'], '/transaksi/{transaksi}', [PosController::class, 'immutableBlocked'])
        ->name('transaksi.immutable');

    // Pengajuan Retur Pelanggan (P5)
    Route::get('/retur', [ReturController::class, 'index'])->name('retur.index');
    Route::post('/retur', [ReturController::class, 'store'])->name('retur.store');
});

// =========================================================================
// EKSKLUSIF PEMILIK (Verifikasi Penerimaan, Retur, Duplikat, Laporan, Audit)
// =========================================================================
Route::middleware(['auth', 'role:pemilik'])->group(function () {
    Route::post('/penerimaan/{penerimaan}/verifikasi', [PenerimaanController::class, 'verifikasi'])
        ->name('penerimaan.verifikasi');

    Route::post('/retur/{retur}/verifikasi', [ReturController::class, 'verifikasi'])
        ->name('retur.verifikasi');

    Route::post('/shift/{shift}/klarifikasi', [ShiftController::class, 'klarifikasi'])
        ->name('shift.klarifikasi');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi/{transaksi}/status', [TransaksiController::class, 'tandaiStatus'])
        ->name('transaksi.tandai-status');

    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/laba-kotor', [LaporanController::class, 'labaKotor'])->name('laporan.laba-kotor');
    Route::get('/laporan/jejak-perubahan', [LaporanController::class, 'jejakPerubahan'])->name('laporan.jejak');
});
