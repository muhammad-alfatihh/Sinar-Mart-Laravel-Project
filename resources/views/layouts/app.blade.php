<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Sinar Mart') — Sistem Manajemen & Kasir</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        border: '#e4e4e7',
                        input: '#e4e4e7',
                        ring: '#18181b',
                        background: '#ffffff',
                        foreground: '#09090b',
                        primary: {
                            DEFAULT: '#18181b',
                            foreground: '#fafafa',
                        },
                        secondary: {
                            DEFAULT: '#f4f4f5',
                            foreground: '#18181b',
                        },
                        muted: {
                            DEFAULT: '#f4f4f5',
                            foreground: '#71717a',
                        },
                        accent: {
                            DEFAULT: '#f4f4f5',
                            foreground: '#18181b',
                        },
                        destructive: {
                            DEFAULT: '#dc2626',
                            foreground: '#fafafa',
                        },
                    },
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        .shadcn-card {
            background: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.03);
        }
        .shadcn-input {
            width: 100%;
            border-radius: 0.375rem;
            border: 1px solid #e4e4e7;
            background-color: #ffffff;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.25rem;
            color: #09090b;
            transition: border-color 150ms, box-shadow 150ms;
        }
        .shadcn-input:focus {
            outline: none;
            border-color: #18181b;
            box-shadow: 0 0 0 2px rgb(24 24 27 / 0.12);
        }
        .shadcn-input:disabled, .shadcn-input[readonly] {
            background-color: #f4f4f5;
            color: #71717a;
            cursor: not-allowed;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 0.375rem;
            background-color: #18181b;
            color: #fafafa;
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            transition: background-color 150ms;
        }
        .btn-primary:hover { background-color: #27272a; }
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 0.375rem;
            background-color: #f4f4f5;
            color: #18181b;
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            transition: background-color 150ms;
        }
        .btn-secondary:hover { background-color: #e4e4e7; }
        .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 0.375rem;
            border: 1px solid #e4e4e7;
            background-color: #ffffff;
            color: #18181b;
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            transition: background-color 150ms;
        }
        .btn-outline:hover { background-color: #f4f4f5; }
        .btn-destructive {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 0.375rem;
            background-color: #dc2626;
            color: #fafafa;
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            transition: background-color 150ms;
        }
        .btn-destructive:hover { background-color: #b91c1c; }
        @media print {
            .no-print { display: none !important; }
            .print-full { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-zinc-50/70 text-zinc-950 antialiased min-h-screen">
@php
    $user = auth()->user();
@endphp

<div class="flex min-h-screen">
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-zinc-950/50 backdrop-blur-[1px] z-30 hidden lg:hidden no-print"></div>

    <!-- Shadcn-style Sidebar -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white border-r border-zinc-200 text-zinc-900 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 no-print">
        <div class="h-14 px-4 border-b border-zinc-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-md bg-zinc-900 text-white flex items-center justify-center">
                    <i data-lucide="store" class="w-4 h-4"></i>
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-semibold tracking-tight text-zinc-950">Sinar Mart</div>
                    <div class="text-[11px] text-zinc-500">POS & Inventaris</div>
                </div>
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden p-1 rounded-md text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <nav class="flex-1 p-3 space-y-1 overflow-y-auto text-[13px]">
            @php
                $navBase = 'flex items-center gap-2.5 px-2.5 py-2 rounded-md font-medium transition-colors';
                $navActive = 'bg-zinc-900 text-zinc-50';
                $navIdle = 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950';
            @endphp

            <div class="px-2.5 pt-2 pb-1 text-[11px] font-medium text-zinc-400">Ringkasan</div>
            @if($user->isPemilik())
                <a href="{{ route('dashboard.pemilik') }}" class="{{ $navBase }} {{ request()->routeIs('dashboard.pemilik') ? $navActive : $navIdle }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i> Dashboard Pemilik
                </a>
            @elseif($user->isAdminGudang())
                <a href="{{ route('dashboard.gudang') }}" class="{{ $navBase }} {{ request()->routeIs('dashboard.gudang') ? $navActive : $navIdle }}">
                    <i data-lucide="warehouse" class="w-4 h-4 shrink-0"></i> Dashboard Gudang
                </a>
            @elseif($user->isKasir())
                <a href="{{ route('dashboard.kasir') }}" class="{{ $navBase }} {{ request()->routeIs('dashboard.kasir') ? $navActive : $navIdle }}">
                    <i data-lucide="monitor" class="w-4 h-4 shrink-0"></i> Dashboard Kasir
                </a>
            @endif

            @if($user->isAdminGudang() || $user->isPemilik())
                <div class="px-2.5 pt-4 pb-1 text-[11px] font-medium text-zinc-400">Gudang & Inventaris</div>
                <a href="{{ route('barang.index') }}" class="{{ $navBase }} {{ request()->routeIs('barang.index', 'barang.create', 'barang.edit') ? $navActive : $navIdle }}">
                    <i data-lucide="package" class="w-4 h-4 shrink-0"></i> Master Barang & Harga
                </a>
                <a href="{{ route('barang.stok-menipis') }}" class="{{ $navBase }} {{ request()->routeIs('barang.stok-menipis') ? $navActive : $navIdle }}">
                    <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i> Peringatan Stok Menipis
                </a>
                <a href="{{ route('po.index') }}" class="{{ $navBase }} {{ request()->routeIs('po.*') ? $navActive : $navIdle }}">
                    <i data-lucide="clipboard-list" class="w-4 h-4 shrink-0"></i> Purchase Order (PO)
                </a>
                <a href="{{ route('penerimaan.index') }}" class="{{ $navBase }} {{ request()->routeIs('penerimaan.*') ? $navActive : $navIdle }}">
                    <i data-lucide="truck" class="w-4 h-4 shrink-0"></i> Penerimaan & Utang
                </a>
            @endif

            @if($user->isKasir() || $user->isPemilik())
                <div class="px-2.5 pt-4 pb-1 text-[11px] font-medium text-zinc-400">Kasir & Transaksi</div>
                <a href="{{ route('pos.index') }}" class="{{ $navBase }} {{ request()->routeIs('pos.*') ? $navActive : $navIdle }}">
                    <i data-lucide="shopping-cart" class="w-4 h-4 shrink-0"></i> Kasir / POS Penjualan
                </a>
                <a href="{{ route('shift.index') }}" class="{{ $navBase }} {{ request()->routeIs('shift.*') ? $navActive : $navIdle }}">
                    <i data-lucide="clock" class="w-4 h-4 shrink-0"></i> Shift & Tutup Kasir
                </a>
                <a href="{{ route('retur.index') }}" class="{{ $navBase }} {{ request()->routeIs('retur.*') ? $navActive : $navIdle }}">
                    <i data-lucide="rotate-ccw" class="w-4 h-4 shrink-0"></i> Retur Pelanggan
                </a>
            @endif

            @if($user->isPemilik())
                <div class="px-2.5 pt-4 pb-1 text-[11px] font-medium text-zinc-400">Pemilik & Laporan</div>
                <a href="{{ route('transaksi.index') }}" class="{{ $navBase }} {{ request()->routeIs('transaksi.index') ? $navActive : $navIdle }}">
                    <i data-lucide="shield-alert" class="w-4 h-4 shrink-0"></i> Status & Cek Duplikat
                </a>
                <a href="{{ route('laporan.penjualan') }}" class="{{ $navBase }} {{ request()->routeIs('laporan.penjualan') ? $navActive : $navIdle }}">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0"></i> Laporan Penjualan
                </a>
                <a href="{{ route('laporan.laba-kotor') }}" class="{{ $navBase }} {{ request()->routeIs('laporan.laba-kotor') ? $navActive : $navIdle }}">
                    <i data-lucide="trending-up" class="w-4 h-4 shrink-0"></i> Laba Kotor & Stok
                </a>
                <a href="{{ route('laporan.jejak') }}" class="{{ $navBase }} {{ request()->routeIs('laporan.jejak') ? $navActive : $navIdle }}">
                    <i data-lucide="history" class="w-4 h-4 shrink-0"></i> Jejak Perubahan
                </a>
            @endif
        </nav>

        <div class="p-3 border-t border-zinc-200 bg-zinc-50/60">
            <div class="flex items-center gap-2.5 mb-3 px-1">
                <div class="w-8 h-8 rounded-full bg-zinc-200 text-zinc-700 font-semibold text-xs flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($user->nama, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-zinc-900 truncate">{{ $user->nama }}</div>
                    <div class="text-[11px] text-zinc-500 truncate">{{ $user->labelPeran() }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full btn-outline text-xs py-1.5 justify-center text-zinc-700 hover:text-red-600 hover:border-red-200 hover:bg-red-50">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-14 bg-white/95 backdrop-blur border-b border-zinc-200 px-4 lg:px-6 flex items-center justify-between sticky top-0 z-20 no-print">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-md border border-zinc-200 text-zinc-700 hover:bg-zinc-100">
                    <i data-lucide="menu" class="w-4 h-4"></i>
                </button>
                <h1 class="text-sm lg:text-base font-semibold tracking-tight text-zinc-950">@yield('header', 'Toko Sinar Mart')</h1>
            </div>
            <div class="flex items-center gap-2 text-xs text-zinc-500">
                <i data-lucide="calendar" class="w-3.5 h-3.5 hidden sm:inline"></i>
                <span class="hidden sm:inline">{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-md border border-zinc-200 bg-zinc-50 text-[11px] font-medium text-zinc-700">
                    {{ $user->labelPeran() }}
                </span>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-6 max-w-[1440px] w-full mx-auto print-full">
            @if(session('success'))
                <div class="mb-4 p-3.5 rounded-lg border border-emerald-200 bg-emerald-50/70 text-emerald-900 text-sm flex items-start gap-2.5 no-print">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 mt-0.5 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 p-3.5 rounded-lg border border-zinc-200 bg-zinc-100 text-zinc-800 text-sm flex items-start gap-2.5 no-print">
                    <i data-lucide="info" class="w-4 h-4 text-zinc-600 mt-0.5 shrink-0"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3.5 rounded-lg border border-red-200 bg-red-50/80 text-red-900 text-sm flex items-start gap-2.5 no-print">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 mt-0.5 shrink-0"></i>
                    <div>
                        <div class="font-medium mb-1">Terjadi kesalahan validasi</div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs text-red-800">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    lucide.createIcons();
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.toggle('hidden');
    }
</script>
@stack('scripts')
</body>
</html>
