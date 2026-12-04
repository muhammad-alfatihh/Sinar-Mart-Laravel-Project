<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Toko Sinar Mart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-zinc-50 text-zinc-950 antialiased min-h-screen flex flex-col items-center justify-center p-4">
    <div class="w-full max-w-[400px]">
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-10 h-10 rounded-lg bg-zinc-900 text-white flex items-center justify-center mb-3 shadow-sm">
                <i data-lucide="store" class="w-5 h-5"></i>
            </div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-950">Toko Sinar Mart</h1>
            <p class="text-sm text-zinc-500 mt-1">Sistem Manajemen Inventaris, Kasir & Pelaporan</p>
        </div>

        <div class="bg-white border border-zinc-200 rounded-xl shadow-sm p-6">
            <div class="mb-5">
                <h2 class="text-base font-semibold text-zinc-950">Masuk ke akun Anda</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Masukkan username dan password sesuai hak akses Anda.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 rounded-md border border-emerald-200 bg-emerald-50 text-emerald-900 text-xs flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 rounded-md border border-red-200 bg-red-50 text-red-900 text-xs flex items-start gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="username" class="block text-xs font-medium text-zinc-900">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus
                           placeholder="owner / gudang1 / kasir1"
                           class="w-full px-3 py-2 border border-zinc-200 rounded-md text-sm text-zinc-950 placeholder:text-zinc-400 focus:outline-none focus:border-zinc-900 focus:ring-2 focus:ring-zinc-900/10">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-medium text-zinc-900">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Masukkan password"
                           class="w-full px-3 py-2 border border-zinc-200 rounded-md text-sm text-zinc-950 placeholder:text-zinc-400 focus:outline-none focus:border-zinc-900 focus:ring-2 focus:ring-zinc-900/10">
                </div>

                <div class="flex items-center">
                    <label class="inline-flex items-center gap-2 text-xs text-zinc-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                        Ingat sesi masuk
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2 px-4 bg-zinc-900 hover:bg-zinc-800 text-zinc-50 text-sm font-medium rounded-md transition flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-zinc-200">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="text-[11px] font-medium text-zinc-500">Akun Uji Cepat</span>
                    <code class="text-[11px] bg-zinc-100 border border-zinc-200 px-1.5 py-0.5 rounded text-zinc-700">password123</code>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillLogin('owner')" class="p-2 rounded-md border border-zinc-200 hover:border-zinc-900 hover:bg-zinc-50 text-left transition">
                        <div class="text-xs font-semibold text-zinc-900">Pemilik</div>
                        <div class="text-[11px] text-zinc-500 font-mono">owner</div>
                    </button>
                    <button type="button" onclick="fillLogin('gudang1')" class="p-2 rounded-md border border-zinc-200 hover:border-zinc-900 hover:bg-zinc-50 text-left transition">
                        <div class="text-xs font-semibold text-zinc-900">Gudang</div>
                        <div class="text-[11px] text-zinc-500 font-mono">gudang1</div>
                    </button>
                    <button type="button" onclick="fillLogin('kasir1')" class="p-2 rounded-md border border-zinc-200 hover:border-zinc-900 hover:bg-zinc-50 text-left transition">
                        <div class="text-xs font-semibold text-zinc-900">Kasir</div>
                        <div class="text-[11px] text-zinc-500 font-mono">kasir1</div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        function fillLogin(username) {
            document.getElementById('username').value = username;
            document.getElementById('password').value = 'password123';
        }
    </script>
</body>
</html>
