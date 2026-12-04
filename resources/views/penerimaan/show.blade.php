@extends('layouts.app')

@section('title', 'Detail Penerimaan ' . $penerimaan->no_faktur)
@section('header', 'Detail & Verifikasi Penerimaan Barang')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 shadcn-card p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-zinc-200 mb-4">
            <div>
                <div class="text-xs text-zinc-500">Nomor Faktur</div>
                <h3 class="text-lg font-bold font-mono text-zinc-950">{{ $penerimaan->no_faktur }}</h3>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                {{ $penerimaan->status_verifikasi === 'menunggu' ? 'bg-amber-100 text-amber-800' : ($penerimaan->status_verifikasi === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800') }}">
                STATUS: {{ strtoupper($penerimaan->status_verifikasi) }}
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs mb-5">
            <div>
                <div class="text-zinc-500">Pemasok</div>
                <div class="font-semibold text-zinc-900 mt-0.5">{{ $penerimaan->pemasok->nama }}</div>
            </div>
            <div>
                <div class="text-zinc-500">Tanggal</div>
                <div class="font-semibold text-zinc-900 mt-0.5">{{ $penerimaan->tanggal->format('d/m/Y') }}</div>
            </div>
            <div>
                <div class="text-zinc-500">Pembayaran</div>
                <div class="font-semibold text-zinc-900 mt-0.5">{{ $penerimaan->status_bayar === 'tunai' ? 'Tunai' : 'Utang Dagang' }}</div>
                @if($penerimaan->jatuh_tempo)
                    <div class="text-zinc-500">JT: {{ $penerimaan->jatuh_tempo->format('d/m/Y') }}</div>
                @endif
            </div>
            <div>
                <div class="text-zinc-500">Dicatat Oleh</div>
                <div class="font-semibold text-zinc-900 mt-0.5">{{ $penerimaan->pembuat->nama }}</div>
            </div>
        </div>

        <div class="overflow-x-auto border border-zinc-200 rounded-lg">
            <table class="w-full text-xs text-left">
                <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                    <tr>
                        <th class="px-3 py-2.5 font-medium">Barang</th>
                        <th class="px-3 py-2.5 font-medium text-right">Faktur</th>
                        <th class="px-3 py-2.5 font-medium text-right text-emerald-700">Baik</th>
                        <th class="px-3 py-2.5 font-medium text-right text-red-600">Rusak</th>
                        <th class="px-3 py-2.5 font-medium">Catatan Kondisi</th>
                        <th class="px-3 py-2.5 font-medium">Tindak Lanjut Rusak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @foreach($penerimaan->details as $d)
                        <tr>
                            <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $d->barang->nama ?? $d->kode_barang }} <span class="text-zinc-400 font-mono">({{ $d->kode_barang }})</span></td>
                            <td class="px-3 py-2.5 text-right font-semibold">{{ $d->jumlah_faktur }}</td>
                            <td class="px-3 py-2.5 text-right font-semibold text-emerald-700">{{ $d->jumlah_baik }}</td>
                            <td class="px-3 py-2.5 text-right font-semibold text-red-600">{{ $d->jumlah_rusak }}</td>
                            <td class="px-3 py-2.5 text-zinc-600">{{ $d->catatan ?: '-' }}</td>
                            <td class="px-3 py-2.5 text-zinc-700">{{ $d->tindak_lanjut_rusak ? ucwords(str_replace('_', ' ', $d->tindak_lanjut_rusak)) : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($penerimaan->verifikator)
            <div class="mt-4 p-3.5 rounded-lg bg-zinc-50 border border-zinc-200 text-xs space-y-1">
                <div><strong>Diverifikasi oleh:</strong> {{ $penerimaan->verifikator->nama }}</div>
                <div><strong>Catatan Verifikasi:</strong> {{ $penerimaan->catatan_verifikasi }}</div>
            </div>
        @endif
    </div>

    <!-- Panel Verifikasi Khusus Pemilik -->
    <div class="shadcn-card p-5 h-fit">
        <div class="flex items-center gap-2 mb-3">
            <i data-lucide="shield-check" class="w-4 h-4 text-zinc-700"></i>
            <h4 class="text-sm font-semibold text-zinc-950">Keputusan Verifikasi Pemilik</h4>
        </div>
        @if($penerimaan->status_verifikasi === 'menunggu')
            @if(auth()->user()->isPemilik())
                <div class="p-3 rounded-lg border border-amber-200 bg-amber-50/70 text-xs text-amber-950 mb-4">
                    Jika <strong>Disetujui</strong>, stok jual bertambah sebesar <strong>Jumlah Baik saja</strong>. Barang rusak tidak masuk stok jual dan dicatat terpisah pada Jejak Perubahan.
                </div>
                <form method="POST" action="{{ route('penerimaan.verifikasi', $penerimaan) }}" class="space-y-3">
                    @csrf
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Keputusan *</label>
                        <select name="keputusan" required class="shadcn-input text-xs">
                            <option value="disetujui">Setujui (Tambah Stok = Jumlah Baik Saja)</option>
                            <option value="ditolak">Tolak Penerimaan (Stok Tidak Berubah)</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Tindak Lanjut Barang Rusak</label>
                        <select name="tindak_lanjut_rusak" class="shadcn-input text-xs">
                            <option value="klaim_retur_pemasok">Klaim Retur ke Pemasok</option>
                            <option value="kerugian">Catat Sebagai Kerugian Toko</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Catatan / Alasan Verifikasi *</label>
                        <textarea name="catatan_verifikasi" rows="3" required placeholder="Contoh: Setujui 22 botol baik masuk stok; 2 botol penyok diklaim retur ke pemasok."
                                  class="shadcn-input text-xs"></textarea>
                    </div>
                    <button type="submit" class="w-full btn-primary text-xs">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i> Simpan Keputusan Verifikasi
                    </button>
                </form>
            @else
                <p class="text-xs text-zinc-500">Menunggu verifikasi dari <strong>Pemilik (Owner)</strong>. Admin Gudang tidak memiliki wewenang menyetujui penambahan stok sendiri.</p>
            @endif
        @else
            <p class="text-xs text-zinc-600">Penerimaan ini sudah diverifikasi dengan status <strong>{{ strtoupper($penerimaan->status_verifikasi) }}</strong>.</p>
        @endif

        <a href="{{ route('penerimaan.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs text-zinc-600 hover:text-zinc-950 font-medium">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Daftar Penerimaan
        </a>
    </div>
</div>
@endsection
