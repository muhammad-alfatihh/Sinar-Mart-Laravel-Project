<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenerimaan extends Model
{
    protected $table = 'detail_penerimaan';

    protected $fillable = [
        'penerimaan_id',
        'kode_barang',
        'jumlah_faktur',
        'jumlah_baik',
        'jumlah_rusak',
        'harga_beli',
        'catatan',
        'tindak_lanjut_rusak',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_faktur' => 'integer',
            'jumlah_baik' => 'integer',
            'jumlah_rusak' => 'integer',
            'harga_beli' => 'integer',
        ];
    }

    public function penerimaan()
    {
        return $this->belongsTo(Penerimaan::class, 'penerimaan_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode');
    }
}
