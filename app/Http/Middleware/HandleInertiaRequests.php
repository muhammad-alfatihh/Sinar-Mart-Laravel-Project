<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'nama' => $user->nama,
                    'username' => $user->username,
                    'peran' => $user->peran,
                    'label_peran' => $user->labelPeran(),
                    'is_pemilik' => $user->isPemilik(),
                    'is_admin_gudang' => $user->isAdminGudang(),
                    'is_kasir' => $user->isKasir(),
                    'is_pemasok' => $user->isPemasok(),
                    'pemasok_id' => $user->pemasok_id,
                    'pemasok_nama' => $user->pemasok?->nama,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'info' => fn () => $request->session()->get('info'),
            ],
            'today_label' => now()->translatedFormat('l, d F Y'),
        ];
    }
}
