<?php

namespace App\Http\Controllers;

use App\Models\JejakPerubahan;
use App\Models\Penerimaan;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PemasokPortalController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $pemasokId = $user->pemasok_id;

        $purchaseOrders = PurchaseOrder::with(['pemasok', 'pembuat', 'details.barang'])
            ->when($pemasokId, fn ($q) => $q->where('pemasok_id', $pemasokId))
            ->orderByDesc('created_at')
            ->get();

        $penerimaans = Penerimaan::with(['pemasok', 'pembuat', 'verifikator', 'details.barang', 'purchaseOrder'])
            ->when($pemasokId, fn ($q) => $q->where('pemasok_id', $pemasokId))
            ->orderByDesc('created_at')
            ->get();

        $poMenunggu = $purchaseOrders->where('status', 'menunggu_penerimaan')->count();
        $totalTagihanUtang = $penerimaans->where('status_bayar', 'utang_dagang')->sum('total_nilai');
        $totalBarangRusak = $penerimaans->sum(fn ($p) => $p->details->sum('jumlah_rusak'));

        return Inertia::render('Dashboard/Pemasok', [
            'pemasok' => $user->pemasok,
            'purchaseOrders' => $purchaseOrders,
            'penerimaans' => $penerimaans,
            'stats' => [
                'total_po' => $purchaseOrders->count(),
                'po_menunggu' => $poMenunggu,
                'total_tagihan_utang' => $totalTagihanUtang,
                'total_barang_rusak' => $totalBarangRusak,
            ],
        ]);
    }

    public function konfirmasiPengiriman(Request $request, PurchaseOrder $purchaseOrder)
    {
        $user = $request->user();

        if ($user->isPemasok() && $purchaseOrder->pemasok_id !== $user->pemasok_id) {
            return Inertia::render('Errors/Forbidden', [
                'message' => 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini',
            ])->toResponse($request)->setStatusCode(403);
        }

        $validated = $request->validate([
            'catatan_pengiriman' => ['required', 'string', 'max:300'],
        ], [
            'catatan_pengiriman.required' => 'Catatan pengiriman (mis. estimasi tiba / no resi) wajib diisi.',
        ]);

        $lama = $purchaseOrder->catatan;
        $catatanBaru = trim(($lama ? $lama . ' | ' : '') . '[Info Pemasok: ' . $validated['catatan_pengiriman'] . ']');

        $purchaseOrder->update(['catatan' => $catatanBaru]);

        JejakPerubahan::catat(
            'purchase_order',
            'konfirmasi_pengiriman_pemasok',
            ['no_po' => $purchaseOrder->no_po, 'catatan' => $lama],
            ['no_po' => $purchaseOrder->no_po, 'catatan' => $catatanBaru],
            $validated['catatan_pengiriman']
        );

        return back()->with('success', "Konfirmasi pengiriman untuk {$purchaseOrder->no_po} berhasil dikirim ke Admin Gudang.");
    }
}
