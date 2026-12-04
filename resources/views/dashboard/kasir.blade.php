@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('header', 'Dashboard Kasir')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="lg:col-span-2 shadcn-card p-5">
        <div class="flex items-center gap-2 mb-4">
            <i data-lucide="clock" class="w-4 h-4 text-zinc-700"></i>
            <h3 class="text-sm font-semibold text-zinc-950">Status Shift Kasir Anda</h3>
        </div>
        @if($activeShift)
            <div class="p-4 rounded-lg border border-emerald-200 bg-emerald-50/50">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-600 text-white">SHIFT AKTIF</span>
                        <div class="text-base font-semibold text-zinc-950 mt-1.5">{{ $activeShift->nama_shift }}</div>
                        <div class="text-xs text-zinc-600">Dibuka: {{ $activeShift->waktu_buka->format('d/m/Y H:i') }} &bull; Modal Awal: Rp{{ number_format($activeShift->modal_awal, 0, ',', '.') }}</div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('pos.index') }}" class="btn-primary text-xs">
                            <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i> Buka POS Kasir
                        </a>
                        <a href="{{ route('shift.index') }}" class="btn-destructive text-xs">
                            <i data-lucide="lock" class="w-3.5 h-3.5"></i> Tutup Shift
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4 text-xs">
                    <div class="bg-white p-3 rounded-md border border-zinc-200">
                        <div class="text-zinc-500">Transaksi</div>
                        <div class="font-bold text-base text-zinc-950 mt-0.5">{{ $activeRingkasan['jumlah_transaksi'] }}</div>
                    </div>
                    <div class="bg-white p-3 rounded-md border border-zinc-200">
                        <div class="text-zinc-500">Tunai</div>
                        <div class="font-bold text-base text-zinc-950 mt-0.5">Rp{{ number_format($activeRingkasan['total_tunai'], 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-white p-3 rounded-md border border-zinc-200">
                        <div class="text-zinc-500">QRIS / Transfer</div>
                        <div class="font-bold text-base text-zinc-950 mt-0.5">Rp{{ number_format($activeRingkasan['total_qris'] + $activeRingkasan['total_transfer'], 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-white p-3 rounded-md border border-zinc-200">
                        <div class="text-zinc-500">Uang Seharusnya</div>
                        <div class="font-bold text-base text-emerald-700 mt-0.5">Rp{{ number_format($activeRingkasan['uang_seharusnya'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        @else
            <div class="p-4 rounded-lg border border-amber-200 bg-amber-50/60 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="font-semibold text-sm text-amber-950">Belum Ada Shift Aktif</div>
                    <div class="text-xs text-amber-800 mt-0.5">Buka shift terlebih dahulu dan masukkan modal awal laci kas untuk memulai transaksi.</div>
                </div>
                <a href="{{ route('shift.index') }}" class="btn-primary text-xs">
                    <i data-lucide="unlock" class="w-3.5 h-3.5"></i> Buka Shift Sekarang
                </a>
            </div>
        @endif
    </div>

    <div class="shadcn-card p-5">
        <h3 class="text-sm font-semibold text-zinc-950 mb-3">Akses Cepat Kasir</h3>
        <div class="space-y-2 text-xs">
            <a href="{{ route('pos.index') }}" class="flex items-center justify-between p-3 rounded-lg border border-zinc-200 hover:bg-zinc-50 text-zinc-900 font-medium transition">
                <span class="flex items-center gap-2"><i data-lucide="shopping-cart" class="w-4 h-4 text-zinc-600"></i> Transaksi Penjualan (POS)</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-zinc-400"></i>
            </a>
            <a href="{{ route('retur.index') }}" class="flex items-center justify-between p-3 rounded-lg border border-zinc-200 hover:bg-zinc-50 text-zinc-900 font-medium transition">
                <span class="flex items-center gap-2"><i data-lucide="rotate-ccw" class="w-4 h-4 text-zinc-600"></i> Ajukan Retur Pelanggan</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-zinc-400"></i>
            </a>
            <a href="{{ route('shift.index') }}" class="flex items-center justify-between p-3 rounded-lg border border-zinc-200 hover:bg-zinc-50 text-zinc-900 font-medium transition">
                <span class="flex items-center gap-2"><i data-lucide="clock" class="w-4 h-4 text-zinc-600"></i> Kelola Shift & Tutup Kasir</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-zinc-400"></i>
            </a>
        </div>
    </div>
</div>

<div class="shadcn-card p-5">
    <h3 class="text-sm font-semibold text-zinc-950 mb-3">Riwayat Transaksi Terakhir Anda</h3>
    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">No Transaksi</th>
                    <th class="px-3 py-2.5 font-medium">Waktu</th>
                    <th class="px-3 py-2.5 font-medium">Metode</th>
                    <th class="px-3 py-2.5 font-medium text-right">Total</th>
                    <th class="px-3 py-2.5 font-medium">Status</th>
                    <th class="px-3 py-2.5 font-medium text-right">Struk</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($transaksiTerakhir as $trx)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-3 py-2.5 font-mono font-semibold text-zinc-900">{{ $trx->no_transaksi }}</td>
                        <td class="px-3 py-2.5 text-zinc-600">{{ $trx->waktu->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2.5 uppercase text-zinc-700">{{ $trx->metode_bayar }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-zinc-900">Rp{{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $trx->status === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ strtoupper(str_replace('_', ' ', $trx->status)) }}
                            </span>
                        </td>
                        <td class="px-3 py-2.5 text-right">
                            <a href="{{ route('transaksi.struk', $trx) }}" class="text-zinc-900 hover:underline font-medium inline-flex items-center gap-1">
                                <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak Struk
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-zinc-400">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
