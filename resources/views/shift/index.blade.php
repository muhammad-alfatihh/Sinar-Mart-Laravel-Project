@extends('layouts.app')

@section('title', 'Shift & Tutup Kasir')
@section('header', 'Shift Kasir & Rekonsiliasi Tutup Kasir (P6)')

@section('content')
@if(auth()->user()->isKasir() || auth()->user()->isPemilik())
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        @if(! $activeShift)
            <div class="shadcn-card p-5">
                <div class="flex items-center gap-2 mb-1">
                    <i data-lucide="unlock" class="w-4 h-4 text-zinc-700"></i>
                    <h3 class="text-sm font-semibold text-zinc-950">Buka Shift Kasir Baru</h3>
                </div>
                <p class="text-xs text-zinc-500 mb-4">Aturan 9: Satu kasir hanya boleh memiliki satu shift terbuka pada satu waktu.</p>
                <form method="POST" action="{{ route('shift.buka') }}" class="space-y-3">
                    @csrf
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Pilih Shift *</label>
                        <select name="nama_shift" required class="shadcn-input">
                            <option value="Shift 1 (07:00 - 14:00)">Shift 1 (07:00 &ndash; 14:00 WIB)</option>
                            <option value="Shift 2 (14:00 - 21:00)">Shift 2 (14:00 &ndash; 21:00 WIB)</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Modal Awal Laci Kas (Rp) *</label>
                        <input type="number" name="modal_awal" value="200000" min="0" required class="shadcn-input">
                    </div>
                    <button type="submit" class="btn-primary">
                        <i data-lucide="play" class="w-4 h-4"></i> Buka Shift Sekarang
                    </button>
                </form>
            </div>
        @else
            <div class="shadcn-card p-5 lg:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-100 text-emerald-800">SHIFT AKTIF</span>
                        <h3 class="font-semibold text-base text-zinc-950 mt-1">{{ $activeShift->nama_shift }} &mdash; {{ auth()->user()->nama }}</h3>
                        <p class="text-xs text-zinc-500">Dibuka: {{ $activeShift->waktu_buka->format('d/m/Y H:i') }}</p>
                    </div>
                    <a href="{{ route('pos.index') }}" class="btn-outline text-xs py-1.5 px-3">
                        <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i> Ke POS Kasir
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-5 text-xs">
                    <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200">
                        <div class="text-zinc-500">Modal Awal</div>
                        <div class="font-semibold text-sm text-zinc-950 mt-0.5">Rp{{ number_format($activeShift->modal_awal, 0, ',', '.') }}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200">
                        <div class="text-zinc-500">Penjualan Tunai</div>
                        <div class="font-semibold text-sm text-zinc-950 mt-0.5">Rp{{ number_format($activeRingkasan['total_tunai'], 0, ',', '.') }}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200">
                        <div class="text-zinc-500">QRIS</div>
                        <div class="font-semibold text-sm text-zinc-950 mt-0.5">Rp{{ number_format($activeRingkasan['total_qris'], 0, ',', '.') }}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200">
                        <div class="text-zinc-500">Transfer Bank</div>
                        <div class="font-semibold text-sm text-zinc-950 mt-0.5">Rp{{ number_format($activeRingkasan['total_transfer'], 0, ',', '.') }}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200">
                        <div class="text-emerald-700 font-medium">Uang Seharusnya</div>
                        <div class="font-bold text-sm text-emerald-800 mt-0.5">Rp{{ number_format($activeRingkasan['uang_seharusnya'], 0, ',', '.') }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('shift.tutup', $activeShift) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-zinc-200 pt-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Uang Fisik di Laci Kas (Rp) *</label>
                        <input type="number" name="uang_fisik" min="0" required placeholder="Hitung total uang tunai di laci" class="shadcn-input">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Pengeluaran Kas Laci (Rp, opsional)</label>
                        <input type="number" name="pengeluaran_kas" value="0" min="0" class="shadcn-input">
                        <label class="inline-flex items-center gap-1.5 text-xs text-zinc-600 mt-1 cursor-pointer">
                            <input type="checkbox" name="izin_pengeluaran_pemilik" value="1" class="rounded border-zinc-300">
                            Pengeluaran ini sudah mendapat izin Pemilik
                        </label>
                    </div>
                    <div class="sm:col-span-2 space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Catatan Klarifikasi (jika ada selisih / pengeluaran)</label>
                        <input type="text" name="catatan_klarifikasi" placeholder="Contoh: Pengeluaran beli plastik Rp5.000 dengan izin Pemilik" class="shadcn-input">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" onclick="return confirm('Setelah ditutup, rekap shift akan dikunci dan tidak dapat diubah. Lanjutkan?')" class="btn-destructive">
                            <i data-lucide="lock" class="w-4 h-4"></i> Tutup & Kunci Shift
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
@endif

<div class="shadcn-card p-5">
    <div class="flex items-center gap-2 mb-4">
        <i data-lucide="clipboard-check" class="w-4 h-4 text-zinc-700"></i>
        <h3 class="text-sm font-semibold text-zinc-950">Ringkasan Tutup Shift & Rekonsiliasi Kas</h3>
    </div>
    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">Kasir & Shift</th>
                    <th class="px-3 py-2.5 font-medium text-right">Modal Awal</th>
                    <th class="px-3 py-2.5 font-medium text-right">Tunai / QRIS / Transfer</th>
                    <th class="px-3 py-2.5 font-medium text-right">Uang Seharusnya</th>
                    <th class="px-3 py-2.5 font-medium text-right">Uang Fisik</th>
                    <th class="px-3 py-2.5 font-medium text-right">Selisih</th>
                    <th class="px-3 py-2.5 font-medium">Status</th>
                    <th class="px-3 py-2.5 font-medium">Catatan Klarifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($shifts as $s)
                    <tr class="hover:bg-zinc-50/70 {{ $s->selisih !== null && $s->selisih != 0 ? 'bg-red-50/30' : '' }}">
                        <td class="px-3 py-2.5">
                            <div class="font-semibold text-zinc-900">{{ $s->kasir->nama }}</div>
                            <div class="text-zinc-500">{{ $s->nama_shift }}</div>
                            <div class="text-[11px] text-zinc-400">
                                {{ $s->waktu_buka->format('d/m/Y H:i') }} &mdash; {{ $s->waktu_tutup ? $s->waktu_tutup->format('H:i') : 'Aktif' }}
                            </div>
                        </td>
                        <td class="px-3 py-2.5 text-right text-zinc-700">Rp{{ number_format($s->modal_awal, 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 text-right">
                            <div class="text-zinc-900">Tunai: Rp{{ number_format($s->ringkasan_data['total_tunai'], 0, ',', '.') }}</div>
                            <div class="text-zinc-500">QRIS: Rp{{ number_format($s->ringkasan_data['total_qris'], 0, ',', '.') }}</div>
                            <div class="text-zinc-500">Trf: Rp{{ number_format($s->ringkasan_data['total_transfer'], 0, ',', '.') }}</div>
                        </td>
                        <td class="px-3 py-2.5 text-right font-semibold text-zinc-900">Rp{{ number_format($s->ringkasan_data['uang_seharusnya'], 0, ',', '.') }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-zinc-900">{{ $s->uang_fisik !== null ? 'Rp' . number_format($s->uang_fisik, 0, ',', '.') : '-' }}</td>
                        <td class="px-3 py-2.5 text-right font-bold {{ $s->selisih < 0 ? 'text-red-600' : ($s->selisih > 0 ? 'text-amber-600' : 'text-emerald-600') }}">
                            {{ $s->selisih !== null ? 'Rp' . number_format($s->selisih, 0, ',', '.') : '-' }}
                        </td>
                        <td class="px-3 py-2.5">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium {{ $s->terkunci ? 'bg-zinc-900 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                                <i data-lucide="{{ $s->terkunci ? 'lock' : 'unlock' }}" class="w-3 h-3"></i>
                                {{ $s->terkunci ? 'Terkunci' : 'Terbuka' }}
                            </span>
                        </td>
                        <td class="px-3 py-2.5 max-w-xs">
                            <div class="text-zinc-700">{{ $s->catatan_klarifikasi ?: '-' }}</div>
                            @if(auth()->user()->isPemilik() && $s->terkunci)
                                <form method="POST" action="{{ route('shift.klarifikasi', $s) }}" class="mt-2 flex gap-1.5">
                                    @csrf
                                    <input type="text" name="catatan_klarifikasi" placeholder="Tambah klarifikasi pemilik..." required
                                           class="shadcn-input py-1 px-2 text-[11px]">
                                    <button type="submit" class="btn-primary text-[11px] py-1 px-2.5 shrink-0">Simpan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-6 text-center text-zinc-400">Belum ada riwayat shift.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
