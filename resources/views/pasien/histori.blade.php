@extends('layouts.app')
@section('title', 'Histori Janji Temu')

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
                    <a class="nav-link" href="{{ route('pasien.profil') }}"><i class="bi bi-person-circle me-2"></i>Edit Profil</a>
                    <a class="nav-link" href="{{ route('pasien.reservasi') }}"><i class="bi bi-calendar-plus me-2"></i>Buat Reservasi</a>
                    <a class="nav-link active" href="{{ route('pasien.histori') }}"><i class="bi bi-clock-history me-2"></i>Histori Janji</a>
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
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Histori Janji Temu
                    </h5>
                    <a href="{{ route('pasien.reservasi') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-calendar-plus me-1"></i> Buat Baru
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($reservasi->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x display-4 text-muted opacity-25"></i>
                        <p class="text-muted mt-3 mb-0">Anda belum memiliki riwayat reservasi.</p>
                        <a href="{{ route('pasien.reservasi') }}" class="btn btn-primary btn-sm mt-3">
                            <i class="bi bi-calendar-plus me-1"></i> Buat Reservasi Pertama
                        </a>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th class="text-center" style="width:40px">#</th>
                                    <th>Hari / Tanggal</th>
                                    <th>Jam</th>
                                    <th>Dokter</th>
                                    <th>Jenis Layanan</th>
                                    <th>Status</th>
                                    <th>Tagihan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reservasi as $i => $r)
                                <tr>
                                    <td class="text-center text-muted small">{{ $reservasi->firstItem() + $i }}</td>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $r->tanggal_reservasi->locale('id')->isoFormat('dddd') }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $r->tanggal_reservasi->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <i class="bi bi-clock text-primary me-1"></i>
                                        <strong>{{ substr($r->jam_reservasi, 0, 5) }}</strong>
                                        <small class="text-muted">WIB</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $r->dokter->gelar }} {{ $r->dokter->nama_dokter }}</div>
                                        <small class="text-muted">{{ $r->dokter->spesialisasi }}</small>
                                    </td>
                                    <td>
                                        @if($r->jenis_layanan === 'BPJS')
                                            <span class="badge bg-success"><i class="bi bi-shield-check me-1"></i>BPJS</span>
                                        @else
                                            <span class="badge bg-secondary">Non-BPJS</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusColor = match($r->status) {
                                                'Pending'      => 'warning',
                                                'Dikonfirmasi' => 'info',
                                                'Selesai'      => 'success',
                                                'Batal'        => 'danger',
                                                default        => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }} rounded-pill px-3">
                                            {{ $r->status }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($r->pembayaran)
                                            <div class="small fw-semibold">
                                                Rp {{ number_format($r->pembayaran->jumlah_tagihan, 0, ',', '.') }}
                                            </div>
                                            @if($r->pembayaran->status_pembayaran === 'Lunas')
                                                <span class="badge bg-success-subtle text-success small">Lunas</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger small">Belum Lunas</span>
                                            @endif
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($reservasi->hasPages())
                    <div class="d-flex justify-content-center py-3 border-top">
                        {{ $reservasi->links() }}
                    </div>
                    @endif

                    @endif
                </div>
            </div>

            <!-- Status Legend -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body py-3">
                    <small class="text-muted fw-semibold me-3">Keterangan Status:</small>
                    <span class="badge bg-warning me-2">Pending</span>
                    <span class="badge bg-info me-2">Dikonfirmasi</span>
                    <span class="badge bg-success me-2">Selesai</span>
                    <span class="badge bg-danger me-2">Batal</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
