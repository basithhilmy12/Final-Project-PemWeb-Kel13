@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

<!-- ===== CAROUSEL / HERO ===== -->
<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-indicators">
        @foreach($carousel as $i => $slide)
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $i }}"
                class="{{ $i === 0 ? 'active' : '' }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($carousel as $i => $slide)
        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}" style="background: linear-gradient(135deg, {{ $slide['warna'] }} 0%, #1a1a2e 100%);">
            <div class="d-flex align-items-center justify-content-center text-white text-center"
                 style="min-height: 420px; padding: 60px 20px;">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="mb-3">
                                <i class="bi bi-hospital display-3 opacity-75"></i>
                            </div>
                            <h1 class="display-5 fw-bold mb-3">{{ $slide['judul'] }}</h1>
                            <p class="lead opacity-90 mb-4">{{ $slide['subjudul'] }}</p>
                            <div class="d-flex gap-3 justify-content-center">
                                <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-4 fw-semibold">
                                    <i class="bi bi-calendar-plus me-2"></i>Booking Sekarang
                                </a>
                                <a href="{{ route('dokter.index') }}" class="btn btn-outline-light btn-lg px-4">
                                    <i class="bi bi-search me-2"></i>Cari Dokter
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<!-- ===== STATS BAR ===== -->
<div class="bg-white border-bottom shadow-sm py-4">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px">
                        <i class="bi bi-person-badge fs-4 text-primary"></i>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold fs-4 text-primary">{{ $dokter->count() }}+</div>
                        <small class="text-muted">Dokter Spesialis</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px">
                        <i class="bi bi-people fs-4 text-success"></i>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold fs-4 text-success">500+</div>
                        <small class="text-muted">Pasien Puas</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px">
                        <i class="bi bi-shield-check fs-4 text-warning"></i>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold fs-4 text-warning">BPJS</div>
                        <small class="text-muted">Menerima BPJS</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px">
                        <i class="bi bi-clock fs-4 text-info"></i>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold fs-4 text-info">12 Jam</div>
                        <small class="text-muted">Jam Pelayanan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== DOKTER SECTION ===== -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title text-center">Dokter Kami</h2>
            <p class="text-muted mt-3">Tim dokter berpengalaman siap melayani Anda dengan sepenuh hati</p>
        </div>
        <div class="row g-4">
            @forelse($dokter as $d)
            <div class="col-md-4 col-sm-6">
                <div class="card doctor-card h-100 text-center p-4">
                    <div class="mb-3">
                        @if($d->foto_dokter)
                            <img src="{{ asset('storage/' . $d->foto_dokter) }}"
                                 class="rounded-circle border border-3 border-primary shadow"
                                 width="100" height="100" style="object-fit:cover"
                                 alt="{{ $d->nama_dokter }}">
                        @else
                            <div class="rounded-circle border border-3 border-primary bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center"
                                 style="width:100px;height:100px">
                                <i class="bi bi-person-badge display-6 text-primary"></i>
                            </div>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        <h5 class="fw-bold mb-1">{{ $d->gelar }} {{ $d->nama_dokter }}</h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                            <i class="bi bi-star-fill me-1"></i>{{ $d->spesialisasi }}
                        </span>
                        @if($d->bio)
                            <p class="text-muted small mt-2">{{ Str::limit($d->bio, 80) }}</p>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-2">
                        @auth
                            @if(auth()->user()->hasRole('Pasien'))
                                <a href="{{ route('pasien.reservasi') }}?dokter={{ $d->id }}" class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-calendar-plus me-1"></i> Buat Janji
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-calendar-plus me-1"></i> Login untuk Booking
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-person-badge display-1 text-muted opacity-25"></i>
                <p class="text-muted mt-3">Belum ada dokter yang terdaftar.</p>
            </div>
            @endforelse
        </div>
        @if($dokter->count() > 0)
        <div class="text-center mt-4">
            <a href="{{ route('dokter.index') }}" class="btn btn-outline-primary px-5">
                Lihat Semua Dokter <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- ===== LAYANAN SECTION ===== -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title text-center">Layanan Kami</h2>
            <p class="text-muted mt-3">Kami menyediakan berbagai layanan kesehatan berkualitas</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['icon'=>'bi-heart-pulse','title'=>'Poli Umum','desc'=>'Pemeriksaan umum, diagnosis, dan pengobatan penyakit sehari-hari','color'=>'primary'],
                ['icon'=>'bi-emoji-smile','title'=>'Poli Anak','desc'=>'Perawatan kesehatan khusus bayi dan anak hingga remaja','color'=>'success'],
                ['icon'=>'bi-emoji-neutral','title'=>'Poli Gigi','desc'=>'Perawatan gigi dan mulut oleh dokter gigi berpengalaman','color'=>'warning'],
                ['icon'=>'bi-droplet-half','title'=>'Laboratorium','desc'=>'Pemeriksaan darah, urine, dan berbagai tes diagnostik lengkap','color'=>'info'],
                ['icon'=>'bi-shield-check','title'=>'Layanan BPJS','desc'=>'Menerima pasien BPJS Kesehatan untuk semua layanan','color'=>'danger'],
                ['icon'=>'bi-camera-video','title'=>'Konsultasi Online','desc'=>'Konsultasi dengan dokter melalui platform digital kami','color'=>'secondary'],
            ] as $layanan)
            <div class="col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <div class="card-body text-center">
                        <div class="bg-{{ $layanan['color'] }} bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:64px;height:64px">
                            <i class="bi {{ $layanan['icon'] }} fs-3 text-{{ $layanan['color'] }}"></i>
                        </div>
                        <h5 class="fw-bold">{{ $layanan['title'] }}</h5>
                        <p class="text-muted small">{{ $layanan['desc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== BERITA SECTION ===== -->
<section class="py-5" id="berita">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title text-center">Berita Kesehatan</h2>
            <p class="text-muted mt-3">Informasi kesehatan terkini untuk Anda dan keluarga</p>
        </div>
        <div class="row g-4">
            @foreach($berita as $b)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:48px;height:48px">
                            <i class="bi {{ $b['icon'] }} fs-5 text-primary"></i>
                        </div>
                        <h5 class="fw-bold">{{ $b['judul'] }}</h5>
                        <p class="text-muted small">{{ $b['isi'] }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pt-0 px-4 pb-3">
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $b['tanggal'] }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== CTA SECTION ===== -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Siap untuk Buat Janji?</h2>
        <p class="lead opacity-90 mb-4">Daftarkan diri Anda sekarang dan nikmati kemudahan booking janji temu online</p>
        <div class="d-flex gap-3 justify-content-center">
            @guest
                <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-5 fw-semibold">
                    <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </a>
            @else
                <a href="{{ route('pasien.reservasi') }}" class="btn btn-warning btn-lg px-5 fw-semibold">
                    <i class="bi bi-calendar-plus me-2"></i>Buat Reservasi
                </a>
            @endguest
        </div>
    </div>
</section>

@endsection
