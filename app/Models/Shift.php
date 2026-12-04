<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $table = 'shift';

    protected $fillable = [
        'kasir_id',
        'nama_shift',
        'waktu_buka',
        'waktu_tutup',
        'modal_awal',
        'pengeluaran_kas',
        'izin_pengeluaran_pemilik',
        'uang_fisik',
        'selisih',
        'terkunci',
        'catatan_klarifikasi',
    ];

    protected function casts(): array
    {
        return [
            'waktu_buka' => 'datetime',
            'waktu_tutup' => 'datetime',
            'modal_awal' => 'integer',
            'pengeluaran_kas' => 'integer',
            'izin_pengeluaran_pemilik' => 'boolean',
            'uang_fisik' => 'integer',
            'selisih' => 'integer',
            'terkunci' => 'boolean',
        ];
    }

    public function kasir()
    {
        return $this->belongsTo(Pengguna::class, 'kasir_id');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'shift_id');
    }

    public function transaksiValid()
    {
        return $this->transaksi()->where('status', 'lunas');
    }

    public function ringkasan(): array
    {
        $allValid = $this->transaksi()->where('status', 'lunas')->get();

        // Filter out suspected duplicates if not yet marked, or include all lunas for system tally
        $totalTunai = $allValid->where('metode_bayar', 'tunai')->sum('total');
        $totalQris = $allValid->where('metode_bayar', 'qris')->sum('total');
        $totalTransfer = $allValid->where('metode_bayar', 'transfer')->sum('total');
        $jumlahTransaksi = $allValid->count();

        // Uang seharusnya di laci = modal_awal + penjualan tunai - pengeluaran_kas (jika berizin)
        $uangSeharusnya = $this->modal_awal + $totalTunai - ($this->izin_pengeluaran_pemilik ? $this->pengeluaran_kas : 0);

        return [
            'jumlah_transaksi' => $jumlahTransaksi,
            'total_tunai' => $totalTunai,
            'total_qris' => $totalQris,
            'total_transfer' => $totalTransfer,
            'total_penjualan' => $totalTunai + $totalQris + $totalTransfer,
            'uang_seharusnya' => $uangSeharusnya,
        ];
    }
}
