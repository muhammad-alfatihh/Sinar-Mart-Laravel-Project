<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->aktif) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'username' => 'Akun Anda sedang dinonaktifkan. Hubungi Pemilik.',
            ]);
        }

        if (! in_array($user->peran, $roles, true)) {
            $message = 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            return Inertia::render('Errors/Forbidden', [
                'message' => $message,
            ])->toResponse($request)->setStatusCode(403);
        }

        return $next($request);
    }
}
