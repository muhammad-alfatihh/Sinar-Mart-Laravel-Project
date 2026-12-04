@extends('layouts.app')

@section('title', 'Dashboard Admin Gudang')
@section('header', 'Dashboard Admin Gudang')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-zinc-500">Barang Aktif</span>
            <i data-lucide="package" class="w-4 h-4 text-zinc-400"></i>
        </div>
        <div class="text-2xl font-bold tracking-tight text-zinc-950 mt-2">{{ $totalBarangAktif }}</div>
        <p class="text-xs text-zinc-500 mt-1">{{ $totalBarangNonaktif }} barang dinonaktifkan</p>
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-zinc-500">Stok Menipis</span>
            <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
        </div>
        <div class="text-2xl font-bold tracking-tight text-red-600 mt-2">{{ $stokMenipis->count() }} Barang</div>
        <a href="{{ route('barang.stok-menipis') }}" class="text-xs text-zinc-600 hover:text-zinc-950 inline-flex items-center gap-1 mt-1 font-medium">
            Lihat daftar restock <i data-lucide="arrow-right" class="w-3 h-3"></i>
        </a>
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-zinc-500">PO Menunggu Penerimaan</span>
            <i data-lucide="clipboard-list" class="w-4 h-4 text-zinc-400"></i>
        </div>
        <div class="text-2xl font-bold tracking-tight text-zinc-950 mt-2">{{ $poMenunggu->count() }}</div>
        <a href="{{ route('po.index') }}" class="text-xs text-zinc-600 hover:text-zinc-950 inline-flex items-center gap-1 mt-1 font-medium">
            Kelola PO <i data-lucide="arrow-right" class="w-3 h-3"></i>
        </a>
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-zinc-500">Menunggu Verifikasi Pemilik</span>
            <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
        </div>
        <div class="text-2xl font-bold tracking-tight text-amber-600 mt-2">{{ $penerimaanMenunggu->count() }}</div>
        <a href="{{ route('penerimaan.index') }}" class="text-xs text-zinc-600 hover:text-zinc-950 inline-flex items-center gap-1 mt-1 font-medium">
            Lihat penerimaan <i data-lucide="arrow-right" class="w-3 h-3"></i>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-semibold text-zinc-950">Daftar Barang Perlu Dipesan</h3>
                <p class="text-xs text-zinc-500">Stok berada di bawah atau sama dengan batas minimum</p>
            </div>
            <a href="{{ route('po.create') }}" class="btn-primary text-xs py-1.5 px-3">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Buat PO
            </a>
        </div>
        <div class="overflow-x-auto border border-zinc-200 rounded-lg">
            <table class="w-full text-xs text-left">
                <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                    <tr>
                        <th class="px-3 py-2 font-medium">Kode</th>
                        <th class="px-3 py-2 font-medium">Nama Barang</th>
                        <th class="px-3 py-2 font-medium text-right">Stok</th>
                        <th class="px-3 py-2 font-medium text-right">Batas Min</th>
                        <th class="px-3 py-2 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($stokMenipis as $b)
                        <tr class="hover:bg-zinc-50/70">
                            <td class="px-3 py-2.5 font-mono text-zinc-700">{{ $b->kode }}</td>
                            <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $b->nama }}</td>
                            <td class="px-3 py-2.5 text-right font-semibold text-red-600">{{ $b->stok }}</td>
                            <td class="px-3 py-2.5 text-right text-zinc-500">{{ $b->stok_minimum }}</td>
                            <td class="px-3 py-2.5 text-right">
                                <a href="{{ route('po.create', ['kode_barang' => $b->kode]) }}" class="text-zinc-900 hover:underline font-medium">Pesan</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-4 text-center text-emerald-600">Semua stok aman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-semibold text-zinc-950">Penerimaan Menunggu Verifikasi</h3>
                <p class="text-xs text-zinc-500">Stok jual belum bertambah hingga disetujui Pemilik</p>
            </div>
            <a href="{{ route('penerimaan.create') }}" class="btn-outline text-xs py-1.5 px-3">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Catat Penerimaan
            </a>
        </div>
        @forelse($penerimaanMenunggu as $p)
            <div class="p-3.5 rounded-lg border border-amber-200 bg-amber-50/50 mb-2.5 text-xs">
                <div class="flex justify-between font-semibold text-zinc-900">
                    <span>{{ $p->no_faktur }} &mdash; {{ $p->pemasok->nama }}</span>
                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px]">Menunggu</span>
                </div>
                <div class="text-zinc-600 mt-1.5 space-y-0.5">
                    @foreach($p->details as $d)
                        <div>{{ $d->barang->nama ?? $d->kode_barang }}: Faktur {{ $d->jumlah_faktur }} ({{ $d->jumlah_baik }} baik, {{ $d->jumlah_rusak }} rusak)</div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-xs text-zinc-500">Tidak ada penerimaan yang tertahan.</p>
        @endforelse
    </div>
</div>
@endsection
