<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';

    protected $fillable = [
        'transaksi_id',
        'kode_barang',
        'nama_barang',
        'jumlah',
        'harga_satuan',
        'harga_beli',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'integer',
            'harga_beli' => 'integer',
        ];
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode');
    }

    public function subtotal(): int
    {
        return $this->jumlah * $this->harga_satuan;
    }

    public function labaKotor(): int
    {
        return ($this->harga_satuan - $this->harga_beli) * $this->jumlah;
    }
}
