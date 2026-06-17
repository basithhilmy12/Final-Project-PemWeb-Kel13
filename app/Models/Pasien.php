<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasien';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nik',
        'nomor_bpjs',
        'jenis_kelamin',
        'tanggal_lahir',
        'golongan_darah',
        'alamat',
        'telepon',
        'foto_profil',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }

    public function getFotoProfilUrlAttribute(): string
    {
        if ($this->foto_profil) {
            return asset('storage/' . $this->foto_profil);
        }
        return asset('images/default-avatar.png');
    }

    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir->age;
    }
}