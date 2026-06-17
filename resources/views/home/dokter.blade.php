@extends('layouts.app')
@section('title', 'Daftar Dokter')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="section-title text-center">Daftar Dokter Kami</h2>
        <p class="text-muted mt-3">Pilih dokter sesuai kebutuhan kesehatan Anda</p>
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
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mb-2">
                        {{ $d->spesialisasi }}
                    </span>
                    @if($d->telepon)
                        <p class="text-muted small"><i class="bi bi-telephone me-1"></i>{{ $d->telepon }}</p>
                    @endif
                    @if($d->bio)
                        <p class="text-muted small">{{ Str::limit($d->bio, 100) }}</p>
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
                            Login untuk Booking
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
    <div class="d-flex justify-content-center mt-4">
        {{ $dokter->links() }}
    </div>
</div>
@endsection
