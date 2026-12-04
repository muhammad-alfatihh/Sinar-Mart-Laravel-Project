<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\JejakPerubahan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $filter = $request->get('filter', 'semua');
        if ($filter === 'aktif') {
            $query->where('aktif', true);
        } elseif ($filter === 'nonaktif') {
            $query->where('aktif', false);
        } elseif ($filter === 'menipis') {
            $query->stokMenipis();
        }

        $barangs = $query->orderBy('kode')->get();
        $jumlahMenipis = Barang::stokMenipis()->count();

        return Inertia::render('Barang/Index', [
            'barangs' => $barangs,
            'filter' => $filter,
            'search' => $request->get('q', ''),
            'jumlahMenipis' => $jumlahMenipis,
        ]);
    }

    public function stokMenipis()
    {
        $barangs = Barang::stokMenipis()->orderBy('stok')->get();

        return Inertia::render('Barang/StokMenipis', compact('barangs'));
    }

    public function create()
    {
        return Inertia::render('Barang/Create');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:barang,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'satuan' => ['required', 'string', 'max:40'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['nullable', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['nullable', 'integer', 'min:0'],
            'otorisasi_harga_rendah' => ['nullable', 'boolean'],
        ], [
            'kode.unique' => 'Kode barcode sudah digunakan',
            'kode.required' => 'Kode barang / barcode wajib diisi.',
        ]);

        // Jika harga_jual tidak diisi oleh admin gudang, default sama dengan harga_beli sampai pemilik menetapkan
        $hargaJual = $validated['harga_jual'] ?? $validated['harga_beli'];

        // Aturan 1: harga jual tidak boleh lebih rendah dari harga beli kecuali disetujui pemilik
        if ($hargaJual < $validated['harga_beli']) {
            if (! $user->isPemilik() || ! $request->boolean('otorisasi_harga_rendah')) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'harga_jual' => 'Harga jual tidak boleh lebih rendah dari harga beli tanpa otorisasi khusus Pemilik.',
                    ]);
            }
        }

        $stokMinimum = $user->isPemilik() ? ($validated['stok_minimum'] ?? 0) : ($validated['stok_minimum'] ?? 0);

        $barang = Barang::create([
            'kode' => trim($validated['kode']),
            'nama' => trim($validated['nama']),
            'kategori' => trim($validated['kategori']),
            'satuan' => trim($validated['satuan']),
            'harga_beli' => $validated['harga_beli'],
            'harga_jual' => $hargaJual,
            'stok' => $validated['stok'],
            'stok_minimum' => $stokMinimum,
            'aktif' => true,
        ]);

        JejakPerubahan::catat(
            'barang',
            'tambah_barang',
            null,
            $barang->toArray(),
            'Pendaftaran barang baru ke katalog produk.'
        );

        return redirect()->route('barang.index')->with('success', "Barang {$barang->nama} ({$barang->kode}) berhasil ditambahkan.");
    }

    public function edit(Barang $barang)
    {
        return Inertia::render('Barang/Edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $user = $request->user();

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('barang', 'kode')->ignore($barang->id)],
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'satuan' => ['required', 'string', 'max:40'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['nullable', 'integer', 'min:0'],
            'otorisasi_harga_rendah' => ['nullable', 'boolean'],
            'alasan_perubahan' => ['nullable', 'string', 'max:255'],
        ], [
            'kode.unique' => 'Kode barcode sudah digunakan',
        ]);

        // Aturan 1: harga jual tidak boleh lebih rendah dari harga beli kecuali disetujui pemilik
        if ($validated['harga_jual'] < $validated['harga_beli']) {
            if (! $user->isPemilik() || ! $request->boolean('otorisasi_harga_rendah')) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'harga_jual' => 'Harga jual tidak boleh lebih rendah dari harga beli tanpa otorisasi khusus Pemilik.',
                    ]);
            }
        }

        $lama = $barang->only(['kode', 'nama', 'kategori', 'satuan', 'harga_beli', 'harga_jual', 'stok_minimum']);

        $updateData = [
            'kode' => trim($validated['kode']),
            'nama' => trim($validated['nama']),
            'kategori' => trim($validated['kategori']),
            'satuan' => trim($validated['satuan']),
            'harga_beli' => $validated['harga_beli'],
            'harga_jual' => $validated['harga_jual'],
        ];

        // Aturan 8: Stok minimum ditentukan pemilik
        if ($user->isPemilik() && isset($validated['stok_minimum'])) {
            $updateData['stok_minimum'] = $validated['stok_minimum'];
        }

        $barang->update($updateData);

        JejakPerubahan::catat(
            'barang',
            'ubah_barang',
            $lama,
            $barang->only(['kode', 'nama', 'kategori', 'satuan', 'harga_beli', 'harga_jual', 'stok_minimum']),
            ! empty($validated['alasan_perubahan']) ? $validated['alasan_perubahan'] : 'Pembaruan data barang / harga.'
        );

        return redirect()->route('barang.index')->with('success', "Data barang {$barang->nama} berhasil diperbarui. Riwayat transaksi lama tetap utuh.");
    }

    public function toggleStatus(Request $request, Barang $barang)
    {
        $statusLama = $barang->aktif;
        $barang->update(['aktif' => ! $statusLama]);

        $aksi = $barang->aktif ? 'aktifkan_barang' : 'nonaktifkan_barang';
        JejakPerubahan::catat(
            'barang',
            $aksi,
            ['kode' => $barang->kode, 'aktif' => $statusLama],
            ['kode' => $barang->kode, 'aktif' => $barang->aktif],
            $request->input('alasan', $barang->aktif ? 'Mengaktifkan kembali barang.' : 'Menonaktifkan barang (soft-deactivate, tidak dihapus).')
        );

        $pesan = $barang->aktif
            ? "Barang {$barang->nama} berhasil diaktifkan kembali."
            : "Barang {$barang->nama} berhasil dinonaktifkan (tidak tampil di kasir, riwayat transaksi tetap utuh).";

        return redirect()->route('barang.index')->with('success', $pesan);
    }
}
