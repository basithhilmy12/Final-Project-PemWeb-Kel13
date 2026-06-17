@extends('layouts.app')
@section('title', 'Buat Reservasi')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <!-- SIDEBAR -->
        <div class="col-md-3">
            <div class="sidebar-pasien">
                <div class="text-center mb-4">
                    @php $pasien = auth()->user()->pasien; @endphp
                    @if($pasien && $pasien->foto_profil)
                        <img src="{{ asset('storage/' . $pasien->foto_profil) }}"
                             class="rounded-circle border border-3 border-primary mb-2"
                             width="80" height="80" style="object-fit:cover">
                    @else
                        <div class="rounded-circle border border-3 border-primary bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-2"
                             style="width:80px;height:80px">
                            <i class="bi bi-person-circle display-6 text-primary"></i>
                        </div>
                    @endif
                    <div class="fw-bold">{{ auth()->user()->name }}</div>
                    <small class="text-muted">Pasien</small>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="{{ route('pasien.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                    <a class="nav-link" href="{{ route('pasien.profil') }}"><i class="bi bi-person-circle me-2"></i>Edit Profil</a>
                    <a class="nav-link active" href="{{ route('pasien.reservasi') }}"><i class="bi bi-calendar-plus me-2"></i>Buat Reservasi</a>
                    <a class="nav-link" href="{{ route('pasien.histori') }}"><i class="bi bi-clock-history me-2"></i>Histori Janji</a>
                    <hr>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link text-danger border-0 bg-transparent w-100 text-start">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </nav>
            </div>
        </div>

        <!-- FORM -->
        <div class="col-md-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-calendar-plus me-2 text-primary"></i>Buat Reservasi Baru</h5>
                </div>
                <div class="card-body p-4">

                    @if(!$pasien)
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Anda harus <a href="{{ route('pasien.profil') }}" class="fw-semibold">melengkapi profil</a> terlebih dahulu sebelum membuat reservasi.
                    </div>
                    @else

                    <form action="{{ route('pasien.reservasi.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <!-- Pilih Dokter -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Pilih Dokter <span class="text-danger">*</span></label>
                                <select class="form-select @error('dokter_id') is-invalid @enderror"
                                        name="dokter_id" id="dokter_id" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    @foreach($dokter as $d)
                                    <option value="{{ $d->id }}"
                                        {{ (old('dokter_id', request('dokter')) == $d->id) ? 'selected' : '' }}>
                                        {{ $d->gelar }} {{ $d->nama_dokter }} — {{ $d->spesialisasi }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('dokter_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Tanggal & Jam -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Reservasi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_reservasi') is-invalid @enderror"
                                       name="tanggal_reservasi" value="{{ old('tanggal_reservasi') }}"
                                       min="{{ date('Y-m-d') }}" required>
                                @error('tanggal_reservasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jam Reservasi <span class="text-danger">*</span></label>
                                <select class="form-select @error('jam_reservasi') is-invalid @enderror"
                                        name="jam_reservasi" required>
                                    <option value="">-- Pilih Jam --</option>
                                    @foreach(['08:00','08:30','09:00','09:30','10:00','10:30','11:00','11:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30'] as $jam)
                                    <option value="{{ $jam }}" {{ old('jam_reservasi') === $jam ? 'selected' : '' }}>{{ $jam }} WIB</option>
                                    @endforeach
                                </select>
                                @error('jam_reservasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Jenis Layanan -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jenis Layanan <span class="text-danger">*</span></label>
                                <select class="form-select @error('jenis_layanan') is-invalid @enderror"
                                        name="jenis_layanan" id="jenisLayanan" required>
                                    <option value="">-- Pilih Layanan --</option>
                                    <option value="Non-BPJS" {{ old('jenis_layanan') === 'Non-BPJS' ? 'selected' : '' }}>Non-BPJS (Umum)</option>
                                    <option value="BPJS" {{ old('jenis_layanan') === 'BPJS' ? 'selected' : '' }}>BPJS Kesehatan</option>
                                </select>
                                @error('jenis_layanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Nomor BPJS (Conditional) -->
                            <div class="col-md-6" id="bpjsContainer" style="display: none;">
                                <label class="form-label fw-semibold">
                                    Nomor BPJS / Rujukan <span class="text-danger">*</span>
                                    <span class="badge bg-success ms-1">Wajib BPJS</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-success text-white"><i class="bi bi-shield-check"></i></span>
                                    <input type="text" class="form-control @error('nomor_bpjs_rujukan') is-invalid @enderror"
                                           name="nomor_bpjs_rujukan" id="nomorBpjs"
                                           value="{{ old('nomor_bpjs_rujukan', $pasien?->nomor_bpjs) }}"
                                           placeholder="Masukkan nomor BPJS atau surat rujukan">
                                </div>
                                @error('nomor_bpjs_rujukan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            <!-- Keluhan -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Keluhan / Catatan</label>
                                <textarea class="form-control @error('keluhan') is-invalid @enderror"
                                          name="keluhan" rows="3"
                                          placeholder="Deskripsikan keluhan atau kebutuhan Anda (opsional)">{{ old('keluhan') }}</textarea>
                                @error('keluhan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div class="alert alert-info mt-3 d-flex align-items-start gap-2">
                            <i class="bi bi-info-circle-fill mt-1"></i>
                            <div class="small">
                                <strong>Informasi:</strong> Reservasi Anda akan berstatus <strong>Pending</strong> sampai dikonfirmasi oleh petugas klinik.
                                Harap datang 10 menit sebelum jadwal yang telah ditentukan.
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary px-5 fw-semibold">
                                <i class="bi bi-calendar-check me-2"></i>Kirim Reservasi
                            </button>
                            <a href="{{ route('pasien.dashboard') }}" class="btn btn-outline-secondary px-4">Batal</a>
                        </div>
                    </form>

                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Tampilkan/sembunyikan field BPJS berdasarkan pilihan layanan
    const jenisLayananSelect = document.getElementById('jenisLayanan');
    const bpjsContainer      = document.getElementById('bpjsContainer');
    const nomorBpjsInput     = document.getElementById('nomorBpjs');

    function toggleBpjs() {
        if (jenisLayananSelect.value === 'BPJS') {
            bpjsContainer.style.display = 'block';
            if (nomorBpjsInput) nomorBpjsInput.setAttribute('required', 'required');
        } else {
            bpjsContainer.style.display = 'none';
            if (nomorBpjsInput) nomorBpjsInput.removeAttribute('required');
        }
    }

    jenisLayananSelect.addEventListener('change', toggleBpjs);

    // Trigger on page load (jika ada old input)
    toggleBpjs();
</script>
@endsection
