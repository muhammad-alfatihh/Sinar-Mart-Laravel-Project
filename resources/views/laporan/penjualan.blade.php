@extends('layouts.app')

@section('title', 'Laporan Penjualan Berkala')
@section('header', 'Laporan Penjualan Berkala (Harian, Mingguan, Bulanan)')

@section('content')
<!-- Filter Bar -->
<div class="shadcn-card p-4 mb-6 no-print">
    <form method="GET" action="{{ route('laporan.penjualan') }}" class="flex flex-wrap items-end gap-3 text-xs">
        <div class="space-y-1">
            <label class="block font-medium text-zinc-900">Periode</label>
            <select name="periode" class="shadcn-input py-1.5 text-xs w-44">
                <option value="semua" {{ $periode === 'semua' ? 'selected' : '' }}>Semua Data</option>
                <option value="harian" {{ $periode === 'harian' ? 'selected' : '' }}>Harian</option>
                <option value="mingguan" {{ $periode === 'mingguan' ? 'selected' : '' }}>Mingguan (Minggu Ini)</option>
                <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan (Bulan Ini)</option>
                <option value="custom" {{ $periode === 'custom' ? 'selected' : '' }}>Rentang Tanggal Custom</option>
            </select>
        </div>
        <div class="space-y-1">
            <label class="block font-medium text-zinc-900">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="shadcn-input py-1.5 text-xs">
        </div>
        <div class="space-y-1">
            <label class="block font-medium text-zinc-900">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="shadcn-input py-1.5 text-xs">
        </div>
        <button type="submit" class="btn-primary text-xs py-1.5 px-3.5">Terapkan Filter</button>
        <button type="button" onclick="window.print()" class="btn-outline text-xs py-1.5 px-3.5 ml-auto">
            <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak Laporan
        </button>
    </form>
</div>

<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="shadcn-card p-5">
        <div class="text-xs font-medium text-zinc-500">Total Omzet (Lunas)</div>
        <div class="text-2xl font-bold tracking-tight text-zinc-950 mt-1.5">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</div>
    </div>
    <div class="shadcn-card p-5">
        <div class="text-xs font-medium text-zinc-500">Jumlah Transaksi</div>
        <div class="text-2xl font-bold tracking-tight text-zinc-950 mt-1.5">{{ $jumlahTransaksi }}</div>
    </div>
    <div class="shadcn-card p-5">
        <div class="text-xs font-medium text-zinc-500">Total Diskon Diberikan</div>
        <div class="text-2xl font-bold tracking-tight text-amber-600 mt-1.5">Rp{{ number_format($totalDiskon, 0, ',', '.') }}</div>
    </div>
    <div class="shadcn-card p-5">
        <div class="text-xs font-medium text-zinc-500">Komposisi Metode Bayar</div>
        <div class="text-xs mt-1.5 space-y-0.5 text-zinc-700">
            <div>Tunai: <strong>Rp{{ number_format($rekapMetode['tunai']['total'], 0, ',', '.') }}</strong> ({{ $rekapMetode['tunai']['jumlah'] }})</div>
            <div>QRIS: <strong>Rp{{ number_format($rekapMetode['qris']['total'], 0, ',', '.') }}</strong> ({{ $rekapMetode['qris']['jumlah'] }})</div>
            <div>Transfer: <strong>Rp{{ number_format($rekapMetode['transfer']['total'], 0, ',', '.') }}</strong> ({{ $rekapMetode['transfer']['jumlah'] }})</div>
        </div>
    </div>
</div>

<!-- Chart & Top Products -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="shadcn-card p-5">
        <div class="flex items-center gap-2 mb-3">
            <i data-lucide="bar-chart-3" class="w-4 h-4 text-zinc-700"></i>
            <h3 class="text-sm font-semibold text-zinc-950">Grafik Omzet Produk Terlaris</h3>
        </div>
        <div class="h-56">
            <canvas id="chartPenjualan"></canvas>
        </div>
    </div>
    <div class="shadcn-card p-5">
        <div class="flex items-center gap-2 mb-3">
            <i data-lucide="award" class="w-4 h-4 text-zinc-700"></i>
            <h3 class="text-sm font-semibold text-zinc-950">Rekap Produk Terlaris</h3>
        </div>
        <div class="overflow-x-auto border border-zinc-200 rounded-lg">
            <table class="w-full text-xs text-left">
                <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                    <tr>
                        <th class="px-3 py-2 font-medium">Kode</th>
                        <th class="px-3 py-2 font-medium">Nama Barang</th>
                        <th class="px-3 py-2 font-medium text-right">Qty</th>
                        <th class="px-3 py-2 font-medium text-right">Omzet</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($produkTerlaris as $p)
                        <tr>
                            <td class="px-3 py-2 font-mono text-zinc-700">{{ $p->kode_barang }}</td>
                            <td class="px-3 py-2 font-medium text-zinc-900">{{ $p->nama_barang }}</td>
                            <td class="px-3 py-2 text-right font-semibold">{{ $p->total_qty }}</td>
                            <td class="px-3 py-2 text-right font-semibold text-zinc-900">Rp{{ number_format($p->total_omzet, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-4 text-center text-zinc-400">Tidak ada data penjualan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Detail Transaksi -->
<div class="shadcn-card p-5">
    <h3 class="text-sm font-semibold text-zinc-950 mb-3">Daftar Transaksi Periode Terpilih</h3>
    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">No Transaksi</th>
                    <th class="px-3 py-2.5 font-medium">Waktu</th>
                    <th class="px-3 py-2.5 font-medium">Kasir</th>
                    <th class="px-3 py-2.5 font-medium">Metode</th>
                    <th class="px-3 py-2.5 font-medium text-right">Subtotal</th>
                    <th class="px-3 py-2.5 font-medium text-right">Diskon</th>
                    <th class="px-3 py-2.5 font-medium text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($transaksis as $t)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-3 py-2.5 font-mono font-semibold text-zinc-900">{{ $t->no_transaksi }}</td>
                        <td class="px-3 py-2.5 text-zinc-600">{{ $t->waktu->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2.5 text-zinc-700">{{ $t->kasir->nama }}</td>
                        <td class="px-3 py-2.5 uppercase text-zinc-700">{{ $t->metode_bayar }}</td>
                        <td class="px-3 py-2.5 text-right text-zinc-700">Rp{{ number_format($t->subtotal, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 text-right text-amber-700">-Rp{{ number_format($t->diskon, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-zinc-900">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4 text-center text-zinc-400">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const c = document.getElementById('chartPenjualan');
    if (c) {
        new Chart(c, {
            type: 'bar',
            data: {
                labels: @json($produkTerlaris->pluck('nama_barang')),
                datasets: [{
                    label: 'Omzet (Rp)',
                    data: @json($produkTerlaris->pluck('total_omzet')),
                    backgroundColor: '#18181b',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#f4f4f5' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
</script>
@endpush
