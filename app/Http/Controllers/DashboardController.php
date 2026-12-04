<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Penerimaan;
use App\Models\PurchaseOrder;
use App\Models\Retur;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function pemilik()
    {
        $today = now()->toDateString();

        $penjualanHariIni = Transaksi::where('status', 'lunas')
            ->whereDate('waktu', $today)
            ->sum('total');

        $transaksiHariIni = Transaksi::where('status', 'lunas')
            ->whereDate('waktu', $today)
            ->count();

        $totalPenjualan = Transaksi::where('status', 'lunas')->sum('total');
        $totalTransaksi = Transaksi::where('status', 'lunas')->count();

        // Laba kotor dari seluruh transaksi valid (lunas)
        $labaKotor = (int) DetailTransaksi::join('transaksi', 'transaksi.id', '=', 'detail_transaksi.transaksi_id')
            ->where('transaksi.status', 'lunas')
            ->selectRaw('COALESCE(SUM((detail_transaksi.harga_satuan - detail_transaksi.harga_beli) * detail_transaksi.jumlah), 0) as total_laba')
            ->value('total_laba');

        // Barang terlaris (Top 5)
        $barangTerlaris = DetailTransaksi::join('transaksi', 'transaksi.id', '=', 'detail_transaksi.transaksi_id')
            ->where('transaksi.status', 'lunas')
            ->select(
                'detail_transaksi.kode_barang',
                'detail_transaksi.nama_barang',
                DB::raw('SUM(detail_transaksi.jumlah) as total_terjual'),
                DB::raw('SUM(detail_transaksi.jumlah * detail_transaksi.harga_satuan) as total_omzet'),
                DB::raw('SUM((detail_transaksi.harga_satuan - detail_transaksi.harga_beli) * detail_transaksi.jumlah) as total_laba')
            )
            ->groupBy('detail_transaksi.kode_barang', 'detail_transaksi.nama_barang')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        $stokMenipis = Barang::stokMenipis()->orderBy('stok')->get();
        $penerimaanMenunggu = Penerimaan::with(['pemasok', 'details.barang'])
            ->where('status_verifikasi', 'menunggu')
            ->orderByDesc('created_at')
            ->get();
        $returMenunggu = Retur::with(['transaksi', 'barang'])
            ->where('status', 'menunggu')
            ->orderByDesc('created_at')
            ->get();

        // Hitung transaksi terindikasi duplikat
        $allTrx = Transaksi::with('details')->get();
        $jumlahDidugaDuplikat = $allTrx->filter(fn (Transaksi $t) => $t->isTerindikasiDuplikat())->count();

        $shiftSelisih = Shift::with('kasir')
            ->where('terkunci', true)
            ->where(function ($q) {
                $q->where('selisih', '!=', 0)->orWhereNotNull('catatan_klarifikasi');
            })
            ->orderByDesc('waktu_tutup')
            ->limit(5)
            ->get();

        // Komposisi metode bayar untuk chart
        $metodeBayar = Transaksi::where('status', 'lunas')
            ->select('metode_bayar', DB::raw('SUM(total) as total_omzet'), DB::raw('COUNT(*) as jumlah'))
            ->groupBy('metode_bayar')
            ->get()
            ->keyBy('metode_bayar');

        return Inertia::render('Dashboard/Pemilik', compact(
            'penjualanHariIni',
            'transaksiHariIni',
            'totalPenjualan',
            'totalTransaksi',
            'labaKotor',
            'barangTerlaris',
            'stokMenipis',
            'penerimaanMenunggu',
            'returMenunggu',
            'jumlahDidugaDuplikat',
            'shiftSelisih',
            'metodeBayar'
        ));
    }

    public function gudang()
    {
        $totalBarangAktif = Barang::aktif()->count();
        $totalBarangNonaktif = Barang::where('aktif', false)->count();
        $stokMenipis = Barang::stokMenipis()->orderBy('stok')->get();
        $poMenunggu = PurchaseOrder::with(['pemasok', 'details'])
            ->where('status', 'menunggu_penerimaan')
            ->orderByDesc('created_at')
            ->get();
        $penerimaanMenunggu = Penerimaan::with(['pemasok', 'details.barang'])
            ->where('status_verifikasi', 'menunggu')
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('Dashboard/Gudang', compact(
            'totalBarangAktif',
            'totalBarangNonaktif',
            'stokMenipis',
            'poMenunggu',
            'penerimaanMenunggu'
        ));
    }

    public function kasir(Request $request)
    {
        $user = $request->user();
        $activeShift = $user->activeShift();
        $activeRingkasan = $activeShift ? $activeShift->ringkasan() : null;

        $transaksiTerakhir = Transaksi::with('details')
            ->where('kasir_id', $user->id)
            ->orderByDesc('waktu')
            ->limit(10)
            ->get();

        $returTerakhir = Retur::with(['transaksi', 'barang'])
            ->where('diajukan_oleh', $user->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return Inertia::render('Dashboard/Kasir', compact(
            'activeShift',
            'activeRingkasan',
            'transaksiTerakhir',
            'returTerakhir'
        ));
    }
}
