@extends('layouts.app')

@section('title', 'Struk ' . $transaksi->no_transaksi)
@section('header', 'Struk Penjualan — ' . $transaksi->no_transaksi)

@section('content')
<div class="max-w-sm mx-auto">
    <div class="shadcn-card p-6 font-mono text-xs text-zinc-900">
        <div class="text-center font-bold text-sm">TOKO SINAR MART</div>
        <div class="text-center text-[11px] text-zinc-500">Jl. Mawar No. 12, Kota Contoh</div>
        <div class="border-t border-dashed border-zinc-300 my-3"></div>

        <div class="space-y-0.5">
            <div>No   : {{ $transaksi->no_transaksi }}</div>
            <div>Tgl  : {{ $transaksi->waktu->format('d/m/Y H:i') }}</div>
            <div>Kasir: {{ $transaksi->kasir->nama }}</div>
            @if($transaksi->no_referensi)
                <div>Ref  : {{ $transaksi->no_referensi }}</div>
            @endif
        </div>

        <div class="border-t border-dashed border-zinc-300 my-3"></div>

        <div class="space-y-1.5">
            @foreach($transaksi->details as $d)
                <div class="flex justify-between">
                    <div>
                        <div>{{ $d->nama_barang }}</div>
                        <div class="text-[11px] text-zinc-500">{{ $d->jumlah }} x {{ number_format($d->harga_satuan, 0, ',', '.') }}</div>
                    </div>
                    <div class="font-semibold">{{ number_format($d->subtotal(), 0, ',', '.') }}</div>
                </div>
            @endforeach
        </div>

        <div class="border-t border-dashed border-zinc-300 my-3"></div>

        <div class="space-y-1">
            <div class="flex justify-between">
                <span>Subtotal</span>
                <span>{{ number_format($transaksi->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaksi->diskon > 0)
                <div class="flex justify-between text-emerald-700">
                    <span>Diskon {{ $transaksi->subtotal > 100000 ? '5%' : '' }}</span>
                    <span>-{{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between font-bold text-sm pt-1">
                <span>TOTAL</span>
                <span>{{ number_format($transaksi->total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>{{ strtoupper($transaksi->metode_bayar) }}</span>
                <span>{{ number_format($transaksi->nominal_bayar, 0, ',', '.') }}</span>
            </div>
            @if($transaksi->metode_bayar === 'tunai')
                <div class="flex justify-between">
                    <span>Kembali</span>
                    <span>{{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <div class="border-t border-dashed border-zinc-300 my-3"></div>
        <div class="text-center text-[11px] text-zinc-600">Terima kasih, selamat belanja</div>
    </div>

    <div class="mt-4 flex justify-center gap-2.5 no-print">
        <button onclick="window.print()" class="btn-primary text-xs">
            <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak Struk
        </button>
        <a href="{{ route('pos.index') }}" class="btn-outline text-xs">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i> Transaksi Baru
        </a>
    </div>
</div>
@endsection
