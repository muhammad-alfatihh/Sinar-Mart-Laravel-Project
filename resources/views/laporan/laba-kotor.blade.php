@extends('layouts.app')

@section('title', 'Laporan Laba Kotor & Stok Menipis')
@section('header', 'Laporan Laba Kotor per Barang & Analisis Stok Menipis (Khusus Pemilik)')

@section('content')
<div class="flex justify-end mb-4 no-print">
    <button onclick="window.print()" class="btn-outline text-xs py-1.5 px-3.5">
        <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak Laporan Laba Kotor
    </button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="shadcn-card p-5">
        <div class="text-xs font-medium text-zinc-500">Total Penjualan (Bruto)</div>
        <div class="text-xl font-bold tracking-tight text-zinc-950 mt-1.5">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</div>
    </div>
    <div class="shadcn-card p-5">
        <div class="text-xs font-medium text-zinc-500">Total Harga Pokok (HPP)</div>
        <div class="text-xl font-bold tracking-tight text-zinc-700 mt-1.5">Rp{{ number_format($totalHpp, 0, ',', '.') }}</div>
    </div>
    <div class="shadcn-card p-5 border-emerald-200 bg-emerald-50/40">
        <div class="text-xs font-semibold text-emerald-700">Total Laba Kotor</div>
        <div class="text-2xl font-bold tracking-tight text-emerald-700 mt-1.5">Rp{{ number_format($totalLabaKotor, 0, ',', '.') }}</div>
    </div>
    <div class="shadcn-card p-5 border-red-200 bg-red-50/40">
        <div class="text-xs font-semibold text-red-700">Kerugian Barang Rusak</div>
        <div class="text-xl font-bold tracking-tight text-red-700 mt-1.5">Rp{{ number_format($kerugianRetur + $kerugianPenerimaan, 0, ',', '.') }}</div>
        <div class="text-[11px] text-red-600 mt-0.5">Retur rusak: Rp{{ number_format($kerugianRetur, 0, ',', '.') }} &bull; Penerimaan: Rp{{ number_format($kerugianPenerimaan, 0, ',', '.') }}</div>
    </div>
</div>

<!-- Laba Kotor per Barang -->
<div class="shadcn-card p-5 mb-6">
    <div class="flex items-center gap-2 mb-3">
        <i data-lucide="trending-up" class="w-4 h-4 text-zinc-700"></i>
        <h3 class="text-sm font-semibold text-zinc-950">Margin & Laba Kotor per Barang (Harga Jual &minus; Harga Beli)</h3>
    </div>
    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">Kode</th>
                    <th class="px-3 py-2.5 font-medium">Nama Barang</th>
                    <th class="px-3 py-2.5 font-medium text-right">Qty Terjual</th>
                    <th class="px-3 py-2.5 font-medium text-right">Total HPP (Beli)</th>
                    <th class="px-3 py-2.5 font-medium text-right">Total Penjualan</th>
                    <th class="px-3 py-2.5 font-medium text-right">Laba Kotor</th>
                    <th class="px-3 py-2.5 font-medium text-right">Margin %</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($labaPerBarang as $row)
                    @php
                        $margin = $row->total_penjualan > 0 ? round(($row->laba_kotor / $row->total_penjualan) * 100, 1) : 0;
                    @endphp
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-3 py-2.5 font-mono font-semibold text-zinc-800">{{ $row->kode_barang }}</td>
                        <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $row->nama_barang }}</td>
                        <td class="px-3 py-2.5 text-right">{{ $row->total_qty }}</td>
                        <td class="px-3 py-2.5 text-right text-zinc-600">Rp{{ number_format($row->total_hpp, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 text-right text-zinc-900">Rp{{ number_format($row->total_penjualan, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-emerald-700">Rp{{ number_format($row->laba_kotor, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-zinc-800">{{ $margin }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-zinc-400">Belum ada data penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Analisis Stok Menipis -->
<div class="shadcn-card p-5">
    <div class="flex items-center gap-2 mb-3">
        <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
        <h3 class="text-sm font-semibold text-zinc-950">Analisis Stok Menipis (Perlu Restock)</h3>
    </div>
    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">Kode</th>
                    <th class="px-3 py-2.5 font-medium">Nama Barang</th>
                    <th class="px-3 py-2.5 font-medium text-right">Stok Saat Ini</th>
                    <th class="px-3 py-2.5 font-medium text-right">Stok Minimum</th>
                    <th class="px-3 py-2.5 font-medium text-right">Estimasi Biaya Restock</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($stokMenipis as $b)
                    @php $kekurangan = max(0, $b->stok_minimum - $b->stok); @endphp
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-3 py-2.5 font-mono text-zinc-700">{{ $b->kode }}</td>
                        <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $b->nama }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-red-600">{{ $b->stok }} {{ $b->satuan }}</td>
                        <td class="px-3 py-2.5 text-right text-zinc-600">{{ $b->stok_minimum }} {{ $b->satuan }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-zinc-900">Rp{{ number_format($kekurangan * $b->harga_beli, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-4 text-center text-emerald-600">Semua stok berada di atas batas minimum.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
