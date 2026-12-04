@extends('layouts.app')

@section('title', 'Retur Pelanggan')
@section('header', 'Retur Pelanggan (P5 — Maksimal 2 Hari & Wajib Struk)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Form Ajukan Retur -->
    <div class="lg:col-span-4 shadcn-card p-5 h-fit">
        <div class="flex items-center gap-2 mb-1">
            <i data-lucide="rotate-ccw" class="w-4 h-4 text-zinc-700"></i>
            <h3 class="text-sm font-semibold text-zinc-950">Ajukan Retur Pelanggan</h3>
        </div>
        <p class="text-xs text-zinc-500 mb-4">Aturan 7: Wajib menyertakan nomor transaksi sah dan maksimal 2 hari setelah pembelian.</p>

        <form method="POST" action="{{ route('retur.store') }}" class="space-y-3">
            @csrf
            <div class="space-y-1">
                <label class="block text-xs font-medium text-zinc-900">No Transaksi (Struk) *</label>
                <input type="text" name="no_transaksi" value="{{ old('no_transaksi') }}" list="trxSuggestions" required
                       placeholder="Contoh: TRX-20261205-0007" class="shadcn-input font-mono">
                <datalist id="trxSuggestions">
                    @foreach($transaksiList as $t)
                        <option value="{{ $t->no_transaksi }}">{{ $t->no_transaksi }} ({{ $t->waktu->format('d/m/Y H:i') }})</option>
                    @endforeach
                </datalist>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-medium text-zinc-900">Kode Barang *</label>
                <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" required placeholder="Contoh: B003" class="shadcn-input font-mono">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block text-xs font-medium text-zinc-900">Jumlah Retur *</label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required class="shadcn-input">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-medium text-zinc-900">Tindakan *</label>
                    <select name="tindakan" required class="shadcn-input">
                        <option value="refund">Refund (Uang)</option>
                        <option value="tukar_barang">Tukar Barang</option>
                    </select>
                </div>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-medium text-zinc-900">Kondisi Barang *</label>
                <select name="layak_jual" required class="shadcn-input">
                    <option value="0">Tidak Layak Jual / Rusak / Bocor (Kerugian)</option>
                    <option value="1">Layak Jual (Kembali ke Stok Jual)</option>
                </select>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-medium text-zinc-900">Alasan Retur *</label>
                <textarea name="alasan" rows="2" required placeholder="Contoh: Kemasan botol bocor saat dibawa pulang" class="shadcn-input text-xs">{{ old('alasan') }}</textarea>
            </div>

            <button type="submit" class="w-full btn-primary text-xs py-2.5">
                <i data-lucide="send" class="w-3.5 h-3.5"></i> Kirim ke Persetujuan Pemilik
            </button>
        </form>
    </div>

    <!-- Daftar Nota Retur -->
    <div class="lg:col-span-8 shadcn-card p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <h3 class="text-sm font-semibold text-zinc-950">Daftar Nota Retur Pelanggan</h3>
            <div class="inline-flex gap-1 p-1 rounded-lg bg-zinc-100 text-xs">
                <a href="{{ route('retur.index') }}" class="px-2.5 py-1 rounded-md font-medium {{ ! $status ? 'bg-white text-zinc-950 shadow-sm' : 'text-zinc-600' }}">Semua</a>
                <a href="{{ route('retur.index', ['status' => 'menunggu']) }}" class="px-2.5 py-1 rounded-md font-medium {{ $status === 'menunggu' ? 'bg-white text-amber-700 shadow-sm' : 'text-zinc-600' }}">Menunggu</a>
                <a href="{{ route('retur.index', ['status' => 'disetujui']) }}" class="px-2.5 py-1 rounded-md font-medium {{ $status === 'disetujui' ? 'bg-white text-emerald-700 shadow-sm' : 'text-zinc-600' }}">Disetujui</a>
            </div>
        </div>

        <div class="space-y-3">
            @forelse($returs as $r)
                <div class="p-4 rounded-lg border {{ $r->status === 'menunggu' ? 'border-amber-200 bg-amber-50/30' : 'border-zinc-200 bg-white' }} text-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div>
                            <span class="font-mono font-bold text-zinc-900">{{ $r->no_retur }}</span>
                            <span class="text-zinc-300 mx-1.5">|</span>
                            <span class="font-mono text-zinc-600">{{ $r->transaksi->no_transaksi }}</span>
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold
                            {{ $r->status === 'menunggu' ? 'bg-amber-100 text-amber-800' : ($r->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800') }}">
                            {{ strtoupper($r->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-zinc-700 mb-2">
                        <div>Barang: <strong>{{ $r->barang->nama ?? $r->kode_barang }}</strong> (&times;{{ $r->jumlah }})</div>
                        <div>Nilai: <strong>Rp{{ number_format($r->nilai_retur, 0, ',', '.') }}</strong> ({{ strtoupper(str_replace('_', ' ', $r->tindakan)) }})</div>
                        <div>
                            Kondisi:
                            <span class="font-semibold {{ $r->layak_jual ? 'text-emerald-700' : 'text-red-600' }}">
                                {{ $r->layak_jual ? 'Layak Jual (+Stok)' : 'Tidak Layak Jual (Kerugian)' }}
                            </span>
                        </div>
                    </div>
                    <div class="text-zinc-600 mb-2"><strong>Alasan:</strong> {{ $r->alasan }}</div>

                    @if($r->penyetuju)
                        <div class="text-[11px] text-zinc-500">
                            Diproses oleh <strong>{{ $r->penyetuju->nama }}</strong>: "{{ $r->catatan_pemilik }}"
                        </div>
                    @endif

                    @if($r->status === 'menunggu' && auth()->user()->isPemilik())
                        <form method="POST" action="{{ route('retur.verifikasi', $r) }}" class="mt-3 pt-3 border-t border-zinc-200 flex flex-wrap gap-2 items-center">
                            @csrf
                            <select name="keputusan" class="shadcn-input w-auto py-1.5 text-xs">
                                <option value="disetujui">Setujui Retur</option>
                                <option value="ditolak">Tolak Retur</option>
                            </select>
                            <input type="text" name="catatan_pemilik" required placeholder="Catatan persetujuan pemilik..."
                                   class="shadcn-input flex-1 min-w-[200px] py-1.5 text-xs">
                            <button type="submit" class="btn-primary text-xs py-1.5 px-3">Proses</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-center text-zinc-400 py-8 text-xs">Belum ada data retur pelanggan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
