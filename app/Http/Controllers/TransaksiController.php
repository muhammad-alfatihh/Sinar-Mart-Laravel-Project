<?php

namespace App\Http\Controllers;

use App\Models\JejakPerubahan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'semua');

        $transaksis = Transaksi::with(['kasir', 'shift', 'details'])
            ->orderByDesc('waktu')
            ->get()
            ->map(function (Transaksi $trx) {
                $trx->terindikasi_duplikat = $trx->isTerindikasiDuplikat();

                return $trx;
            });

        if ($filter === 'duplikat') {
            $transaksis = $transaksis->filter(fn (Transaksi $t) => $t->terindikasi_duplikat || $t->status === 'diduga_duplikat')->values();
        }

        $jumlahTerindikasi = $transaksis->filter(fn (Transaksi $t) => $t->terindikasi_duplikat)->count();

        return Inertia::render('Transaksi/Index', compact('transaksis', 'filter', 'jumlahTerindikasi'));
    }

    /**
     * Tugas 4 & Aturan 6:
     * Transaksi lunas tidak boleh dihapus/diubah rinciannya;
     * Pemilik hanya dapat memberi penandaan status (diduga_duplikat / lunas) dengan alasan wajib yang masuk jejak perubahan.
     */
    public function tandaiStatus(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:lunas,diduga_duplikat'],
            'alasan' => ['required', 'string', 'max:500'],
        ], [
            'alasan.required' => 'Alasan penandaan transaksi wajib diisi agar tercatat di jejak perubahan.',
        ]);

        $statusLama = $transaksi->status;

        $transaksi->update([
            'status' => $validated['status'],
            'catatan_status' => $validated['alasan'],
        ]);

        JejakPerubahan::catat(
            'transaksi',
            'tandai_status_transaksi',
            ['no_transaksi' => $transaksi->no_transaksi, 'status' => $statusLama],
            ['no_transaksi' => $transaksi->no_transaksi, 'status' => $transaksi->status],
            $validated['alasan']
        );

        return back()->with('success', "Status transaksi {$transaksi->no_transaksi} berhasil ditandai sebagai '" . str_replace('_', ' ', $transaksi->status) . "' dan dicatat di Jejak Perubahan.");
    }
}
