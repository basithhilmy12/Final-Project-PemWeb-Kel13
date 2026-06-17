<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Buat Role ----
        $roles = [
            'Admin Klinik',
            'Petugas Pendaftaran',
            'Petugas Keuangan',
            'Pasien',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // ---- Admin Klinik ----
        $admin = User::firstOrCreate(
            ['email' => 'admin@klinik.com'],
            [
                'name'     => 'Admin Klinik',
                'password' => Hash::make('password'),
            ]
        );
        $admin->syncRoles(['Admin Klinik']);

        // ---- Petugas Pendaftaran ----
        $petugasDaftar = User::firstOrCreate(
            ['email' => 'pendaftaran@klinik.com'],
            [
                'name'     => 'Petugas Pendaftaran',
                'password' => Hash::make('password'),
            ]
        );
        $petugasDaftar->syncRoles(['Petugas Pendaftaran']);

        // ---- Petugas Keuangan ----
        $petugasKeuangan = User::firstOrCreate(
            ['email' => 'keuangan@klinik.com'],
            [
                'name'     => 'Petugas Keuangan',
                'password' => Hash::make('password'),
            ]
        );
        $petugasKeuangan->syncRoles(['Petugas Keuangan']);

        // ---- Pasien Demo ----
        $userPasien = User::firstOrCreate(
            ['email' => 'pasien@demo.com'],
            [
                'name'     => 'Budi Santoso',
                'password' => Hash::make('password'),
            ]
        );
        $userPasien->syncRoles(['Pasien']);

        $pasien = Pasien::firstOrCreate(
            ['user_id' => $userPasien->id],
            [
                'nama_lengkap'  => 'Budi Santoso',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '1990-05-15',
                'nik'           => '3201234567890001',
                'nomor_bpjs'    => '0001234567890',
                'telepon'       => '081234567890',
                'golongan_darah'=> 'A',
                'alamat'        => 'Jl. Mawar No. 10, Jakarta Selatan',
            ]
        );

        // ---- Data Dokter ----
        $dokterData = [
            [
                'nama_dokter'  => 'Ahmad Fauzi',
                'gelar'        => 'dr.',
                'spesialisasi' => 'Dokter Umum',
                'telepon'      => '081100001111',
                'bio'          => 'Dokter umum berpengalaman 10 tahun dalam bidang pelayanan kesehatan primer.',
                'aktif'        => true,
            ],
            [
                'nama_dokter'  => 'Siti Rahayu',
                'gelar'        => 'dr. Sp.A',
                'spesialisasi' => 'Dokter Spesialis Anak',
                'telepon'      => '081100002222',
                'bio'          => 'Spesialis anak dengan pengalaman menangani berbagai penyakit pediatri.',
                'aktif'        => true,
            ],
            [
                'nama_dokter'  => 'Bambang Wijaya',
                'gelar'        => 'drg.',
                'spesialisasi' => 'Dokter Gigi',
                'telepon'      => '081100003333',
                'bio'          => 'Dokter gigi spesialis dengan keahlian dalam estetika dan bedah gigi.',
                'aktif'        => true,
            ],
            [
                'nama_dokter'  => 'Dewi Lestari',
                'gelar'        => 'dr. Sp.PD',
                'spesialisasi' => 'Dokter Penyakit Dalam',
                'telepon'      => '081100004444',
                'bio'          => 'Spesialis penyakit dalam dengan fokus pada diabetes dan hipertensi.',
                'aktif'        => true,
            ],
            [
                'nama_dokter'  => 'Hendra Putra',
                'gelar'        => 'dr. Sp.OG',
                'spesialisasi' => 'Dokter Kandungan',
                'telepon'      => '081100005555',
                'bio'          => 'Spesialis obstetri dan ginekologi berpengalaman dalam penanganan kehamilan.',
                'aktif'        => true,
            ],
        ];

        $dokterList = [];
        foreach ($dokterData as $data) {
            $dokterList[] = Dokter::firstOrCreate(['nama_dokter' => $data['nama_dokter']], $data);
        }

        // ---- Sample Reservasi ----
        $reservasi1 = Reservasi::firstOrCreate(
            [
                'pasien_id'         => $pasien->id,
                'dokter_id'         => $dokterList[0]->id,
                'tanggal_reservasi' => now()->addDays(2)->format('Y-m-d'),
            ],
            [
                'jam_reservasi' => '09:00:00',
                'jenis_layanan' => 'Non-BPJS',
                'keluhan'       => 'Demam dan batuk sejak 3 hari',
                'status'        => 'Dikonfirmasi',
            ]
        );

        $reservasi2 = Reservasi::firstOrCreate(
            [
                'pasien_id'         => $pasien->id,
                'dokter_id'         => $dokterList[1]->id,
                'tanggal_reservasi' => now()->subDays(5)->format('Y-m-d'),
            ],
            [
                'jam_reservasi'      => '10:00:00',
                'jenis_layanan'      => 'BPJS',
                'nomor_bpjs_rujukan' => '0001234567890',
                'keluhan'            => 'Konsultasi rutin',
                'status'             => 'Selesai',
            ]
        );

        // ---- Sample Pembayaran ----
        Pembayaran::firstOrCreate(
            ['reservasi_id' => $reservasi2->id],
            [
                'jumlah_tagihan'    => 50000,
                'metode_pembayaran' => 'BPJS',
                'status_pembayaran' => 'Lunas',
                'tanggal_bayar'     => now()->subDays(5),
                'keterangan'        => 'Pembayaran via BPJS Kesehatan',
            ]
        );

        $this->command->info('✅  Database seeded berhasil!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin Klinik',        'admin@klinik.com',        'password'],
                ['Petugas Pendaftaran', 'pendaftaran@klinik.com',  'password'],
                ['Petugas Keuangan',    'keuangan@klinik.com',     'password'],
                ['Pasien (Demo)',        'pasien@demo.com',          'password'],
            ]
        );
    }
}
