<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasi';

    protected $fillable = [
        'dokter_id',
        'pasien_id',
        'tanggal_reservasi',
        'jam_reservasi',
        'jenis_layanan',
        'status',
    ];

    protected $casts = [
        'tanggal_reservasi' => 'date',
        'jam_reservasi' => 'datetime:H:i',
    ];

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalDokter::class, 'dokter_id', 'dokter_id');
    }
}