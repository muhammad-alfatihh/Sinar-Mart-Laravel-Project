<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenerimaan;
use App\Models\JejakPerubahan;
use App\Models\Pemasok;
use App\Models\Penerimaan;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PenerimaanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $query = Penerimaan::with(['pemasok', 'pembuat', 'verifikator', 'details.barang', 'purchaseOrder'])
            ->orderByDesc('created_at');

        if ($status && in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status_verifikasi', $status);
        }

        $penerimaans = $query->get();
        $utangDagang = Penerimaan::with('pemasok')
            ->where('status_bayar', 'utang_dagang')
            ->orderBy('jatuh_tempo')
            ->get();

        return Inertia::render('Penerimaan/Index', compact('penerimaans', 'utangDagang', 'status'));
    }

    public function create(Request $request)
    {
        $pemasoks = Pemasok::orderBy('nama')->get();
        $barangs = Barang::aktif()->orderBy('nama')->get();
        $pos = PurchaseOrder::with(['pemasok', 'details.barang'])
            ->where('status', 'menunggu_penerimaan')
            ->orderByDesc('created_at')
            ->get();
        $selectedPoId = $request->get('po_id');

        return Inertia::render('Penerimaan/Create', compact('pemasoks', 'barangs', 'pos', 'selectedPoId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_faktur' => ['required', 'string', 'max:60', 'unique:penerimaan,no_faktur'],
            'purchase_order_id' => ['nullable', 'exists:purchase_order,id'],
            'pemasok_id' => ['required', 'exists:pemasok,id'],
            'tanggal' => ['required', 'date'],
            'status_bayar' => ['required', 'in:tunai,utang_dagang'],
            'jatuh_tempo' => ['nullable', 'required_if:status_bayar,utang_dagang', 'date', 'after_or_equal:tanggal'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.kode_barang' => ['required', 'exists:barang,kode'],
            'items.*.jumlah_faktur' => ['required', 'integer', 'min:1'],
            'items.*.jumlah_baik' => ['required', 'integer', 'min:0'],
            'items.*.jumlah_rusak' => ['required', 'integer', 'min:0'],
            'items.*.catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'no_faktur.unique' => 'Nomor faktur sudah tercatat sebelumnya.',
            'jatuh_tempo.required_if' => 'Tanggal jatuh tempo wajib diisi untuk pembayaran Utang Dagang.',
        ]);

        // Validasi jumlah_baik + jumlah_rusak == jumlah_faktur
        foreach ($validated['items'] as $idx => $item) {
            if (((int) $item['jumlah_baik'] + (int) $item['jumlah_rusak']) !== (int) $item['jumlah_faktur']) {
                return back()
                    ->withInput()
                    ->withErrors([
                        "items.{$idx}.jumlah_faktur" => 'Jumlah baik + jumlah rusak harus sama dengan jumlah faktur.',
                    ]);
            }
        }

        $penerimaan = DB::transaction(function () use ($validated, $request) {
            $totalNilai = 0;

            $penerimaan = Penerimaan::create([
                'no_faktur' => trim($validated['no_faktur']),
                'purchase_order_id' => $validated['purchase_order_id'] ?? null,
                'pemasok_id' => $validated['pemasok_id'],
                'tanggal' => $validated['tanggal'],
                'status_verifikasi' => 'menunggu', // Belum menambah stok jual sampai diverifikasi Pemilik!
                'status_bayar' => $validated['status_bayar'],
                'jatuh_tempo' => $validated['status_bayar'] === 'utang_dagang' ? $validated['jatuh_tempo'] : null,
                'total_nilai' => 0,
                'dibuat_oleh' => $request->user()->id,
            ]);

            foreach ($validated['items'] as $item) {
                $barang = Barang::where('kode', $item['kode_barang'])->firstOrFail();
                $subtotal = $barang->harga_beli * (int) $item['jumlah_faktur'];
                $totalNilai += $subtotal;

                DetailPenerimaan::create([
                    'penerimaan_id' => $penerimaan->id,
                    'kode_barang' => $barang->kode,
                    'jumlah_faktur' => (int) $item['jumlah_faktur'],
                    'jumlah_baik' => (int) $item['jumlah_baik'],
                    'jumlah_rusak' => (int) $item['jumlah_rusak'],
                    'harga_beli' => $barang->harga_beli,
                    'catatan' => $item['catatan'] ?? null,
                ]);
            }

            $penerimaan->update(['total_nilai' => $totalNilai]);

            if (! empty($validated['purchase_order_id'])) {
                PurchaseOrder::where('id', $validated['purchase_order_id'])
                    ->update(['status' => 'diterima']);
            }

            JejakPerubahan::catat(
                'penerimaan',
                'catat_penerimaan',
                null,
                [
                    'no_faktur' => $penerimaan->no_faktur,
                    'status_verifikasi' => 'menunggu',
                    'status_bayar' => $penerimaan->status_bayar,
                    'jatuh_tempo' => $penerimaan->jatuh_tempo?->format('Y-m-d'),
                ],
                'Pencatatan penerimaan barang oleh Admin Gudang (menunggu verifikasi pemilik; stok belum bertambah).'
            );

            return $penerimaan;
        });

        return redirect()->route('penerimaan.show', $penerimaan)
            ->with('success', "Penerimaan faktur {$penerimaan->no_faktur} berhasil dicatat dengan status Menunggu Verifikasi Pemilik. Stok belum diperbarui.");
    }

    public function show(Penerimaan $penerimaan)
    {
        $penerimaan->load(['pemasok', 'pembuat', 'verifikator', 'details.barang', 'purchaseOrder']);

        return Inertia::render('Penerimaan/Show', compact('penerimaan'));
    }

    public function verifikasi(Request $request, Penerimaan $penerimaan)
    {
        if ($penerimaan->status_verifikasi !== 'menunggu') {
            return back()->withErrors(['status' => 'Penerimaan ini sudah diverifikasi sebelumnya.']);
        }

        $validated = $request->validate([
            'keputusan' => ['required', 'in:disetujui,ditolak'],
            'tindak_lanjut_rusak' => ['nullable', 'in:klaim_retur_pemasok,kerugian'],
            'catatan_verifikasi' => ['required', 'string', 'max:500'],
        ], [
            'catatan_verifikasi.required' => 'Alasan / catatan verifikasi wajib diisi.',
        ]);

        DB::transaction(function () use ($penerimaan, $validated, $request) {
            $penerimaan->load('details.barang');
            $ringkasanStok = [];

            if ($validated['keputusan'] === 'disetujui') {
                foreach ($penerimaan->details as $detail) {
                    $barang = $detail->barang;
                    $stokLama = $barang->stok;

                    // Hanya jumlah_baik yang ditambahkan ke stok jual!
                    $barang->increment('stok', $detail->jumlah_baik);
                    $stokBaru = $stokLama + $detail->jumlah_baik;

                    if ($detail->jumlah_rusak > 0) {
                        $detail->update([
                            'tindak_lanjut_rusak' => $validated['tindak_lanjut_rusak'] ?? 'klaim_retur_pemasok',
                        ]);
                    }

                    $ringkasanStok[] = [
                        'kode_barang' => $barang->kode,
                        'stok_lama' => $stokLama,
                        'stok_baru' => $stokBaru,
                        'jumlah_baik_ditambah' => $detail->jumlah_baik,
                        'jumlah_rusak_dicatat' => $detail->jumlah_rusak,
                        'tindak_lanjut_rusak' => $detail->tindak_lanjut_rusak,
                        'nilai_kerugian_rusak' => $detail->jumlah_rusak * $detail->harga_beli,
                    ];
                }
            }

            $penerimaan->update([
                'status_verifikasi' => $validated['keputusan'],
                'diverifikasi_oleh' => $request->user()->id,
                'catatan_verifikasi' => $validated['catatan_verifikasi'],
            ]);

            JejakPerubahan::catat(
                'penerimaan',
                'verifikasi_' . $validated['keputusan'],
                ['no_faktur' => $penerimaan->no_faktur, 'status_verifikasi' => 'menunggu'],
                [
                    'no_faktur' => $penerimaan->no_faktur,
                    'status_verifikasi' => $validated['keputusan'],
                    'perubahan_stok' => $ringkasanStok,
                ],
                $validated['catatan_verifikasi']
            );
        });

        $msg = $validated['keputusan'] === 'disetujui'
            ? "Penerimaan {$penerimaan->no_faktur} disetujui. Stok barang bertambah sebesar jumlah baik saja, barang rusak dicatat terpisah."
            : "Penerimaan {$penerimaan->no_faktur} ditolak. Stok tidak berubah.";

        return redirect()->route('penerimaan.show', $penerimaan)->with('success', $msg);
    }
}
