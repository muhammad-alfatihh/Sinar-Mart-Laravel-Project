<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenerimaan;
use App\Models\DetailTransaksi;
use App\Models\JejakPerubahan;
use App\Models\Retur;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class LaporanController extends Controller
{
    /**
     * UAT #27: Laporan Penjualan Berkala (Harian, Mingguan, Bulanan, Semua/Custom)
     */
    public function penjualan(Request $request)
    {
        $periode = $request->get('periode', 'semua');
        $tanggalMulai = $request->get('tanggal_mulai');
        $tanggalSelesai = $request->get('tanggal_selesai');

        $query = Transaksi::with(['kasir', 'details'])
            ->where('status', 'lunas');

        if ($periode === 'harian') {
            $tgl = $tanggalMulai ?: now()->toDateString();
            $query->whereDate('waktu', $tgl);
            $tanggalMulai = $tgl;
            $tanggalSelesai = $tgl;
        } elseif ($periode === 'mingguan') {
            $start = now()->startOfWeek();
            $end = now()->endOfWeek();
            $query->whereBetween('waktu', [$start, $end]);
            $tanggalMulai = $start->toDateString();
            $tanggalSelesai = $end->toDateString();
        } elseif ($periode === 'bulanan') {
            $start = now()->startOfMonth();
            $end = now()->endOfMonth();
            $query->whereBetween('waktu', [$start, $end]);
            $tanggalMulai = $start->toDateString();
            $tanggalSelesai = $end->toDateString();
        } elseif ($periode === 'custom' && $tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('waktu', [
                Carbon::parse($tanggalMulai)->startOfDay(),
                Carbon::parse($tanggalSelesai)->endOfDay(),
            ]);
        }

        $transaksis = $query->orderByDesc('waktu')->get();
        $transaksiIds = $transaksis->pluck('id');

        $totalOmzet = $transaksis->sum('total');
        $totalSubtotal = $transaksis->sum('subtotal');
        $totalDiskon = $transaksis->sum('diskon');
        $jumlahTransaksi = $transaksis->count();

        $rekapMetode = [
            'tunai' => [
                'jumlah' => $transaksis->where('metode_bayar', 'tunai')->count(),
                'total' => $transaksis->where('metode_bayar', 'tunai')->sum('total'),
            ],
            'qris' => [
                'jumlah' => $transaksis->where('metode_bayar', 'qris')->count(),
                'total' => $transaksis->where('metode_bayar', 'qris')->sum('total'),
            ],
            'transfer' => [
                'jumlah' => $transaksis->where('metode_bayar', 'transfer')->count(),
                'total' => $transaksis->where('metode_bayar', 'transfer')->sum('total'),
            ],
        ];

        $produkTerlaris = DetailTransaksi::whereIn('transaksi_id', $transaksiIds)
            ->select(
                'kode_barang',
                'nama_barang',
                DB::raw('SUM(jumlah) as total_qty'),
                DB::raw('SUM(jumlah * harga_satuan) as total_omzet')
            )
            ->groupBy('kode_barang', 'nama_barang')
            ->orderByDesc('total_qty')
            ->get();

        return Inertia::render('Laporan/Penjualan', compact(
            'periode',
            'tanggalMulai',
            'tanggalSelesai',
            'transaksis',
            'totalOmzet',
            'totalSubtotal',
            'totalDiskon',
            'jumlahTransaksi',
            'rekapMetode',
            'produkTerlaris'
        ));
    }

    /**
     * UAT #28: Laporan Laba Kotor per Barang & Analisis Stok Menipis (Eksklusif Pemilik)
     */
    public function labaKotor()
    {
        $labaPerBarang = DetailTransaksi::join('transaksi', 'transaksi.id', '=', 'detail_transaksi.transaksi_id')
            ->where('transaksi.status', 'lunas')
            ->select(
                'detail_transaksi.kode_barang',
                'detail_transaksi.nama_barang',
                DB::raw('SUM(detail_transaksi.jumlah) as total_qty'),
                DB::raw('SUM(detail_transaksi.jumlah * detail_transaksi.harga_beli) as total_hpp'),
                DB::raw('SUM(detail_transaksi.jumlah * detail_transaksi.harga_satuan) as total_penjualan'),
                DB::raw('SUM((detail_transaksi.harga_satuan - detail_transaksi.harga_beli) * detail_transaksi.jumlah) as laba_kotor')
            )
            ->groupBy('detail_transaksi.kode_barang', 'detail_transaksi.nama_barang')
            ->orderByDesc('laba_kotor')
            ->get();

        $totalPenjualan = $labaPerBarang->sum('total_penjualan');
        $totalHpp = $labaPerBarang->sum('total_hpp');
        $totalLabaKotor = $labaPerBarang->sum('laba_kotor');

        // Kerugian dari retur barang rusak/tidak layak jual yang disetujui
        $kerugianRetur = Retur::where('status', 'disetujui')
            ->where('layak_jual', false)
            ->sum('nilai_retur');

        // Kerugian / klaim barang rusak dari penerimaan yang disetujui
        $kerugianPenerimaan = (int) DetailPenerimaan::join('penerimaan', 'penerimaan.id', '=', 'detail_penerimaan.penerimaan_id')
            ->where('penerimaan.status_verifikasi', 'disetujui')
            ->where('detail_penerimaan.jumlah_rusak', '>', 0)
            ->selectRaw('COALESCE(SUM(detail_penerimaan.jumlah_rusak * detail_penerimaan.harga_beli), 0) as total')
            ->value('total');

        $stokMenipis = Barang::stokMenipis()->orderBy('stok')->get();

        return Inertia::render('Laporan/LabaKotor', compact(
            'labaPerBarang',
            'totalPenjualan',
            'totalHpp',
            'totalLabaKotor',
            'kerugianRetur',
            'kerugianPenerimaan',
            'stokMenipis'
        ));
    }

    public function jejakPerubahan()
    {
        $logs = JejakPerubahan::with('pengguna')
            ->orderByDesc('waktu')
            ->limit(100)
            ->get();

        return Inertia::render('Laporan/JejakPerubahan', compact('logs'));
    }
}
