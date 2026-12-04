<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retur extends Model
{
    protected $table = 'retur';

    protected $fillable = [
        'no_retur',
        'transaksi_id',
        'kode_barang',
        'jumlah',
        'alasan',
        'tindakan',
        'layak_jual',
        'nilai_retur',
        'status',
        'diajukan_oleh',
        'disetujui_oleh',
        'catatan_pemilik',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'layak_jual' => 'boolean',
            'nilai_retur' => 'integer',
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

    public function pengaju()
    {
        return $this->belongsTo(Pengguna::class, 'diajukan_oleh');
    }

    public function penyetuju()
    {
        return $this->belongsTo(Pengguna::class, 'disetujui_oleh');
    }

    public static function generateNoRetur(): string
    {
        $tgl = now()->format('Ymd');
        $prefix = "RTR-{$tgl}-";
        $last = self::where('no_retur', 'like', "{$prefix}%")->orderByDesc('no_retur')->first();
        $nextNumber = $last ? ((int) substr($last->no_retur, -4)) + 1 : 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
