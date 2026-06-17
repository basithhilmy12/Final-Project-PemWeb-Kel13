<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Reservasi;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PasienController extends Controller
{
    /**
     * Tampilkan Halaman Dashboard Pasien
     */
    public function dashboard()
    {
        $pasien      = Auth::user()->pasien;
        
        // Mengambil 5 riwayat reservasi terakhir milik pasien
        $reservasi   = Reservasi::with(['dokter'])
            ->where('pasien_id', $pasien?->id)
            ->orderBy('tanggal_reservasi', 'desc')
            ->take(5)
            ->get();
            
        // Menghitung statistik untuk kotak info di dashboard
        $totalReservasi   = Reservasi::where('pasien_id', $pasien?->id)->count();
        $pending          = Reservasi::where('pasien_id', $pasien?->id)->where('status', 'Pending')->count();
        $dikonfirmasi     = Reservasi::where('pasien_id', $pasien?->id)->where('status', 'Dikonfirmasi')->count();

        return view('pasien.dashboard', compact('pasien', 'reservasi', 'totalReservasi', 'pending', 'dikonfirmasi'));
    }

    /**
     * Tampilkan Halaman Profil Pasien
     */
    public function profil()
    {
        $pasien = Auth::user()->pasien;
        return view('pasien.profil', compact('pasien'));
    }

    /**
     * Proses Update Data Profil Pasien (Termasuk Upload Foto)
     */
    public function updateProfil(Request $request)
    {
        $pasien = Auth::user()->pasien;

        // Validasi input form profil
        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date|before:today',
            'nik'           => 'nullable|digits:16|unique:pasien,nik,' . ($pasien?->id ?? 'NULL'),
            'nomor_bpjs'    => 'nullable|string|max:20',
            'golongan_darah'=> 'nullable|in:A,B,AB,O',
            'telepon'       => 'nullable|string|max:15',
            'alamat'        => 'nullable|string',
            'foto_profil'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except(['foto_profil', '_token', '_method']);

        // Logika upload foto profil baru dan hapus foto lama jika ada
        if ($request->hasFile('foto_profil')) {
            if ($pasien && $pasien->foto_profil) {
                Storage::disk('public')->delete($pasien->foto_profil);
            }
            $data['foto_profil'] = $request->file('foto_profil')->store('foto-pasien', 'public');
        }

        // Simpan data (Update jika sudah ada profil, Create jika user baru pertama kali isi)
        if ($pasien) {
            $pasien->update($data);
        } else {
            $pasien = Pasien::create(array_merge($data, ['user_id' => Auth::id()]));
        }

        // Sinkronisasi nama user di tabel users utama
        Auth::user()->update(['name' => $request->nama_lengkap]);

        return redirect()->route('pasien.profil')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Tampilkan Form Pembuatan Reservasi Baru
     */
    public function reservasi()
    {
        // Hanya mengambil dokter yang statusnya sedang aktif bertugas
        $dokter = Dokter::where('aktif', true)->get();
        return view('pasien.reservasi', compact('dokter'));
    }

    /**
     * Proses Simpan Data Booking Reservasi Pasien
     */
    public function storeReservasi(Request $request)
    {
        $pasien = Auth::user()->pasien;

        // Validasi input booking rujukan
        $request->validate([
            'dokter_id'           => 'required|exists:dokter,id',
            'tanggal_reservasi'   => 'required|date|after_or_equal:today',
            'jam_reservasi'       => 'required',
            'jenis_layanan'       => 'required|in:BPJS,Non-BPJS',
            'nomor_bpjs_rujukan'  => 'required_if:jenis_layanan,BPJS|nullable|string|max:30',
            'keluhan'             => 'nullable|string|max:500',
        ], [
            'nomor_bpjs_rujukan.required_if' => 'Nomor BPJS / Rujukan wajib diisi jika memilih layanan BPJS.',
        ]);

        // Cek apakah pasien sudah melengkapi data profil dasar
        if (!$pasien) {
            return redirect()->route('pasien.profil')->with('error', 'Lengkapi profil Anda terlebih dahulu sebelum membuat reservasi.');
        }

        // Cek antrean ganda (mencegah bentrok jadwal dokter di hari dan jam yang sama)
        $konflikJadwal = Reservasi::where('dokter_id', $request->dokter_id)
            ->where('tanggal_reservasi', $request->tanggal_reservasi)
            ->where('jam_reservasi', $request->jam_reservasi)
            ->whereIn('status', ['Pending', 'Dikonfirmasi'])
            ->exists();

        if ($konflikJadwal) {
            return back()->withErrors(['jam_reservasi' => 'Jadwal dokter pada jam tersebut sudah penuh. Pilih jam lain.'])->withInput();
        }

        // Buat data reservasi baru
        Reservasi::create([
            'pasien_id'           => $pasien->id,
            'dokter_id'           => $request->dokter_id,
            'tanggal_reservasi'   => $request->tanggal_reservasi,
            'jam_reservasi'       => $request->jam_reservasi,
            'jenis_layanan'       => $request->jenis_layanan,
            'nomor_bpjs_rujukan'  => $request->jenis_layanan === 'BPJS' ? $request->nomor_bpjs_rujukan : null,
            'keluhan'             => $request->keluhan,
            'status'              => 'Pending',
        ]);

        return redirect()->route('pasien.histori')->with('success', 'Reservasi berhasil dibuat! Tunggu konfirmasi dari petugas.');
    }

    /**
     * Tampilkan Riwayat/Histori Pemeriksaan Pasien (Paginasi 10 Data)
     */
    public function histori()
    {
        $pasien    = Auth::user()->pasien;
        $reservasi = Reservasi::with(['dokter', 'pembayaran'])
            ->where('pasien_id', $pasien?->id)
            ->orderBy('tanggal_reservasi', 'desc')
            ->paginate(10);

        return view('pasien.histori', compact('pasien', 'reservasi'));
    }
}