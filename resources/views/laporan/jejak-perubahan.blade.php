@extends('layouts.app')

@section('title', 'Jejak Perubahan (Audit Trail)')
@section('header', 'Jejak Perubahan Sistem (Audit Trail)')

@section('content')
<div class="shadcn-card p-5">
    <p class="text-xs text-zinc-500 mb-4">Mencatat seluruh perubahan penting: verifikasi penerimaan, persetujuan retur, penandaan duplikat, perubahan harga/status barang, dan tutup shift.</p>
    <div class="overflow-x-auto border border-zinc-200 rounded-lg">
        <table class="w-full text-xs text-left">
            <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                <tr>
                    <th class="px-3 py-2.5 font-medium">Waktu</th>
                    <th class="px-3 py-2.5 font-medium">Pengguna</th>
                    <th class="px-3 py-2.5 font-medium">Tabel & Aksi</th>
                    <th class="px-3 py-2.5 font-medium">Nilai Lama</th>
                    <th class="px-3 py-2.5 font-medium">Nilai Baru</th>
                    <th class="px-3 py-2.5 font-medium">Alasan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-3 py-2.5 whitespace-nowrap text-zinc-600">{{ $log->waktu->format('d/m/Y H:i:s') }}</td>
                        <td class="px-3 py-2.5 font-medium text-zinc-900">{{ $log->pengguna->nama ?? 'Sistem' }}</td>
                        <td class="px-3 py-2.5">
                            <span class="px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-mono text-[11px] text-zinc-700">{{ $log->tabel }}</span>
                            <div class="font-semibold text-zinc-900 mt-1">{{ $log->aksi }}</div>
                        </td>
                        <td class="px-3 py-2.5 max-w-[200px] break-all font-mono text-[10px] text-zinc-500">{{ $log->nilai_lama ?: '-' }}</td>
                        <td class="px-3 py-2.5 max-w-[200px] break-all font-mono text-[10px] text-zinc-700">{{ $log->nilai_baru ?: '-' }}</td>
                        <td class="px-3 py-2.5 max-w-xs text-zinc-700">{{ $log->alasan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-zinc-400">Belum ada catatan jejak perubahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
