<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'no_transaksi',
        'kunci_idempoten',
        'shift_id',
        'kasir_id',
        'waktu',
        'subtotal',
        'diskon',
        'total',
        'metode_bayar',
        'no_referensi',
        'nominal_bayar',
        'kembalian',
        'status',
        'catatan_status',
    ];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
            'subtotal' => 'integer',
            'diskon' => 'integer',
            'total' => 'integer',
            'nominal_bayar' => 'integer',
            'kembalian' => 'integer',
        ];
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public function kasir()
    {
        return $this->belongsTo(Pengguna::class, 'kasir_id');
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    public function returs()
    {
        return $this->hasMany(Retur::class, 'transaksi_id');
    }

    public static function generateNoTransaksi(?\DateTimeInterface $waktu = null): string
    {
        $tgl = ($waktu ?? now())->format('Ymd');
        $prefix = "TRX-{$tgl}-";
        $last = self::where('no_transaksi', 'like', "{$prefix}%")->orderByDesc('no_transaksi')->first();
        $nextNumber = $last ? ((int) substr($last->no_transaksi, -4)) + 1 : 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Deteksi otomatis transaksi yang diduga duplikat:
     * rincian/total sama, kasir sama, waktu berdekatan (<= 5 menit), id berbeda.
     */
    public function isTerindikasiDuplikat(): bool
    {
        if ($this->status === 'diduga_duplikat') {
            return true;
        }

        $windowStart = $this->waktu->copy()->subMinutes(5);
        $windowEnd = $this->waktu->copy()->addMinutes(5);

        $candidates = self::with('details')
            ->where('id', '!=', $this->id)
            ->where('kasir_id', $this->kasir_id)
            ->where('total', $this->total)
            ->where('subtotal', $this->subtotal)
            ->whereBetween('waktu', [$windowStart, $windowEnd])
            ->get();

        if ($candidates->isEmpty()) {
            return false;
        }

        $thisSignature = $this->detailsSignature();

        foreach ($candidates as $candidate) {
            if ($candidate->detailsSignature() === $thisSignature) {
                return true;
            }
        }

        return false;
    }

    public function detailsSignature(): string
    {
        $details = $this->relationLoaded('details') ? $this->details : $this->details()->get();

        return $details->sortBy('kode_barang')
            ->map(fn ($d) => "{$d->kode_barang}:{$d->jumlah}:{$d->harga_satuan}")
            ->implode('|');
    }
}
