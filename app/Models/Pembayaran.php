<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'reservasi_id',
        'jumlah_tagihan',
        'metode_pembayaran',
        'status_pembayaran',
        'tanggal_bayar',
        'bukti_pembayaran',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_bayar'   => 'datetime',
        'jumlah_tagihan'  => 'decimal:2',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function getJumlahTagihanFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah_tagihan, 0, ',', '.');
    }
}
