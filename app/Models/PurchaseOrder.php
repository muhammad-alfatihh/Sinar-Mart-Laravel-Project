<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_order';

    protected $fillable = [
        'no_po',
        'pemasok_id',
        'tanggal',
        'status',
        'catatan',
        'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'pemasok_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(Pengguna::class, 'dibuat_oleh');
    }

    public function details()
    {
        return $this->hasMany(DetailPurchaseOrder::class, 'purchase_order_id');
    }

    public static function generateNoPo(?string $date = null): string
    {
        $tgl = $date ? date('Ymd', strtotime($date)) : now()->format('Ymd');
        $prefix = "PO-{$tgl}-";
        $last = self::where('no_po', 'like', "{$prefix}%")->orderByDesc('no_po')->first();
        $nextNumber = $last ? ((int) substr($last->no_po, -4)) + 1 : 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
