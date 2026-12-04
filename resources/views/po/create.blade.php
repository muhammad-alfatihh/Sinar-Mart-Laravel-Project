@extends('layouts.app')

@section('title', 'Buat Purchase Order')
@section('header', 'Buat Purchase Order (PO) Baru')

@section('content')
<div class="max-w-3xl shadcn-card p-6">
    <form method="POST" action="{{ route('po.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Pemasok (12 Pemasok Tetap) *</label>
                <select name="pemasok_id" required class="shadcn-input">
                    <option value="">-- Pilih Pemasok --</option>
                    @foreach($pemasoks as $p)
                        <option value="{{ $p->id }}" {{ old('pemasok_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }} ({{ $p->kategori_produk }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-zinc-900">Tanggal PO *</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="shadcn-input">
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="block text-xs font-medium text-zinc-900">Daftar Barang yang Dipesan *</label>
                <button type="button" onclick="addPoRow()" class="btn-outline text-xs py-1 px-2.5">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Baris
                </button>
            </div>
            <div id="poRows" class="space-y-2">
                <div class="grid grid-cols-12 gap-2 items-center po-row">
                    <div class="col-span-8">
                        <select name="items[0][kode_barang]" required class="shadcn-input text-xs">
                            @foreach($barangs as $b)
                                <option value="{{ $b->kode }}" {{ $preselectedKode === $b->kode ? 'selected' : '' }}>
                                    {{ $b->kode }} &mdash; {{ $b->nama }} (Stok: {{ $b->stok }} / Min: {{ $b->stok_minimum }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-3">
                        <input type="number" name="items[0][jumlah_pesan]" value="24" min="1" required placeholder="Qty" class="shadcn-input text-xs">
                    </div>
                    <div class="col-span-1 text-right">
                        <button type="button" onclick="this.closest('.po-row').remove()" class="p-1.5 text-zinc-400 hover:text-red-600 rounded">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-medium text-zinc-900">Catatan</label>
            <textarea name="catatan" rows="2" placeholder="Catatan tambahan untuk pemasok..." class="shadcn-input">{{ old('catatan') }}</textarea>
        </div>

        <div class="flex gap-2.5 pt-2">
            <button type="submit" class="btn-primary">
                <i data-lucide="send" class="w-4 h-4"></i> Terbitkan PO
            </button>
            <a href="{{ route('po.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let poRowIndex = 1;
    function addPoRow() {
        const container = document.getElementById('poRows');
        const first = container.querySelector('.po-row');
        const clone = first.cloneNode(true);
        clone.querySelectorAll('select, input').forEach(el => {
            el.name = el.name.replace(/\[\d+\]/, `[${poRowIndex}]`);
            if (el.tagName === 'INPUT') el.value = 10;
        });
        container.appendChild(clone);
        lucide.createIcons();
        poRowIndex++;
    }
</script>
@endpush
