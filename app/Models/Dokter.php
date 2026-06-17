<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    use HasFactory;

    protected $table = 'dokter';

    protected $fillable = [
        'nama_dokter',
        'gelar',
        'spesialisasi',
        'foto_dokter',
        'telepon',
        'bio',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    
    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }

    public function jadwalDokters()
    {
        return $this->hasMany(JadwalDokter::class);
    }

    
    public function getNamaLengkapAttribute(): string
    {
        return trim($this->gelar . ' ' . $this->nama_dokter);
    }

    public function getFotoDokterUrlAttribute(): string
    {
        if ($this->foto_dokter) {
            return asset('storage/' . $this->foto_dokter);
        }
        return asset('images/default-doctor.png');
    }
}