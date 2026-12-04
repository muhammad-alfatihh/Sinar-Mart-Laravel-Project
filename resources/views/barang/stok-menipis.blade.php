@extends('layouts.app')

@section('title', 'Peringatan Stok Menipis')
@section('header', 'Peringatan Stok Menipis (Aturan 8)')

@section('content')
<div class="shadcn-card p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex items-start gap-2.5">
            <div class="p-2 rounded-md bg-red-50 border border-red-200 text-red-600">
                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-zinc-950">Daftar Barang di Bawah / Sama Dengan Batas Minimum</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Segera buat Purchase Order (PO) ke pemasok untuk mencegah kekosongan barang.</p>
            </div>
        </div>
        <a href="{{ route('po.create') }}" class="btn-primary text-xs py-1.5 px-3">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i> Buat Purchase Order
        </a>
    </div>

    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">Kode</th>
                    <th class="px-3 py-2.5 font-medium">Nama Barang</th>
                    <th class="px-3 py-2.5 font-medium">Kategori</th>
                    <th class="px-3 py-2.5 font-medium text-right">Stok Saat Ini</th>
                    <th class="px-3 py-2.5 font-medium text-right">Batas Minimum</th>
                    <th class="px-3 py-2.5 font-medium text-right">Kekurangan</th>
                    <th class="px-3 py-2.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($barangs as $b)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-3 py-2.5 font-mono font-semibold text-zinc-800">{{ $b->kode }}</td>
                        <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $b->nama }}</td>
                        <td class="px-3 py-2.5 text-zinc-600">{{ $b->kategori }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-red-600">{{ $b->stok }} {{ $b->satuan }}</td>
                        <td class="px-3 py-2.5 text-right text-zinc-600">{{ $b->stok_minimum }} {{ $b->satuan }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-amber-700">{{ max(0, $b->stok_minimum - $b->stok) }} {{ $b->satuan }}</td>
                        <td class="px-3 py-2.5 text-right">
                            <a href="{{ route('po.create', ['kode_barang' => $b->kode]) }}" class="btn-primary text-[11px] py-1 px-2.5">
                                Pesan (PO)
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-emerald-600 font-medium">Semua stok barang berada di atas batas minimum.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
