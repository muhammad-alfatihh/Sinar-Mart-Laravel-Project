<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPurchaseOrder;
use App\Models\JejakPerubahan;
use App\Models\Pemasok;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with(['pemasok', 'pembuat', 'details.barang'])
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('Po/Index', compact('purchaseOrders'));
    }

    public function create(Request $request)
    {
        $pemasoks = Pemasok::orderBy('nama')->get();
        $barangs = Barang::aktif()->orderBy('nama')->get();
        $stokMenipis = Barang::stokMenipis()->orderBy('stok')->get();
        $preselectedKode = $request->get('kode_barang');

        return Inertia::render('Po/Create', compact('pemasoks', 'barangs', 'stokMenipis', 'preselectedKode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pemasok_id' => ['required', 'exists:pemasok,id'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.kode_barang' => ['required', 'exists:barang,kode'],
            'items.*.jumlah_pesan' => ['required', 'integer', 'min:1'],
        ]);

        $po = DB::transaction(function () use ($validated, $request) {
            $po = PurchaseOrder::create([
                'no_po' => PurchaseOrder::generateNoPo($validated['tanggal']),
                'pemasok_id' => $validated['pemasok_id'],
                'tanggal' => $validated['tanggal'],
                'status' => 'menunggu_penerimaan',
                'catatan' => $validated['catatan'] ?? null,
                'dibuat_oleh' => $request->user()->id,
            ]);

            foreach ($validated['items'] as $item) {
                $barang = Barang::where('kode', $item['kode_barang'])->firstOrFail();
                DetailPurchaseOrder::create([
                    'purchase_order_id' => $po->id,
                    'kode_barang' => $barang->kode,
                    'jumlah_pesan' => $item['jumlah_pesan'],
                    'harga_beli_estimasi' => $barang->harga_beli,
                ]);
            }

            JejakPerubahan::catat(
                'purchase_order',
                'buat_po',
                null,
                ['no_po' => $po->no_po, 'pemasok_id' => $po->pemasok_id, 'status' => $po->status],
                'Pembuatan Purchase Order (PO) ke pemasok.'
            );

            return $po;
        });

        return redirect()->route('po.index')->with('success', "Purchase Order {$po->no_po} berhasil diterbitkan dengan status Menunggu Penerimaan.");
    }
}
