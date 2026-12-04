<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    protected $table = 'pemasok';

    protected $fillable = [
        'nama',
        'kontak',
        'alamat',
        'kategori_produk',
    ];

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'pemasok_id');
    }

    public function penerimaan()
    {
        return $this->hasMany(Penerimaan::class, 'pemasok_id');
    }
}
