<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga_beli' => 'integer',
            'harga_jual' => 'integer',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    public function scopeStokMenipis(Builder $query): Builder
    {
        return $query->where('aktif', true)->whereColumn('stok', '<=', 'stok_minimum');
    }

    public function isStokMenipis(): bool
    {
        return $this->aktif && $this->stok <= $this->stok_minimum;
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'kode_barang', 'kode');
    }

    public function detailPenerimaan()
    {
        return $this->hasMany(DetailPenerimaan::class, 'kode_barang', 'kode');
    }
}
