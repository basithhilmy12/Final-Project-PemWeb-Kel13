<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $dokter = Dokter::where('aktif', true)->take(6)->get();

        $berita = [
            [
                'judul'   => 'Pentingnya Pemeriksaan Kesehatan Rutin',
                'isi'     => 'Pemeriksaan kesehatan rutin sangat penting untuk mendeteksi penyakit sejak dini dan menjaga kesehatan tubuh secara menyeluruh.',
                'tanggal' => '15 Juni 2025',
                'icon'    => 'bi-heart-pulse',
            ],
            [
                'judul'   => 'Tips Menjaga Kesehatan di Musim Hujan',
                'isi'     => 'Di musim hujan, daya tahan tubuh rentan menurun. Pastikan selalu mengonsumsi vitamin C, menjaga kebersihan tangan, dan memakai pakaian hangat.',
                'tanggal' => '10 Juni 2025',
                'icon'    => 'bi-cloud-rain',
            ],
            [
                'judul'   => 'Manfaat Olahraga 30 Menit Setiap Hari',
                'isi'     => 'Olahraga ringan selama 30 menit setiap hari terbukti dapat mengurangi risiko penyakit jantung, diabetes, dan meningkatkan kesehatan mental.',
                'tanggal' => '5 Juni 2025',
                'icon'    => 'bi-bicycle',
            ],
        ];

        $carousel = [
            [
                'judul'    => 'Selamat Datang di Klinik Sehat',
                'subjudul' => 'Layanan kesehatan terpercaya untuk keluarga Anda',
                'warna'    => '#0d6efd',
            ],
            [
                'judul'    => 'Dokter Spesialis Berpengalaman',
                'subjudul' => 'Tim dokter kami siap melayani dengan profesional',
                'warna'    => '#198754',
            ],
            [
                'judul'    => 'Reservasi Online Mudah & Cepat',
                'subjudul' => 'Daftar sekarang dan dapatkan layanan terbaik',
                'warna'    => '#0dcaf0',
            ],
        ];

        return view('home.index', compact('dokter', 'berita', 'carousel'));
    }

    public function daftarDokter()
    {
        $dokter = Dokter::where('aktif', true)->paginate(9);
        return view('home.dokter', compact('dokter'));
    }
}
