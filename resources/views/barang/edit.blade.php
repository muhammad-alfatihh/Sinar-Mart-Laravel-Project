@extends('layouts.app')

@section('title', 'Ubah Data Barang')
@section('header', 'Ubah Data Barang & Harga')

@section('content')
<div class="max-w-2xl shadcn-card p-6">
    <div class="mb-5">
        <h2 class="text-base font-semibold text-zinc-950">Edit {{ $barang->nama }}</h2>
        <p class="text-xs text-zinc-500 mt-0.5">Perubahan harga jual hanya berlaku untuk transaksi mendatang tanpa mengubah riwayat lama.</p>
    </div>

    <form method="POST" action="{{ route('barang.update', $barang) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Kode Barang / Barcode *</label>
                <input type="text" name="kode" value="{{ old('kode', $barang->kode) }}" required class="shadcn-input font-mono">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Nama Barang *</label>
                <input type="text" name="nama" value="{{ old('nama', $barang->nama) }}" required class="shadcn-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Kategori *</label>
                <select name="kategori" class="shadcn-input">
                    @foreach(['Sembako', 'Minuman', 'Makanan Ringan', 'Perlengkapan Mandi', 'Kebutuhan Rumah Tangga', 'Umum'] as $kat)
                        <option value="{{ $kat }}" {{ old('kategori', $barang->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Satuan *</label>
                <input type="text" name="satuan" value="{{ old('satuan', $barang->satuan) }}" required class="shadcn-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Harga Beli (Rp) *</label>
                <input type="number" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli) }}" min="0" required class="shadcn-input">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Harga Jual (Rp) *</label>
                <input type="number" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual) }}" min="0" required class="shadcn-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Stok Saat Ini</label>
                <input type="text" value="{{ $barang->stok }} {{ $barang->satuan }}" disabled class="shadcn-input">
                <p class="text-[11px] text-zinc-500">Stok hanya berubah melalui verifikasi penerimaan, transaksi, atau retur.</p>
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Batas Stok Minimum (Aturan 8)</label>
                <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" min="0"
                       {{ auth()->user()->isPemilik() ? '' : 'readonly' }} class="shadcn-input">
            </div>
        </div>

        @if(auth()->user()->isPemilik())
            <div class="p-3 rounded-lg border border-amber-200 bg-amber-50/70">
                <label class="inline-flex items-center gap-2 text-xs text-amber-950 cursor-pointer">
                    <input type="checkbox" name="otorisasi_harga_rendah" value="1" {{ old('otorisasi_harga_rendah') ? 'checked' : '' }} class="rounded border-amber-400">
                    <span><strong>Otorisasi Khusus Pemilik:</strong> Izinkan harga jual lebih rendah dari harga beli.</span>
                </label>
            </div>
        @endif

        <div class="space-y-1.5">
            <label class="block text-xs font-medium text-zinc-900">Alasan Perubahan (opsional)</label>
            <input type="text" name="alasan_perubahan" value="{{ old('alasan_perubahan') }}" placeholder="Contoh: Penyesuaian harga distributor" class="shadcn-input">
        </div>

        <div class="flex items-center gap-2.5 pt-2">
            <button type="submit" class="btn-primary">
                <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
            </button>
            <a href="{{ route('barang.index') }}" class="btn-outline">Kembali</a>
        </div>
    </form>
</div>
@endsection
