@extends('layouts.app')

@section('title', 'Catat Penerimaan Barang')
@section('header', 'Catat Penerimaan Barang Masuk (P2)')

@section('content')
<div class="max-w-4xl shadcn-card p-6">
    <div class="mb-5 p-3.5 rounded-lg border border-amber-200 bg-amber-50/70 text-xs text-amber-950 flex items-start gap-2.5">
        <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
        <div>
            <strong>Catatan Penting (Bukti Kejadian 3 &amp; Tugas 3):</strong> Penerimaan barang yang dicatat akan berstatus <strong>Menunggu Verifikasi Pemilik</strong> dan <strong>belum menambah stok jual</strong> hingga disetujui oleh Pemilik.
        </div>
    </div>

    <form method="POST" action="{{ route('penerimaan.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">No Faktur Pemasok *</label>
                <input type="text" name="no_faktur" value="{{ old('no_faktur', 'FKT-' . now()->format('Ymd') . '-' . rand(100,999)) }}" required class="shadcn-input font-mono">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Referensi PO (Opsional)</label>
                <select name="purchase_order_id" class="shadcn-input">
                    <option value="">-- Tanpa PO --</option>
                    @foreach($pos as $po)
                        <option value="{{ $po->id }}" {{ old('purchase_order_id', $selectedPoId) == $po->id ? 'selected' : '' }}>
                            {{ $po->no_po }} &mdash; {{ $po->pemasok->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Tanggal Penerimaan *</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="shadcn-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Pemasok *</label>
                <select name="pemasok_id" required class="shadcn-input">
                    <option value="">-- Pilih Pemasok --</option>
                    @foreach($pemasoks as $p)
                        <option value="{{ $p->id }}" {{ old('pemasok_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Status Pembayaran *</label>
                <select name="status_bayar" id="statusBayar" onchange="toggleJatuhTempo()" required class="shadcn-input">
                    <option value="tunai" {{ old('status_bayar') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="utang_dagang" {{ old('status_bayar') === 'utang_dagang' ? 'selected' : '' }}>Utang Dagang (Kredit / Tempo)</option>
                </select>
            </div>
            <div id="jatuhTempoWrap" class="space-y-1.5 {{ old('status_bayar') === 'utang_dagang' ? '' : 'hidden' }}">
                <label class="block text-xs font-medium text-zinc-900">Tanggal Jatuh Tempo *</label>
                <input type="date" name="jatuh_tempo" id="jatuhTempoInput" value="{{ old('jatuh_tempo', now()->addDays(30)->toDateString()) }}" class="shadcn-input">
            </div>
        </div>

        <div class="pt-2">
            <div class="flex items-center justify-between mb-2">
                <label class="text-xs font-medium text-zinc-900">Rincian Pengecekan Fisik Barang (Baik + Rusak = Faktur) *</label>
                <button type="button" onclick="addPenerimaanRow()" class="btn-outline text-xs py-1 px-2.5">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Barang
                </button>
            </div>

            <div id="penerimaanRows" class="space-y-3">
                <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200 grid grid-cols-1 sm:grid-cols-12 gap-2.5 penerimaan-row">
                    <div class="sm:col-span-4">
                        <label class="block text-[11px] text-zinc-500 mb-1">Barang</label>
                        <select name="items[0][kode_barang]" required class="shadcn-input text-xs py-1.5">
                            @foreach($barangs as $b)
                                <option value="{{ $b->kode }}">{{ $b->kode }} &mdash; {{ $b->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] text-zinc-500 mb-1">Jml Faktur</label>
                        <input type="number" name="items[0][jumlah_faktur]" value="24" min="1" required class="shadcn-input text-xs py-1.5">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] text-emerald-700 font-medium mb-1">Jml Baik</label>
                        <input type="number" name="items[0][jumlah_baik]" value="22" min="0" required class="shadcn-input text-xs py-1.5 border-emerald-300">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] text-red-600 font-medium mb-1">Jml Rusak</label>
                        <input type="number" name="items[0][jumlah_rusak]" value="2" min="0" required class="shadcn-input text-xs py-1.5 border-red-300">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] text-zinc-500 mb-1">Catatan Kondisi</label>
                        <input type="text" name="items[0][catatan]" placeholder="Mis. 2 penyok" class="shadcn-input text-xs py-1.5">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-2.5 pt-2">
            <button type="submit" class="btn-primary">
                <i data-lucide="save" class="w-4 h-4"></i> Simpan Penerimaan
            </button>
            <a href="{{ route('penerimaan.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function toggleJatuhTempo() {
        const val = document.getElementById('statusBayar').value;
        document.getElementById('jatuhTempoWrap').classList.toggle('hidden', val !== 'utang_dagang');
    }

    let pRowIndex = 1;
    function addPenerimaanRow() {
        const container = document.getElementById('penerimaanRows');
        const first = container.querySelector('.penerimaan-row');
        const clone = first.cloneNode(true);
        clone.querySelectorAll('select, input').forEach(el => {
            el.name = el.name.replace(/\[\d+\]/, `[${pRowIndex}]`);
            if (el.type === 'text') el.value = '';
        });
        container.appendChild(clone);
        pRowIndex++;
    }
</script>
@endpush
