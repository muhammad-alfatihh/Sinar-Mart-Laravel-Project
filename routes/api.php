<?php

use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;

// Endpoint Sinkronisasi Offline-to-Online Desktop PBTG -> Website Pemweb 2 (Bukti Kasus 2 & UAT #23)
Route::post('/transaksi/sync', [PosController::class, 'syncOffline'])->name('api.transaksi.sync');
