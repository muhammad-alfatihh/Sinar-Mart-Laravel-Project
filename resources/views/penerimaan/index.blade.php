@extends('layouts.app')

@section('title', 'Penerimaan Barang & Utang Dagang')
@section('header', 'Penerimaan Barang & Kartu Utang Dagang (P2)')

@section('content')
<div class="shadcn-card p-5 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-lg bg-zinc-100 text-xs">
            <a href="{{ route('penerimaan.index') }}" class="px-3 py-1.5 rounded-md font-medium {{ ! $status ? 'bg-white text-zinc-950 shadow-sm' : 'text-zinc-600 hover:text-zinc-950' }}">Semua</a>
            <a href="{{ route('penerimaan.index', ['status' => 'menunggu']) }}" class="px-3 py-1.5 rounded-md font-medium {{ $status === 'menunggu' ? 'bg-white text-amber-700 shadow-sm' : 'text-zinc-600 hover:text-zinc-950' }}">Menunggu Verifikasi</a>
            <a href="{{ route('penerimaan.index', ['status' => 'disetujui']) }}" class="px-3 py-1.5 rounded-md font-medium {{ $status === 'disetujui' ? 'bg-white text-emerald-700 shadow-sm' : 'text-zinc-600 hover:text-zinc-950' }}">Disetujui</a>
            <a href="{{ route('penerimaan.index', ['status' => 'ditolak']) }}" class="px-3 py-1.5 rounded-md font-medium {{ $status === 'ditolak' ? 'bg-white text-red-600 shadow-sm' : 'text-zinc-600 hover:text-zinc-950' }}">Ditolak</a>
        </div>
        <a href="{{ route('penerimaan.create') }}" class="btn-primary text-xs py-1.5 px-3">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i> Catat Penerimaan Barang
        </a>
    </div>

    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">No Faktur</th>
                    <th class="px-3 py-2.5 font-medium">Tanggal</th>
                    <th class="px-3 py-2.5 font-medium">Pemasok</th>
                    <th class="px-3 py-2.5 font-medium">Rincian Fisik (Baik / Rusak)</th>
                    <th class="px-3 py-2.5 font-medium">Pembayaran</th>
                    <th class="px-3 py-2.5 font-medium">Status</th>
                    <th class="px-3 py-2.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($penerimaans as $p)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-3 py-2.5 font-mono font-semibold text-zinc-900">{{ $p->no_faktur }}</td>
                        <td class="px-3 py-2.5 text-zinc-600">{{ $p->tanggal->format('d/m/Y') }}</td>
                        <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $p->pemasok->nama }}</td>
                        <td class="px-3 py-2.5 text-zinc-700">
                            @foreach($p->details as $d)
                                <div>
                                    {{ $d->barang->nama ?? $d->kode_barang }}:
                                    Faktur <strong>{{ $d->jumlah_faktur }}</strong>
                                    (<span class="text-emerald-700 font-medium">{{ $d->jumlah_baik }} baik</span>,
                                    <span class="{{ $d->jumlah_rusak > 0 ? 'text-red-600 font-semibold' : 'text-zinc-400' }}">{{ $d->jumlah_rusak }} rusak</span>)
                                </div>
                            @endforeach
                        </td>
                        <td class="px-3 py-2.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium border {{ $p->status_bayar === 'tunai' ? 'bg-zinc-50 border-zinc-200 text-zinc-700' : 'bg-zinc-900 border-zinc-900 text-white' }}">
                                {{ $p->status_bayar === 'tunai' ? 'Tunai' : 'Utang Dagang' }}
                            </span>
                            @if($p->jatuh_tempo)
                                <div class="text-[11px] text-zinc-500 mt-0.5">JT: {{ $p->jatuh_tempo->format('d/m/Y') }}</div>
                            @endif
                        </td>
                        <td class="px-3 py-2.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium
                                {{ $p->status_verifikasi === 'menunggu' ? 'bg-amber-100 text-amber-800' : ($p->status_verifikasi === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800') }}">
                                {{ strtoupper($p->status_verifikasi) }}
                            </span>
                        </td>
                        <td class="px-3 py-2.5 text-right">
                            <a href="{{ route('penerimaan.show', $p) }}" class="{{ $p->status_verifikasi === 'menunggu' && auth()->user()->isPemilik() ? 'btn-primary' : 'btn-outline' }} text-[11px] py-1 px-2.5">
                                {{ $p->status_verifikasi === 'menunggu' && auth()->user()->isPemilik() ? 'Verifikasi' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-zinc-400">Belum ada data penerimaan barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Kartu Utang Dagang Pemasok -->
<div class="shadcn-card p-5">
    <div class="flex items-center gap-2 mb-3">
        <i data-lucide="credit-card" class="w-4 h-4 text-zinc-700"></i>
        <h3 class="text-sm font-semibold text-zinc-950">Kartu Utang Dagang Pemasok (Pembayaran Kredit / Tempo)</h3>
    </div>
    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">No Faktur</th>
                    <th class="px-3 py-2.5 font-medium">Pemasok</th>
                    <th class="px-3 py-2.5 font-medium">Tanggal Faktur</th>
                    <th class="px-3 py-2.5 font-medium">Tanggal Jatuh Tempo</th>
                    <th class="px-3 py-2.5 font-medium text-right">Total Nilai Faktur</th>
                    <th class="px-3 py-2.5 font-medium">Status Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($utangDagang as $u)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-3 py-2.5 font-mono font-semibold text-zinc-900">{{ $u->no_faktur }}</td>
                        <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $u->pemasok->nama }}</td>
                        <td class="px-3 py-2.5 text-zinc-600">{{ $u->tanggal->format('d/m/Y') }}</td>
                        <td class="px-3 py-2.5 font-semibold text-zinc-900">{{ $u->jatuh_tempo ? $u->jatuh_tempo->format('d/m/Y') : '-' }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-zinc-900">Rp{{ number_format($u->total_nilai, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 uppercase text-zinc-600">{{ $u->status_verifikasi }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-zinc-400">Tidak ada utang dagang tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
