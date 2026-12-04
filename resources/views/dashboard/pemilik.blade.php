@extends('layouts.app')

@section('title', 'Dashboard Pemilik')
@section('header', 'Dashboard Pemilik')

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-zinc-500">Penjualan Hari Ini</span>
            <i data-lucide="banknote" class="w-4 h-4 text-zinc-400"></i>
        </div>
        <div class="text-2xl font-bold tracking-tight text-zinc-950 mt-2">Rp{{ number_format($penjualanHariIni, 0, ',', '.') }}</div>
        <p class="text-xs text-zinc-500 mt-1">{{ $transaksiHariIni }} transaksi hari ini &bull; Total Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</p>
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-zinc-500">Laba Kotor (Lunas)</span>
            <i data-lucide="trending-up" class="w-4 h-4 text-emerald-600"></i>
        </div>
        <div class="text-2xl font-bold tracking-tight text-emerald-600 mt-2">Rp{{ number_format($labaKotor, 0, ',', '.') }}</div>
        <a href="{{ route('laporan.laba-kotor') }}" class="text-xs text-zinc-600 hover:text-zinc-950 inline-flex items-center gap-1 mt-1 font-medium">
            Lihat rincian margin <i data-lucide="arrow-right" class="w-3 h-3"></i>
        </a>
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-zinc-500">Stok Menipis (Aturan 8)</span>
            <i data-lucide="alert-triangle" class="w-4 h-4 {{ $stokMenipis->count() > 0 ? 'text-red-600' : 'text-zinc-400' }}"></i>
        </div>
        <div class="text-2xl font-bold tracking-tight {{ $stokMenipis->count() > 0 ? 'text-red-600' : 'text-zinc-950' }} mt-2">{{ $stokMenipis->count() }} Barang</div>
        <a href="{{ route('barang.stok-menipis') }}" class="text-xs text-zinc-600 hover:text-zinc-950 inline-flex items-center gap-1 mt-1 font-medium">
            Daftar restock <i data-lucide="arrow-right" class="w-3 h-3"></i>
        </a>
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-zinc-500">Perlu Tindakan Pemilik</span>
            <i data-lucide="bell-ring" class="w-4 h-4 text-amber-600"></i>
        </div>
        <div class="text-2xl font-bold tracking-tight text-zinc-950 mt-2">
            {{ $penerimaanMenunggu->count() + $returMenunggu->count() + $jumlahDidugaDuplikat }} Item
        </div>
        <p class="text-xs text-zinc-500 mt-1">
            {{ $penerimaanMenunggu->count() }} penerimaan &bull; {{ $returMenunggu->count() }} retur &bull; {{ $jumlahDidugaDuplikat }} duplikat
        </p>
    </div>
</div>

<!-- Actionable Alerts -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <i data-lucide="truck" class="w-4 h-4 text-zinc-700"></i>
                <h3 class="text-sm font-semibold text-zinc-950">Penerimaan Menunggu</h3>
            </div>
            <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-amber-100 text-amber-800">{{ $penerimaanMenunggu->count() }}</span>
        </div>
        @forelse($penerimaanMenunggu as $p)
            <div class="p-3 rounded-lg border border-zinc-200 bg-zinc-50/70 mb-2.5 text-xs">
                <div class="font-semibold text-zinc-900">{{ $p->no_faktur }} &mdash; {{ $p->pemasok->nama }}</div>
                <div class="text-zinc-600 mt-1 space-y-0.5">
                    @foreach($p->details as $d)
                        <div>{{ $d->barang->nama ?? $d->kode_barang }}: {{ $d->jumlah_baik }} baik, <span class="text-red-600 font-semibold">{{ $d->jumlah_rusak }} rusak</span></div>
                    @endforeach
                </div>
                <a href="{{ route('penerimaan.show', $p) }}" class="mt-2.5 btn-primary text-xs py-1 px-2.5">
                    Verifikasi <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>
        @empty
            <p class="text-xs text-zinc-500">Tidak ada penerimaan menunggu verifikasi.</p>
        @endforelse
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <i data-lucide="rotate-ccw" class="w-4 h-4 text-zinc-700"></i>
                <h3 class="text-sm font-semibold text-zinc-950">Retur Menunggu</h3>
            </div>
            <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-zinc-100 text-zinc-800 border border-zinc-200">{{ $returMenunggu->count() }}</span>
        </div>
        @forelse($returMenunggu as $r)
            <div class="p-3 rounded-lg border border-zinc-200 bg-zinc-50/70 mb-2.5 text-xs">
                <div class="font-semibold text-zinc-900">{{ $r->no_retur }} <span class="text-zinc-500 font-mono">({{ $r->transaksi->no_transaksi }})</span></div>
                <div class="text-zinc-600 mt-1">
                    {{ $r->barang->nama ?? $r->kode_barang }} &times; {{ $r->jumlah }} &mdash;
                    <span class="{{ $r->layak_jual ? 'text-emerald-700 font-medium' : 'text-red-600 font-semibold' }}">
                        {{ $r->layak_jual ? 'Layak Jual' : 'Tidak Layak Jual (Rusak)' }}
                    </span>
                </div>
                <a href="{{ route('retur.index') }}" class="mt-2.5 btn-outline text-xs py-1 px-2.5">
                    Proses Retur <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>
        @empty
            <p class="text-xs text-zinc-500">Tidak ada retur menunggu persetujuan.</p>
        @endforelse
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <i data-lucide="clock" class="w-4 h-4 text-zinc-700"></i>
                <h3 class="text-sm font-semibold text-zinc-950">Selisih & Klarifikasi Shift</h3>
            </div>
            <a href="{{ route('shift.index') }}" class="text-xs text-zinc-600 hover:text-zinc-950 font-medium">Semua Shift</a>
        </div>
        @forelse($shiftSelisih as $s)
            <div class="p-3 rounded-lg border border-red-200 bg-red-50/40 mb-2.5 text-xs">
                <div class="flex justify-between font-semibold text-zinc-900">
                    <span>Kasir: {{ $s->kasir->nama }}</span>
                    <span class="{{ $s->selisih < 0 ? 'text-red-600' : 'text-emerald-700' }}">
                        Selisih: Rp{{ number_format($s->selisih, 0, ',', '.') }}
                    </span>
                </div>
                <div class="text-zinc-600 mt-1">{{ $s->catatan_klarifikasi ?: 'Perlu klarifikasi selisih kas.' }}</div>
            </div>
        @empty
            <p class="text-xs text-zinc-500">Semua shift cocok tanpa selisih.</p>
        @endforelse
    </div>
</div>

<!-- Charts & Low Stock -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-semibold text-zinc-950">Barang Terlaris (Top 5)</h3>
                <p class="text-xs text-zinc-500">Berdasarkan kuantitas terjual pada transaksi lunas</p>
            </div>
            <i data-lucide="award" class="w-4 h-4 text-zinc-400"></i>
        </div>
        <div class="h-52">
            <canvas id="chartTerlaris"></canvas>
        </div>
        <div class="mt-4 overflow-x-auto border border-zinc-200 rounded-lg">
            <table class="w-full text-xs text-left">
                <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                    <tr>
                        <th class="px-3 py-2 font-medium">Barang</th>
                        <th class="px-3 py-2 font-medium text-right">Terjual</th>
                        <th class="px-3 py-2 font-medium text-right">Omzet</th>
                        <th class="px-3 py-2 font-medium text-right">Laba Kotor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($barangTerlaris as $bt)
                        <tr class="hover:bg-zinc-50/70">
                            <td class="px-3 py-2 font-medium text-zinc-900">{{ $bt->nama_barang }} <span class="text-zinc-400 font-mono">({{ $bt->kode_barang }})</span></td>
                            <td class="px-3 py-2 text-right">{{ $bt->total_terjual }}</td>
                            <td class="px-3 py-2 text-right">Rp{{ number_format($bt->total_omzet, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right text-emerald-600 font-semibold">Rp{{ number_format($bt->total_laba, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-4 text-center text-zinc-400">Belum ada data penjualan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="shadcn-card p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-semibold text-zinc-950">Peringatan Stok Menipis</h3>
                <p class="text-xs text-zinc-500">Barang dengan stok &le; batas stok minimum</p>
            </div>
            <a href="{{ route('po.create') }}" class="btn-outline text-xs py-1.5 px-3">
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
                        <th class="px-3 py-2 font-medium text-right">Min</th>
                        <th class="px-3 py-2 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($stokMenipis as $b)
                        <tr class="hover:bg-zinc-50/70">
                            <td class="px-3 py-2.5 font-mono text-zinc-700">{{ $b->kode }}</td>
                            <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $b->nama }}</td>
                            <td class="px-3 py-2.5 text-right font-semibold text-red-600">{{ $b->stok }} {{ $b->satuan }}</td>
                            <td class="px-3 py-2.5 text-right text-zinc-500">{{ $b->stok_minimum }} {{ $b->satuan }}</td>
                            <td class="px-3 py-2.5 text-right">
                                <a href="{{ route('po.create', ['kode_barang' => $b->kode]) }}" class="btn-primary text-[11px] py-1 px-2.5">Buat PO</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-emerald-600">Semua stok berada di atas batas minimum.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('chartTerlaris');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($barangTerlaris->pluck('nama_barang')),
                datasets: [{
                    label: 'Qty Terjual',
                    data: @json($barangTerlaris->pluck('total_terjual')),
                    backgroundColor: '#18181b',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f4f4f5' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
</script>
@endpush
