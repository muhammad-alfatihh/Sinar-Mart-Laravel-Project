@extends('layouts.app')

@section('title', 'Master Barang & Harga')
@section('header', 'Master Barang & Harga (P1)')

@section('content')
<div class="shadcn-card p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-lg bg-zinc-100 text-xs">
            <a href="{{ route('barang.index', ['filter' => 'semua']) }}" class="px-3 py-1.5 rounded-md font-medium transition {{ $filter === 'semua' ? 'bg-white text-zinc-950 shadow-sm' : 'text-zinc-600 hover:text-zinc-950' }}">Semua</a>
            <a href="{{ route('barang.index', ['filter' => 'aktif']) }}" class="px-3 py-1.5 rounded-md font-medium transition {{ $filter === 'aktif' ? 'bg-white text-zinc-950 shadow-sm' : 'text-zinc-600 hover:text-zinc-950' }}">Aktif</a>
            <a href="{{ route('barang.index', ['filter' => 'nonaktif']) }}" class="px-3 py-1.5 rounded-md font-medium transition {{ $filter === 'nonaktif' ? 'bg-white text-zinc-950 shadow-sm' : 'text-zinc-600 hover:text-zinc-950' }}">Nonaktif</a>
            <a href="{{ route('barang.index', ['filter' => 'menipis']) }}" class="px-3 py-1.5 rounded-md font-medium inline-flex items-center gap-1.5 transition {{ $filter === 'menipis' ? 'bg-white text-red-600 shadow-sm' : 'text-red-600 hover:bg-red-50' }}">
                <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i> Stok Menipis ({{ $jumlahMenipis }})
            </a>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('barang.index') }}" class="flex gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <div class="relative">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-zinc-400 absolute left-2.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / barcode / nama..."
                           class="shadcn-input pl-8 py-1.5 text-xs w-56">
                </div>
                <button type="submit" class="btn-outline text-xs py-1.5 px-3">Cari</button>
            </form>
            <a href="{{ route('barang.create') }}" class="btn-primary text-xs py-1.5 px-3">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Barang
            </a>
        </div>
    </div>

    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">Kode / Barcode</th>
                    <th class="px-3 py-2.5 font-medium">Nama Barang</th>
                    <th class="px-3 py-2.5 font-medium">Kategori</th>
                    <th class="px-3 py-2.5 font-medium text-right">Harga Beli</th>
                    <th class="px-3 py-2.5 font-medium text-right">Harga Jual</th>
                    <th class="px-3 py-2.5 font-medium text-right">Stok</th>
                    <th class="px-3 py-2.5 font-medium text-right">Stok Min</th>
                    <th class="px-3 py-2.5 font-medium">Status</th>
                    <th class="px-3 py-2.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($barangs as $b)
                    <tr class="hover:bg-zinc-50/70 {{ ! $b->aktif ? 'bg-zinc-50 text-zinc-400' : '' }}">
                        <td class="px-3 py-2.5 font-mono font-semibold text-zinc-800">{{ $b->kode }}</td>
                        <td class="px-3 py-2.5 font-medium text-zinc-900">
                            {{ $b->nama }}
                            <span class="text-[11px] text-zinc-400">({{ $b->satuan }})</span>
                            @if($b->isStokMenipis())
                                <span class="ml-1.5 inline-flex items-center px-1.5 py-0.5 text-[10px] font-semibold bg-red-100 text-red-700 rounded">STOK MENIPIS</span>
                            @endif
                        </td>
                        <td class="px-3 py-2.5 text-zinc-600">{{ $b->kategori }}</td>
                        <td class="px-3 py-2.5 text-right text-zinc-600">Rp{{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-zinc-900">Rp{{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold {{ $b->isStokMenipis() ? 'text-red-600' : 'text-zinc-900' }}">{{ $b->stok }}</td>
                        <td class="px-3 py-2.5 text-right text-zinc-500">{{ $b->stok_minimum }}</td>
                        <td class="px-3 py-2.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $b->aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-zinc-200 text-zinc-600' }}">
                                {{ $b->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-3 py-2.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('barang.edit', $b) }}" class="text-zinc-900 hover:underline font-medium">Ubah</a>
                            <form method="POST" action="{{ route('barang.toggle-status', $b) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="{{ $b->aktif ? 'text-red-600' : 'text-emerald-600' }} hover:underline font-medium"
                                        onclick="return confirm('Yakin ingin {{ $b->aktif ? 'menonaktifkan' : 'mengaktifkan' }} barang {{ $b->nama }}?')">
                                    {{ $b->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="p-6 text-center text-zinc-400">Tidak ada data barang yang ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="text-[11px] text-zinc-500 mt-3">Sesuai Aturan Bisnis &amp; P1, barang tidak dihapus melainkan dinonaktifkan agar riwayat transaksi lama tetap utuh.</p>
</div>
@endsection
