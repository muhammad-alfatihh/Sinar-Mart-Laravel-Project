<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'username',
        'password_hash',
        'peran',
        'pemasok_id',
        'aktif',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function isPemilik(): bool
    {
        return $this->peran === 'pemilik';
    }

    public function isAdminGudang(): bool
    {
        return $this->peran === 'admin_gudang';
    }

    public function isKasir(): bool
    {
        return $this->peran === 'kasir';
    }

    public function isPemasok(): bool
    {
        return $this->peran === 'pemasok';
    }

    public function labelPeran(): string
    {
        return match ($this->peran) {
            'pemilik' => 'Pemilik (Owner)',
            'admin_gudang' => 'Admin Gudang',
            'kasir' => 'Kasir',
            'pemasok' => 'Pemasok',
            default => ucfirst($this->peran),
        };
    }

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'pemasok_id');
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class, 'kasir_id');
    }

    public function activeShift(): ?Shift
    {
        return $this->shifts()->where('terkunci', false)->whereNull('waktu_tutup')->latest('waktu_buka')->first();
    }
}
