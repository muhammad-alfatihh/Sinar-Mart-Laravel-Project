<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class JejakPerubahan extends Model
{
    protected $table = 'jejak_perubahan';

    protected $fillable = [
        'waktu',
        'pengguna_id',
        'tabel',
        'aksi',
        'nilai_lama',
        'nilai_baru',
        'alasan',
    ];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public static function catat(
        string $tabel,
        string $aksi,
        mixed $nilaiLama = null,
        mixed $nilaiBaru = null,
        ?string $alasan = null,
        ?int $penggunaId = null
    ): self {
        return self::create([
            'waktu' => now(),
            'pengguna_id' => $penggunaId ?? Auth::id(),
            'tabel' => $tabel,
            'aksi' => $aksi,
            'nilai_lama' => is_array($nilaiLama) ? json_encode($nilaiLama, JSON_UNESCAPED_UNICODE) : $nilaiLama,
            'nilai_baru' => is_array($nilaiBaru) ? json_encode($nilaiBaru, JSON_UNESCAPED_UNICODE) : $nilaiBaru,
            'alasan' => $alasan,
        ]);
    }
}
