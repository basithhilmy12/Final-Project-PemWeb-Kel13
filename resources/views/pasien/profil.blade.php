@extends('layouts.app')
@section('title', 'Edit Profil')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <!-- SIDEBAR -->
        <div class="col-md-3">
            <div class="sidebar-pasien">
                <div class="text-center mb-4">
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
                    <a class="nav-link active" href="{{ route('pasien.profil') }}"><i class="bi bi-person-circle me-2"></i>Edit Profil</a>
                    <a class="nav-link" href="{{ route('pasien.reservasi') }}"><i class="bi bi-calendar-plus me-2"></i>Buat Reservasi</a>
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
                    <h5 class="fw-bold mb-0"><i class="bi bi-person-gear me-2 text-primary"></i>Edit Profil Pasien</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pasien.profil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Foto Profil -->
                        <div class="text-center mb-4">
                            <div id="previewContainer">
                                @if($pasien && $pasien->foto_profil)
                                    <img id="previewImg" src="{{ asset('storage/' . $pasien->foto_profil) }}"
                                         class="rounded-circle border border-3 border-primary mb-2"
                                         width="120" height="120" style="object-fit:cover">
                                @else
                                    <div id="previewPlaceholder" class="rounded-circle border border-3 border-dashed border-secondary bg-light d-inline-flex align-items-center justify-content-center mb-2"
                                         style="width:120px;height:120px">
                                        <i class="bi bi-camera display-5 text-muted"></i>
                                    </div>
                                    <img id="previewImg" src="" class="rounded-circle border border-3 border-primary mb-2 d-none"
                                         width="120" height="120" style="object-fit:cover">
                                @endif
                            </div>
                            <div>
                                <label for="foto_profil" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-camera me-1"></i> Ganti Foto
                                </label>
                                <input type="file" id="foto_profil" name="foto_profil" class="d-none"
                                       accept="image/jpg,image/jpeg,image/png">
                                <p class="text-muted small mt-1">Format: JPG, PNG. Maks 2MB</p>
                                @error('foto_profil')<p class="text-danger small">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                       name="nama_lengkap" value="{{ old('nama_lengkap', $pasien?->nama_lengkap) }}" required>
                                @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select @error('jenis_kelamin') is-invalid @enderror" name="jenis_kelamin" required>
                                    <option value="Laki-laki" {{ old('jenis_kelamin', $pasien?->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin', $pasien?->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                       name="tanggal_lahir" value="{{ old('tanggal_lahir', $pasien?->tanggal_lahir?->format('Y-m-d')) }}"
                                       max="{{ date('Y-m-d', strtotime('-1 day')) }}" required>
                                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NIK</label>
                                <input type="text" class="form-control @error('nik') is-invalid @enderror"
                                       name="nik" value="{{ old('nik', $pasien?->nik) }}" maxlength="16"
                                       placeholder="16 digit NIK KTP">
                                @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nomor BPJS</label>
                                <input type="text" class="form-control @error('nomor_bpjs') is-invalid @enderror"
                                       name="nomor_bpjs" value="{{ old('nomor_bpjs', $pasien?->nomor_bpjs) }}"
                                       placeholder="Kosongkan jika tidak ada">
                                @error('nomor_bpjs')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Golongan Darah</label>
                                <select class="form-select" name="golongan_darah">
                                    <option value="">-- Tidak Diketahui --</option>
                                    @foreach(['A','B','AB','O'] as $gb)
                                    <option value="{{ $gb }}" {{ old('golongan_darah', $pasien?->golongan_darah) === $gb ? 'selected' : '' }}>{{ $gb }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. Telepon</label>
                                <input type="tel" class="form-control @error('telepon') is-invalid @enderror"
                                       name="telepon" value="{{ old('telepon', $pasien?->telepon) }}"
                                       placeholder="08xxxxxxxxxx">
                                @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror"
                                          name="alamat" rows="3">{{ old('alamat', $pasien?->alamat) }}</textarea>
                                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('pasien.dashboard') }}" class="btn btn-outline-secondary px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('foto_profil').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(ev) {
            const img = document.getElementById('previewImg');
            img.src = ev.target.result;
            img.classList.remove('d-none');
            const placeholder = document.getElementById('previewPlaceholder');
            if (placeholder) placeholder.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection
