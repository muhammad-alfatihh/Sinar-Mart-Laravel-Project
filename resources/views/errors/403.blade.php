@extends('layouts.app')

@section('title', 'Akses Ditolak (403)')
@section('header', 'Akses Ditolak')

@section('content')
<div class="max-w-md mx-auto mt-12 shadcn-card p-8 text-center">
    <div class="w-12 h-12 rounded-full bg-red-50 border border-red-200 text-red-600 flex items-center justify-center mx-auto mb-4">
        <i data-lucide="shield-x" class="w-6 h-6"></i>
    </div>
    <h2 class="text-lg font-semibold text-zinc-950 mb-1.5">403 — Akses Ditolak</h2>
    <p class="text-sm text-zinc-500 mb-6">
        {{ $message ?? 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini' }}
    </p>
    <a href="{{ url('/') }}" class="btn-primary">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Kembali ke Dashboard
    </a>
</div>
@endsection
