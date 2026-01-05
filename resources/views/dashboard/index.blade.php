@extends('layouts.app')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-4"><i class="fas fa-dashboard"></i> Dashboard</h1>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card stat-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Seminar</h6>
                        <h2 class="mb-0">{{ $totalSeminars }}</h2>
                    </div>
                    <div style="font-size: 3rem; color: #4F46E5; opacity: 0.2;">
                        <i class="fas fa-calendar"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card stat-card secondary p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Peserta</h6>
                        <h2 class="mb-0">{{ $totalPesertas }}</h2>
                    </div>
                    <div style="font-size: 3rem; color: #10B981; opacity: 0.2;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card stat-card danger p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Pendaftaran</h6>
                        <h2 class="mb-0">{{ $totalPendaftaran }}</h2>
                    </div>
                    <div style="font-size: 3rem; color: #EF4444; opacity: 0.2;">
                        <i class="fas fa-check-double"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card p-4">
                <h5 class="mb-3"><i class="fas fa-bolt"></i> Quick Actions</h5>
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('seminars.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus"></i> Buat Seminar
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('pesertas.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-user-plus"></i> Tambah Peserta
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('seminars.index') }}" class="btn btn-info w-100">
                            <i class="fas fa-list"></i> Lihat Seminar
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('pesertas.index') }}" class="btn btn-warning w-100">
                            <i class="fas fa-users"></i> Lihat Peserta
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seminar yang Akan Datang dengan Detail -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="mb-3"><i class="fas fa-calendar-check"></i> Seminar yang Akan Datang</h3>
            @if($seminarsAkanDatang->count())
                <div class="row">
                    @foreach($seminarsAkanDatang as $seminar)
                        <div class="col-md-6 mb-3">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">{{ $seminar->JUDUL_SEMINAR }}</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-calendar"></i> Tanggal:</strong> 
                                        <span class="badge bg-info">{{ \Carbon\Carbon::parse($seminar->TANGGAL)->format('d M Y') }}</span>
                                    </p>
                                    <p class="mb-3">
                                        <strong><i class="fas fa-map-marker-alt"></i> Lokasi:</strong> {{ $seminar->LOKASI }}
                                    </p>

                                    <!-- Pembicara -->
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1"><i class="fas fa-microphone"></i> <strong>Pembicara ({{ $seminar->pembicara->count() }})</strong></small>
                                        @if($seminar->pembicara->count() > 0)
                                            <div class="bg-light p-2 rounded">
                                                @foreach($seminar->pembicara->take(3) as $p)
                                                    <small class="d-block">{{ $p->NAMA_PEMBICARA }}</small>
                                                @endforeach
                                                @if($seminar->pembicara->count() > 3)
                                                    <small class="text-muted">+{{ $seminar->pembicara->count() - 3 }} lainnya</small>
                                                @endif
                                            </div>
                                        @else
                                            <small class="text-muted">Belum ada pembicara</small>
                                        @endif
                                    </div>

                                    <!-- Tiket -->
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1"><i class="fas fa-ticket-alt"></i> <strong>Tiket ({{ $seminar->tiket->count() }})</strong></small>
                                        @if($seminar->tiket->count() > 0)
                                            <div class="bg-light p-2 rounded">
                                                @foreach($seminar->tiket->take(3) as $t)
                                                    <small class="d-block">{{ $t->JENIS_TIKET }} - Rp{{ number_format($t->HARGA, 0, ',', '.') }}</small>
                                                @endforeach
                                                @if($seminar->tiket->count() > 3)
                                                    <small class="text-muted">+{{ $seminar->tiket->count() - 3 }} lainnya</small>
                                                @endif
                                            </div>
                                        @else
                                            <small class="text-muted">Belum ada tiket</small>
                                        @endif
                                    </div>

                                    <!-- Peserta -->
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1"><i class="fas fa-users"></i> <strong>Peserta ({{ $seminar->peserta->count() }})</strong></small>
                                        @if($seminar->peserta->count() > 0)
                                            <div class="bg-light p-2 rounded">
                                                @foreach($seminar->peserta->take(3) as $ps)
                                                    <small class="d-block">{{ $ps->NAMA_PESERTA }}</small>
                                                @endforeach
                                                @if($seminar->peserta->count() > 3)
                                                    <small class="text-muted">+{{ $seminar->peserta->count() - 3 }} lainnya</small>
                                                @endif
                                            </div>
                                        @else
                                            <small class="text-muted">Belum ada peserta</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer bg-white">
                                    <a href="{{ route('seminars.show', $seminar->ID_SEMINAR) }}" class="btn btn-sm btn-primary w-100">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tidak ada seminar yang akan datang
                </div>
            @endif
        </div>
    </div>

    <!-- Seminar Populer dengan Detail -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="mb-3"><i class="fas fa-fire"></i> Seminar Populer (Peserta Terbanyak)</h3>
            @if($seminarTerbanyakPeserta->count())
                <div class="row">
                    @foreach($seminarTerbanyakPeserta as $seminar)
                        <div class="col-md-6 mb-3">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">{{ $seminar->JUDUL_SEMINAR }}</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-calendar"></i> Tanggal:</strong> 
                                        <span class="badge bg-info">{{ \Carbon\Carbon::parse($seminar->TANGGAL)->format('d M Y') }}</span>
                                    </p>
                                    <p class="mb-3">
                                        <strong><i class="fas fa-map-marker-alt"></i> Lokasi:</strong> {{ $seminar->LOKASI }}
                                    </p>

                                    <!-- Pembicara -->
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1"><i class="fas fa-microphone"></i> <strong>Pembicara ({{ $seminar->pembicara->count() }})</strong></small>
                                        @if($seminar->pembicara->count() > 0)
                                            <div class="bg-light p-2 rounded">
                                                @foreach($seminar->pembicara->take(3) as $p)
                                                    <small class="d-block">{{ $p->NAMA_PEMBICARA }}</small>
                                                @endforeach
                                                @if($seminar->pembicara->count() > 3)
                                                    <small class="text-muted">+{{ $seminar->pembicara->count() - 3 }} lainnya</small>
                                                @endif
                                            </div>
                                        @else
                                            <small class="text-muted">Belum ada pembicara</small>
                                        @endif
                                    </div>

                                    <!-- Tiket -->
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1"><i class="fas fa-ticket-alt"></i> <strong>Tiket ({{ $seminar->tiket->count() }})</strong></small>
                                        @if($seminar->tiket->count() > 0)
                                            <div class="bg-light p-2 rounded">
                                                @foreach($seminar->tiket->take(3) as $t)
                                                    <small class="d-block">{{ $t->JENIS_TIKET }} - Rp{{ number_format($t->HARGA, 0, ',', '.') }}</small>
                                                @endforeach
                                                @if($seminar->tiket->count() > 3)
                                                    <small class="text-muted">+{{ $seminar->tiket->count() - 3 }} lainnya</small>
                                                @endif
                                            </div>
                                        @else
                                            <small class="text-muted">Belum ada tiket</small>
                                        @endif
                                    </div>

                                    <!-- Peserta -->
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1"><i class="fas fa-users"></i> <strong>Peserta ({{ $seminar->peserta->count() }})</strong></small>
                                        @if($seminar->peserta->count() > 0)
                                            <div class="bg-light p-2 rounded">
                                                @foreach($seminar->peserta->take(3) as $ps)
                                                    <small class="d-block">{{ $ps->NAMA_PESERTA }}</small>
                                                @endforeach
                                                @if($seminar->peserta->count() > 3)
                                                    <small class="text-muted">+{{ $seminar->peserta->count() - 3 }} lainnya</small>
                                                @endif
                                            </div>
                                        @else
                                            <small class="text-muted">Belum ada peserta</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer bg-white">
                                    <a href="{{ route('seminars.show', $seminar->ID_SEMINAR) }}" class="btn btn-sm btn-success w-100">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tidak ada data seminar
                </div>
            @endif
        </div>
    </div>
    <!-- Peserta Terbaru -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fas fa-user-clock"></i> Peserta Terbaru</h5>
                </div>
                <div class="card-body">
                    @if($pesertasTerbaru->count())
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 w-100">
                                <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Instansi</th>
                                    <th>Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($pesertasTerbaru as $peserta)
                                    <tr>
                                        <td>{{ $peserta->NAMA_PESERTA }}</td>
                                        <td>{{ $peserta->EMAIL }}</td>
                                        <td>{{ $peserta->NO_HP }}</td>
                                        <td>{{ $peserta->INSTANSI }}</td>
                                        <td>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary view-peserta-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#pesertaModal"
                                                    data-nama="{{ $peserta->NAMA_PESERTA }}"
                                                    data-email="{{ $peserta->EMAIL }}"
                                                    data-nohp="{{ $peserta->NO_HP }}"
                                                        data-instansi="{{ $peserta->INSTANSI }}"
                                                        data-alamat="{{ $peserta->ALAMAT ?? '-' }}"
                                                        data-full-url="{{ route('pesertas.show', $peserta->ID_PESERTA) }}"
                                            >
                                                Lihat
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Belum ada peserta</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pesertaModal = document.getElementById('pesertaModal');
        if (!pesertaModal) return;

        pesertaModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const nama = button.getAttribute('data-nama');
            const email = button.getAttribute('data-email');
            const nohp = button.getAttribute('data-nohp');
            const instansi = button.getAttribute('data-instansi');
            const alamat = button.getAttribute('data-alamat');

            pesertaModal.querySelector('.modal-title').textContent = nama || 'Detail Peserta';
            pesertaModal.querySelector('[data-field="nama"]').textContent = nama || '-';
            pesertaModal.querySelector('[data-field="email"]').textContent = email || '-';
            pesertaModal.querySelector('[data-field="nohp"]').textContent = nohp || '-';
            pesertaModal.querySelector('[data-field="instansi"]').textContent = instansi || '-';
            pesertaModal.querySelector('[data-field="alamat"]').textContent = alamat || '-';
        });
    });
</script>

<!-- Peserta detail modal -->
<div class="modal fade" id="pesertaModal" tabindex="-1" aria-labelledby="pesertaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pesertaModalLabel">Detail Peserta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama</dt>
                    <dd class="col-sm-8"><span data-field="nama">-</span></dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8"><span data-field="email">-</span></dd>

                    <dt class="col-sm-4">No. HP</dt>
                    <dd class="col-sm-8"><span data-field="nohp">-</span></dd>

                    <dt class="col-sm-4">Instansi</dt>
                    <dd class="col-sm-8"><span data-field="instansi">-</span></dd>

                    <dt class="col-sm-4">Alamat</dt>
                    <dd class="col-sm-8"><span data-field="alamat">-</span></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-sm btn-outline-secondary" id="peserta-full-link">Lihat Halaman Lengkap</a>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Update "Lihat Halaman Lengkap" link dynamically when modal opens
    document.addEventListener('DOMContentLoaded', function () {
        const pesertaModal = document.getElementById('pesertaModal');
        if (!pesertaModal) return;
        pesertaModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const fullLink = document.getElementById('peserta-full-link');
            const url = button.getAttribute('data-full-url') || '#';
            fullLink.setAttribute('href', url);
        });
    });
</script>
@endpush
