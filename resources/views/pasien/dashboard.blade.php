@extends('layouts.app')
@section('title', 'Dashboard Pasien')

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
                    <a class="nav-link active" href="{{ route('pasien.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a class="nav-link" href="{{ route('pasien.profil') }}">
                        <i class="bi bi-person-circle me-2"></i>Edit Profil
                    </a>
                    <a class="nav-link" href="{{ route('pasien.reservasi') }}">
                        <i class="bi bi-calendar-plus me-2"></i>Buat Reservasi
                    </a>
                    <a class="nav-link" href="{{ route('pasien.histori') }}">
                        <i class="bi bi-clock-history me-2"></i>Histori Janji
                    </a>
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

        <!-- MAIN CONTENT -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-0">Selamat Datang, {{ $pasien?->nama_lengkap ?? auth()->user()->name }}! 👋</h4>
                    <p class="text-muted small mb-0">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
                <a href="{{ route('pasien.reservasi') }}" class="btn btn-primary">
                    <i class="bi bi-calendar-plus me-1"></i> Buat Reservasi
                </a>
            </div>

            @if(!$pasien)
            <div class="alert alert-warning d-flex align-items-center gap-3">
                <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                <div>
                    <strong>Profil belum lengkap!</strong> Lengkapi data diri Anda agar bisa membuat reservasi.
                    <a href="{{ route('pasien.profil') }}" class="fw-semibold">Lengkapi Profil</a>
                </div>
            </div>
            @endif

            <!-- STATS CARDS -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 bg-primary text-white shadow-sm">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:50px;height:50px">
                                <i class="bi bi-calendar-check fs-4"></i>
                            </div>
                            <div>
                                <div class="fs-3 fw-bold">{{ $totalReservasi }}</div>
                                <div class="small opacity-90">Total Reservasi</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-warning text-white shadow-sm">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:50px;height:50px">
                                <i class="bi bi-hourglass-split fs-4"></i>
                            </div>
                            <div>
                                <div class="fs-3 fw-bold">{{ $pending }}</div>
                                <div class="small opacity-90">Menunggu</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-success text-white shadow-sm">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:50px;height:50px">
                                <i class="bi bi-check-circle fs-4"></i>
                            </div>
                            <div>
                                <div class="fs-3 fw-bold">{{ $dikonfirmasi }}</div>
                                <div class="small opacity-90">Dikonfirmasi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RECENT RESERVATIONS -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Reservasi Terbaru</h6>
                    <a href="{{ route('pasien.histori') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @forelse($reservasi as $r)
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:44px;height:44px;min-width:44px">
                                <i class="bi bi-person-badge text-primary"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $r->dokter->gelar }} {{ $r->dokter->nama_dokter }}</div>
                                <small class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $r->tanggal_reservasi->format('d/m/Y') }}
                                    &nbsp;•&nbsp;
                                    <i class="bi bi-clock me-1"></i>
                                    {{ substr($r->jam_reservasi, 0, 5) }}
                                </small>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge rounded-pill bg-{{ $r->status_badge_color }}">{{ $r->status }}</span>
                            <div class="small text-muted mt-1">{{ $r->jenis_layanan }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x display-4 text-muted opacity-25"></i>
                        <p class="text-muted mt-3 mb-0">Belum ada reservasi</p>
                        <a href="{{ route('pasien.reservasi') }}" class="btn btn-primary btn-sm mt-2">Buat Sekarang</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
