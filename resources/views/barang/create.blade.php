@extends('layouts.app')

@section('title', 'Tambah Barang Baru')
@section('header', 'Tambah Barang Baru')

@section('content')
<div class="max-w-2xl shadcn-card p-6">
    <div class="mb-5">
        <h2 class="text-base font-semibold text-zinc-950">Informasi Produk Baru</h2>
        <p class="text-xs text-zinc-500 mt-0.5">Setiap barang wajib memiliki kode barcode unik sesuai Aturan Bisnis 1.</p>
    </div>

    <form method="POST" action="{{ route('barang.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Kode Barang / Barcode *</label>
                <input type="text" name="kode" value="{{ old('kode') }}" required placeholder="Contoh: 8991001 atau B006"
                       class="shadcn-input font-mono">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Nama Barang *</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Biskuit Roma"
                       class="shadcn-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Kategori *</label>
                <select name="kategori" class="shadcn-input">
                    @foreach(['Sembako', 'Minuman', 'Makanan Ringan', 'Perlengkapan Mandi', 'Kebutuhan Rumah Tangga', 'Umum'] as $kat)
                        <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Satuan *</label>
                <input type="text" name="satuan" value="{{ old('satuan', 'Pcs') }}" required placeholder="Pcs / Botol / Bungkus / Karung"
                       class="shadcn-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Harga Beli (Rp) *</label>
                <input type="number" name="harga_beli" value="{{ old('harga_beli', 0) }}" min="0" required class="shadcn-input">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" value="{{ old('harga_jual') }}" min="0"
                       placeholder="Kosongkan jika belum ditetapkan Pemilik" class="shadcn-input">
                <p class="text-[11px] text-zinc-500">Aturan 1: Harga jual tidak boleh &lt; harga beli tanpa otorisasi Pemilik.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Stok Awal *</label>
                <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required class="shadcn-input">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Batas Stok Minimum (Aturan 8)</label>
                <input type="number" name="stok_minimum" value="{{ old('stok_minimum', 10) }}" min="0"
                       {{ auth()->user()->isPemilik() ? '' : 'readonly' }} class="shadcn-input">
                @if(! auth()->user()->isPemilik())
                    <p class="text-[11px] text-zinc-500">Penetapan batas stok minimum diatur oleh Pemilik.</p>
                @endif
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

        <div class="flex items-center gap-2.5 pt-2">
            <button type="submit" class="btn-primary">
                <i data-lucide="save" class="w-4 h-4"></i> Simpan Barang
            </button>
            <a href="{{ route('barang.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
