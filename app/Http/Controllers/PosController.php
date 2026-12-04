<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\JejakPerubahan;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $activeShift = $user->activeShift();
        $barangs = Barang::aktif()->orderBy('nama')->get();

        $recentTransactions = Transaksi::with(['kasir', 'details'])
            ->when($user->isKasir(), fn ($q) => $q->where('kasir_id', $user->id))
            ->orderByDesc('waktu')
            ->limit(10)
            ->get();

        return Inertia::render('Pos/Index', compact('activeShift', 'barangs', 'recentTransactions'));
    }

    public function searchBarang(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $barangs = Barang::aktif()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('kode', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%");
            })
            ->orderBy('nama')
            ->limit(20)
            ->get(['kode', 'nama', 'satuan', 'harga_jual', 'stok']);

        return response()->json($barangs);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $activeShift = $user->activeShift();

        if (! $activeShift) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Anda harus membuka shift terlebih dahulu sebelum melakukan transaksi.'], 422);
            }

            return back()->withErrors(['shift' => 'Anda harus membuka shift terlebih dahulu sebelum melakukan transaksi.']);
        }

        $validated = $request->validate([
            'kunci_idempoten' => ['nullable', 'string', 'max:100'],
            'metode_bayar' => ['required', 'in:tunai,qris,transfer'],
            'nominal_bayar' => ['nullable', 'integer', 'min:0'],
            'no_referensi' => ['nullable', 'string', 'max:100'],
            'diskon_manual' => ['nullable', 'integer', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.kode_barang' => ['required', 'exists:barang,kode'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        // Cek idempotensi (Bukti Kejadian 2 & UAT #23)
        if (! empty($validated['kunci_idempoten'])) {
            $existing = Transaksi::with('details')->where('kunci_idempoten', $validated['kunci_idempoten'])->first();
            if ($existing) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'already_synced',
                        'message' => 'Transaksi sudah tersimpan sebelumnya (idempotent).',
                        'transaksi' => $existing,
                        'struk_url' => route('transaksi.struk', $existing),
                    ], 200);
                }

                return redirect()->route('transaksi.struk', $existing)
                    ->with('info', "Transaksi {$existing->no_transaksi} sudah tersimpan sebelumnya (pencegahan duplikasi).");
            }
        }

        // Validasi metode bayar non-tunai (UAT #21)
        if (in_array($validated['metode_bayar'], ['qris', 'transfer'], true) && empty($validated['no_referensi'])) {
            $msg = 'Nomor referensi / bukti pembayaran wajib diisi untuk metode QRIS atau Transfer Bank.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->withInput()->withErrors(['no_referensi' => $msg]);
        }

        try {
            $transaksi = DB::transaction(function () use ($validated, $user, $activeShift) {
                $subtotal = 0;
                $resolvedItems = [];

                // Gabungkan item dengan kode_barang sama agar pengecekan stok akurat
                $grouped = [];
                foreach ($validated['items'] as $item) {
                    $kode = $item['kode_barang'];
                    $grouped[$kode] = ($grouped[$kode] ?? 0) + (int) $item['jumlah'];
                }

                foreach ($grouped as $kode => $qty) {
                    $barang = Barang::where('kode', $kode)->lockForUpdate()->firstOrFail();

                    if (! $barang->aktif) {
                        throw new \RuntimeException("Barang {$barang->nama} sudah dinonaktifkan dan tidak dapat dijual.");
                    }

                    // Aturan 2 & UAT #17: Transaksi tidak dapat disimpan jika stok barang tidak mencukupi
                    if ($qty > $barang->stok) {
                        throw new \RuntimeException("Jumlah melebihi stok yang tersedia ({$barang->nama}: diminta {$qty}, tersedia {$barang->stok}).");
                    }

                    $subtotal += $barang->harga_jual * $qty;
                    $resolvedItems[] = [
                        'barang' => $barang,
                        'jumlah' => $qty,
                    ];
                }

                // Aturan 3 & UAT #19: Diskon 5% otomatis untuk total belanja di atas Rp100.000
                // Diskon lain hanya dapat diberikan oleh pemilik
                $diskonOtomatis = $subtotal > 100000 ? (int) round($subtotal * 0.05) : 0;
                $diskonManual = 0;
                if ($user->isPemilik() && ! empty($validated['diskon_manual'])) {
                    $diskonManual = (int) $validated['diskon_manual'];
                }
                $diskon = min($subtotal, $diskonOtomatis + $diskonManual);
                $total = $subtotal - $diskon;

                // Aturan 4 & UAT #20: Pembayaran tunai kurang dari total belanja ditolak
                if ($validated['metode_bayar'] === 'tunai') {
                    $nominalBayar = (int) ($validated['nominal_bayar'] ?? 0);
                    if ($nominalBayar < $total) {
                        throw new \RuntimeException('Pembayaran tunai kurang dari total belanja. Total: Rp' . number_format($total, 0, ',', '.') . '.');
                    }
                    $kembalian = $nominalBayar - $total;
                } else {
                    $nominalBayar = $total;
                    $kembalian = 0;
                }

                $waktu = now();
                $transaksi = Transaksi::create([
                    'no_transaksi' => Transaksi::generateNoTransaksi($waktu),
                    'kunci_idempoten' => $validated['kunci_idempoten'] ?? (string) Str::uuid(),
                    'shift_id' => $activeShift->id,
                    'kasir_id' => $user->id,
                    'waktu' => $waktu,
                    'subtotal' => $subtotal,
                    'diskon' => $diskon,
                    'total' => $total,
                    'metode_bayar' => $validated['metode_bayar'],
                    'no_referensi' => $validated['no_referensi'] ?? null,
                    'nominal_bayar' => $nominalBayar,
                    'kembalian' => $kembalian,
                    'status' => 'lunas',
                ]);

                foreach ($resolvedItems as $entry) {
                    /** @var Barang $barang */
                    $barang = $entry['barang'];
                    $qty = $entry['jumlah'];

                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'kode_barang' => $barang->kode,
                        'nama_barang' => $barang->nama,
                        'jumlah' => $qty,
                        'harga_satuan' => $barang->harga_jual,
                        'harga_beli' => $barang->harga_beli,
                    ]);

                    $barang->decrement('stok', $qty);
                }

                return $transaksi->load('details');
            });
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withInput()->withErrors(['pos' => $e->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'created',
                'message' => "Transaksi {$transaksi->no_transaksi} berhasil disimpan.",
                'transaksi' => $transaksi,
                'struk_url' => route('transaksi.struk', $transaksi),
            ], 201);
        }

        return redirect()->route('transaksi.struk', $transaksi)
            ->with('success', "Transaksi {$transaksi->no_transaksi} berhasil disimpan.");
    }

    /**
     * Endpoint Sinkronisasi Offline-to-Online (Desktop PBTG -> Web Pemweb 2)
     * Mencegah duplikasi transaksi dengan pengecekan kunci_idempoten (Bukti Kasus 2 & UAT #23).
     */
    public function syncOffline(Request $request)
    {
        $validated = $request->validate([
            'kunci_idempoten' => ['required', 'string', 'max:100'],
            'no_transaksi' => ['nullable', 'string', 'max:40'],
            'shift_id' => ['required', 'exists:shift,id'],
            'kasir_id' => ['required', 'exists:pengguna,id'],
            'waktu' => ['nullable', 'date'],
            'metode_bayar' => ['required', 'in:tunai,qris,transfer'],
            'nominal_bayar' => ['required', 'integer', 'min:0'],
            'no_referensi' => ['nullable', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.kode_barang' => ['required', 'exists:barang,kode'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        // Pengecekan Idempotency
        $existing = Transaksi::with('details')
            ->where('kunci_idempoten', $validated['kunci_idempoten'])
            ->first();

        if ($existing) {
            return response()->json([
                'status' => 'already_synced',
                'duplicate_prevented' => true,
                'message' => 'Transaksi dengan kunci idempoten ini sudah tersinkronisasi sebelumnya. Duplikasi dicegah.',
                'transaksi' => $existing,
            ], 200);
        }

        try {
            $transaksi = DB::transaction(function () use ($validated) {
                $subtotal = 0;
                $resolvedItems = [];

                foreach ($validated['items'] as $item) {
                    $barang = Barang::where('kode', $item['kode_barang'])->lockForUpdate()->firstOrFail();
                    if ($item['jumlah'] > $barang->stok) {
                        throw new \RuntimeException("Jumlah melebihi stok yang tersedia untuk {$barang->nama}.");
                    }
                    $subtotal += $barang->harga_jual * (int) $item['jumlah'];
                    $resolvedItems[] = ['barang' => $barang, 'jumlah' => (int) $item['jumlah']];
                }

                $diskon = $subtotal > 100000 ? (int) round($subtotal * 0.05) : 0;
                $total = $subtotal - $diskon;

                if ($validated['metode_bayar'] === 'tunai' && $validated['nominal_bayar'] < $total) {
                    throw new \RuntimeException('Pembayaran tunai kurang dari total belanja.');
                }

                $kembalian = $validated['metode_bayar'] === 'tunai' ? ($validated['nominal_bayar'] - $total) : 0;
                $waktu = ! empty($validated['waktu']) ? \Carbon\Carbon::parse($validated['waktu']) : now();

                $noTransaksi = ! empty($validated['no_transaksi']) && ! Transaksi::where('no_transaksi', $validated['no_transaksi'])->exists()
                    ? $validated['no_transaksi']
                    : Transaksi::generateNoTransaksi($waktu);

                $transaksi = Transaksi::create([
                    'no_transaksi' => $noTransaksi,
                    'kunci_idempoten' => $validated['kunci_idempoten'],
                    'shift_id' => $validated['shift_id'],
                    'kasir_id' => $validated['kasir_id'],
                    'waktu' => $waktu,
                    'subtotal' => $subtotal,
                    'diskon' => $diskon,
                    'total' => $total,
                    'metode_bayar' => $validated['metode_bayar'],
                    'no_referensi' => $validated['no_referensi'] ?? null,
                    'nominal_bayar' => $validated['nominal_bayar'],
                    'kembalian' => $kembalian,
                    'status' => 'lunas',
                ]);

                foreach ($resolvedItems as $entry) {
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'kode_barang' => $entry['barang']->kode,
                        'nama_barang' => $entry['barang']->nama,
                        'jumlah' => $entry['jumlah'],
                        'harga_satuan' => $entry['barang']->harga_jual,
                        'harga_beli' => $entry['barang']->harga_beli,
                    ]);
                    $entry['barang']->decrement('stok', $entry['jumlah']);
                }

                return $transaksi->load('details');
            });
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'status' => 'synced',
            'duplicate_prevented' => false,
            'message' => 'Transaksi offline berhasil disinkronkan ke server web.',
            'transaksi' => $transaksi,
        ], 201);
    }

    public function struk(Transaksi $transaksi)
    {
        $transaksi->load(['kasir', 'details', 'shift']);

        return Inertia::render('Pos/Struk', compact('transaksi'));
    }

    /**
     * Aturan 6 & UAT #22: Transaksi lunas bersifat immutable (tidak boleh diubah/dihapus).
     */
    public function immutableBlocked()
    {
        $msg = 'Transaksi yang sudah lunas tidak boleh diubah atau dihapus; koreksi hanya melalui retur.';

        if (request()->expectsJson()) {
            return response()->json(['message' => $msg], 403);
        }

        return back()->withErrors(['immutable' => $msg]);
    }
}
