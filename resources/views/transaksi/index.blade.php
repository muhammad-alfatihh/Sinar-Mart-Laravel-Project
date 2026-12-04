@extends('layouts.app')

@section('title', 'Status Transaksi & Cek Duplikat')
@section('header', 'Status Transaksi & Deteksi Diduga Duplikat (Tugas 4)')

@section('content')
<div class="mb-4 p-3.5 rounded-lg border border-amber-200 bg-amber-50/70 text-xs text-amber-950 flex items-start gap-2.5">
    <i data-lucide="shield-alert" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
    <div>
        <strong>Aturan 6 (Immutability):</strong> Transaksi yang sudah lunas <strong>tidak boleh diubah rinciannya atau dihapus</strong>.
        Sistem secara otomatis mendeteksi transaksi <strong>Diduga Duplikat</strong> (rincian barang &amp; total sama, kasir sama, waktu berdekatan &le; 5 menit). Penandaan status oleh Pemilik wajib menyertakan alasan dan tercatat pada <em>Jejak Perubahan</em>.
    </div>
</div>

<div class="shadcn-card p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="inline-flex gap-1 p-1 rounded-lg bg-zinc-100 text-xs">
            <a href="{{ route('transaksi.index', ['filter' => 'semua']) }}" class="px-3 py-1.5 rounded-md font-medium {{ $filter === 'semua' ? 'bg-white text-zinc-950 shadow-sm' : 'text-zinc-600' }}">Semua Transaksi</a>
            <a href="{{ route('transaksi.index', ['filter' => 'duplikat']) }}" class="px-3 py-1.5 rounded-md font-medium inline-flex items-center gap-1.5 {{ $filter === 'duplikat' ? 'bg-white text-red-600 shadow-sm' : 'text-red-600' }}">
                <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i> Diduga Duplikat ({{ $jumlahTerindikasi }})
            </a>
        </div>
    </div>

    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">No Transaksi</th>
                    <th class="px-3 py-2.5 font-medium">Waktu & Kasir</th>
                    <th class="px-3 py-2.5 font-medium">Rincian Item</th>
                    <th class="px-3 py-2.5 font-medium text-right">Total & Metode</th>
                    <th class="px-3 py-2.5 font-medium">Status & Penanda</th>
                    <th class="px-3 py-2.5 font-medium">Tindakan Pemilik (Wajib Alasan)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($transaksis as $trx)
                    <tr class="hover:bg-zinc-50/70 {{ $trx->terindikasi_duplikat || $trx->status === 'diduga_duplikat' ? 'bg-red-50/30' : '' }}">
                        <td class="px-3 py-2.5">
                            <div class="font-mono font-semibold text-zinc-900">{{ $trx->no_transaksi }}</div>
                            <a href="{{ route('transaksi.struk', $trx) }}" class="text-zinc-600 hover:text-zinc-950 hover:underline text-[11px] inline-flex items-center gap-1 mt-0.5">
                                <i data-lucide="receipt" class="w-3 h-3"></i> Lihat Struk
                            </a>
                            @if(! $trx->kunci_idempoten)
                                <div class="text-[10px] text-amber-700 mt-0.5">Tanpa kunci idempoten</div>
                            @endif
                        </td>
                        <td class="px-3 py-2.5">
                            <div class="font-medium text-zinc-900">{{ $trx->waktu->format('d/m/Y H:i:s') }}</div>
                            <div class="text-zinc-500">Kasir: {{ $trx->kasir->nama }}</div>
                        </td>
                        <td class="px-3 py-2.5 text-zinc-700">
                            @foreach($trx->details as $d)
                                <div>{{ $d->nama_barang }} ({{ $d->jumlah }} &times; Rp{{ number_format($d->harga_satuan, 0, ',', '.') }})</div>
                            @endforeach
                        </td>
                        <td class="px-3 py-2.5 text-right">
                            <div class="font-semibold text-zinc-900">Rp{{ number_format($trx->total, 0, ',', '.') }}</div>
                            <div class="text-[11px] text-zinc-500 uppercase">{{ $trx->metode_bayar }}</div>
                        </td>
                        <td class="px-3 py-2.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $trx->status === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-600 text-white' }}">
                                {{ strtoupper(str_replace('_', ' ', $trx->status)) }}
                            </span>
                            @if($trx->terindikasi_duplikat && $trx->status === 'lunas')
                                <div class="mt-1 px-2 py-0.5 inline-flex items-center gap-1 rounded bg-amber-100 text-amber-900 font-semibold text-[10px]">
                                    <i data-lucide="alert-triangle" class="w-3 h-3"></i> DIDUGA DUPLIKAT
                                </div>
                            @endif
                            @if($trx->catatan_status)
                                <div class="text-[11px] text-zinc-600 mt-1">Catatan: {{ $trx->catatan_status }}</div>
                            @endif
                        </td>
                        <td class="px-3 py-2.5">
                            <form method="POST" action="{{ route('transaksi.tandai-status', $trx) }}" class="space-y-1.5">
                                @csrf
                                <select name="status" class="shadcn-input py-1 px-2 text-[11px]">
                                    <option value="diduga_duplikat" {{ $trx->status === 'diduga_duplikat' ? 'selected' : '' }}>Tandai Diduga Duplikat</option>
                                    <option value="lunas" {{ $trx->status === 'lunas' ? 'selected' : '' }}>Valid / Lunas</option>
                                </select>
                                <input type="text" name="alasan" required placeholder="Alasan wajib (masuk jejak)..." class="shadcn-input py-1 px-2 text-[11px]">
                                <button type="submit" class="w-full btn-primary py-1 px-2 text-[11px]">Simpan Penandaan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-zinc-400">Tidak ada transaksi ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
