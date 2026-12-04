<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\JejakPerubahan;
use App\Models\Retur;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReturController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $status = $request->get('status');

        $query = Retur::with(['transaksi.kasir', 'barang', 'pengaju', 'penyetuju'])
            ->orderByDesc('created_at');

        if ($status && in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        $returs = $query->get();

        // Daftar transaksi terbaru untuk kemudahan memilih saat pengajuan retur
        $transaksiList = Transaksi::with('details')
            ->where('status', 'lunas')
            ->orderByDesc('waktu')
            ->limit(30)
            ->get();

        return Inertia::render('Retur/Index', compact('returs', 'transaksiList', 'status'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_transaksi' => ['required', 'string'],
            'kode_barang' => ['required', 'exists:barang,kode'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'alasan' => ['required', 'string', 'max:500'],
            'tindakan' => ['required', 'in:refund,tukar_barang'],
            'layak_jual' => ['required', 'boolean'],
        ], [
            'no_transaksi.required' => 'Nomor transaksi (struk) wajib disertakan untuk mengajukan retur.',
        ]);

        // Aturan 7 & UAT #24: Wajib menyertakan nomor transaksi sah
        $transaksi = Transaksi::with('details')
            ->where('no_transaksi', trim($validated['no_transaksi']))
            ->first();

        if (! $transaksi) {
            return back()
                ->withInput()
                ->withErrors(['no_transaksi' => 'Nomor transaksi / struk tidak ditemukan di sistem.']);
        }

        // Aturan 7 & UAT #24: Retur maksimal 2 hari setelah pembelian
        $selisihHari = $transaksi->waktu->copy()->startOfDay()->diffInDays(now()->startOfDay(), false);
        if ($selisihHari > 2) {
            return back()
                ->withInput()
                ->withErrors([
                    'no_transaksi' => "Retur ditolak: transaksi {$transaksi->no_transaksi} sudah melewati batas maksimal 2 hari setelah pembelian ({$selisihHari} hari).",
                ]);
        }

        // Cek apakah barang ada di detail transaksi
        $detail = $transaksi->details->firstWhere('kode_barang', $validated['kode_barang']);
        if (! $detail) {
            return back()
                ->withInput()
                ->withErrors(['kode_barang' => 'Barang yang dipilih tidak terdapat pada struk transaksi tersebut.']);
        }

        $sudahDiretur = Retur::where('transaksi_id', $transaksi->id)
            ->where('kode_barang', $validated['kode_barang'])
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->sum('jumlah');

        if (($sudahDiretur + (int) $validated['jumlah']) > $detail->jumlah) {
            return back()
                ->withInput()
                ->withErrors(['jumlah' => "Jumlah retur melebihi jumlah pembelian pada struk (dibeli: {$detail->jumlah}, sudah diajukan/diretur: {$sudahDiretur})."]);
        }

        $retur = Retur::create([
            'no_retur' => Retur::generateNoRetur(),
            'transaksi_id' => $transaksi->id,
            'kode_barang' => $validated['kode_barang'],
            'jumlah' => (int) $validated['jumlah'],
            'alasan' => $validated['alasan'],
            'tindakan' => $validated['tindakan'],
            'layak_jual' => $request->boolean('layak_jual'),
            'nilai_retur' => $detail->harga_satuan * (int) $validated['jumlah'],
            'status' => 'menunggu',
            'diajukan_oleh' => $request->user()->id,
        ]);

        JejakPerubahan::catat(
            'retur',
            'ajukan_retur',
            null,
            [
                'no_retur' => $retur->no_retur,
                'no_transaksi' => $transaksi->no_transaksi,
                'kode_barang' => $retur->kode_barang,
                'jumlah' => $retur->jumlah,
                'layak_jual' => $retur->layak_jual,
            ],
            $retur->alasan
        );

        return redirect()->route('retur.index')
            ->with('success', "Pengajuan retur {$retur->no_retur} berhasil dikirim ke antrean persetujuan Pemilik.");
    }

    public function verifikasi(Request $request, Retur $retur)
    {
        if ($retur->status !== 'menunggu') {
            return back()->withErrors(['retur' => 'Retur ini sudah diproses sebelumnya.']);
        }

        $validated = $request->validate([
            'keputusan' => ['required', 'in:disetujui,ditolak'],
            'catatan_pemilik' => ['required', 'string', 'max:500'],
        ], [
            'catatan_pemilik.required' => 'Alasan / catatan persetujuan pemilik wajib diisi.',
        ]);

        DB::transaction(function () use ($retur, $validated, $request) {
            $stokInfo = null;

            if ($validated['keputusan'] === 'disetujui') {
                $barang = Barang::where('kode', $retur->kode_barang)->lockForUpdate()->firstOrFail();
                $stokLama = $barang->stok;

                // Bukti Kasus 4 & UAT #25:
                // Barang layak jual masuk kembali ke stok; barang rusak/tidak layak jual TIDAK menambah stok dan dicatat sebagai kerugian.
                if ($retur->layak_jual) {
                    $barang->increment('stok', $retur->jumlah);
                    $stokInfo = [
                        'kode_barang' => $barang->kode,
                        'stok_lama' => $stokLama,
                        'stok_baru' => $stokLama + $retur->jumlah,
                        'keterangan' => 'Barang layak jual dikembalikan ke stok.',
                    ];
                } else {
                    $stokInfo = [
                        'kode_barang' => $barang->kode,
                        'stok_lama' => $stokLama,
                        'stok_baru' => $stokLama,
                        'nilai_kerugian' => $retur->nilai_retur,
                        'keterangan' => 'Barang tidak layak jual/rusak TIDAK ditambahkan ke stok dan dicatat sebagai kerugian.',
                    ];
                }
            }

            $retur->update([
                'status' => $validated['keputusan'],
                'disetujui_oleh' => $request->user()->id,
                'catatan_pemilik' => $validated['catatan_pemilik'],
            ]);

            JejakPerubahan::catat(
                'retur',
                'verifikasi_retur_' . $validated['keputusan'],
                ['no_retur' => $retur->no_retur, 'status' => 'menunggu'],
                [
                    'no_retur' => $retur->no_retur,
                    'status' => $validated['keputusan'],
                    'stok_info' => $stokInfo,
                ],
                $validated['catatan_pemilik']
            );
        });

        $msg = $validated['keputusan'] === 'disetujui'
            ? ($retur->layak_jual
                ? "Retur {$retur->no_retur} disetujui. Stok barang layak jual telah ditambahkan kembali."
                : "Retur {$retur->no_retur} disetujui. Barang rusak/tidak layak jual TIDAK menambah stok dan dicatat sebagai kerugian.")
            : "Retur {$retur->no_retur} ditolak.";

        return redirect()->route('retur.index')->with('success', $msg);
    }
}
