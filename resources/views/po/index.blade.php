@extends('layouts.app')

@section('title', 'Purchase Order (PO)')
@section('header', 'Purchase Order (PO) ke Pemasok (P2)')

@section('content')
<div class="shadcn-card p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <h3 class="text-sm font-semibold text-zinc-950">Daftar Pesanan Pembelian (PO)</h3>
            <p class="text-xs text-zinc-500">Nomor PO dibuat otomatis dan berurutan per hari (PO-YYYYMMDD-XXXX).</p>
        </div>
        <a href="{{ route('po.create') }}" class="btn-primary text-xs py-1.5 px-3">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i> Buat PO Baru
        </a>
    </div>

    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">No PO</th>
                    <th class="px-3 py-2.5 font-medium">Tanggal</th>
                    <th class="px-3 py-2.5 font-medium">Pemasok</th>
                    <th class="px-3 py-2.5 font-medium">Rincian Barang</th>
                    <th class="px-3 py-2.5 font-medium">Dibuat Oleh</th>
                    <th class="px-3 py-2.5 font-medium">Status</th>
                    <th class="px-3 py-2.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($purchaseOrders as $po)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-3 py-2.5 font-mono font-semibold text-zinc-900">{{ $po->no_po }}</td>
                        <td class="px-3 py-2.5 text-zinc-600">{{ $po->tanggal->format('d/m/Y') }}</td>
                        <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $po->pemasok->nama }}</td>
                        <td class="px-3 py-2.5 text-zinc-700">
                            @foreach($po->details as $d)
                                <div>{{ $d->barang->nama ?? $d->kode_barang }} (<strong>{{ $d->jumlah_pesan }}</strong>)</div>
                            @endforeach
                        </td>
                        <td class="px-3 py-2.5 text-zinc-600">{{ $po->pembuat->nama }}</td>
                        <td class="px-3 py-2.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium
                                {{ $po->status === 'menunggu_penerimaan' ? 'bg-amber-100 text-amber-800' : ($po->status === 'diterima' ? 'bg-emerald-100 text-emerald-800' : 'bg-zinc-200 text-zinc-600') }}">
                                {{ ucwords(str_replace('_', ' ', $po->status)) }}
                            </span>
                        </td>
                        <td class="px-3 py-2.5 text-right">
                            @if($po->status === 'menunggu_penerimaan')
                                <a href="{{ route('penerimaan.create', ['po_id' => $po->id]) }}" class="btn-outline text-[11px] py-1 px-2.5">
                                    Catat Penerimaan
                                </a>
                            @else
                                <span class="text-zinc-400">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-zinc-400">Belum ada Purchase Order.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
