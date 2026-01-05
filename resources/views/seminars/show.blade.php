@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h1 class="mb-2">{{ $seminar->JUDUL_SEMINAR }}</h1>
        <div class="card bg-light">
            <div class="card-body">
                <p class="mb-2"><strong><i class="fas fa-tag"></i> Tema:</strong> {{ $seminar->TEMA }}</p>
                <p class="mb-2"><strong><i class="fas fa-calendar"></i> Tanggal:</strong> {{ \Carbon\Carbon::parse($seminar->TANGGAL)->format('d M Y') }}</p>
                <p class="mb-0"><strong><i class="fas fa-map-marker-alt"></i> Lokasi:</strong> {{ $seminar->LOKASI }}</p>
            </div>
        </div>
    </div>

    <!-- Pembicara Section -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3><i class="fas fa-microphone"></i> Pembicara ({{ $seminar->pembicara->count() }})</h3>
            <a href="{{ route('pembicaras.create', $seminar->ID_SEMINAR) }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah Pembicara
            </a>
        </div>
        
        @if($seminar->pembicara->count())
            <div class="row">
                @foreach($seminar->pembicara as $p)
                    <div class="col-md-6 mb-3">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h5 class="card-title">{{ $p->NAMA_PEMBICARA }}</h5>
                                <p class="card-text text-muted mb-2">
                                    <i class="fas fa-star"></i> {{ $p->KEAHLIAN }}
                                </p>
                                <p class="card-text text-muted mb-3">
                                    <i class="fas fa-building"></i> {{ $p->INSTITUSI }}
                                </p>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailPembicara{{ $p->ID_PEMBICARA }}">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                                <a href="{{ route('pembicaras.edit', [$seminar->ID_SEMINAR, $p->ID_PEMBICARA]) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('pembicaras.destroy', [$seminar->ID_SEMINAR, $p->ID_PEMBICARA]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detail Pembicara -->
                    <div class="modal fade" id="detailPembicara{{ $p->ID_PEMBICARA }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title"><i class="fas fa-microphone"></i> Detail Pembicara</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Nama:</strong></p>
                                    <p class="bg-light p-2 rounded">{{ $p->NAMA_PEMBICARA }}</p>
                                    
                                    <p class="mt-3"><strong>Keahlian:</strong></p>
                                    <p class="bg-light p-2 rounded">{{ $p->KEAHLIAN }}</p>
                                    
                                    <p class="mt-3"><strong>Institusi/Organisasi:</strong></p>
                                    <p class="bg-light p-2 rounded">{{ $p->INSTITUSI }}</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada pembicara. Silakan tambahkan pembicara untuk seminar ini.
            </div>
        @endif
    </div>

    <!-- Tiket Section -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3><i class="fas fa-ticket-alt"></i> Tiket ({{ $seminar->tiket->count() }})</h3>
            <a href="{{ route('tikets.create', $seminar->ID_SEMINAR) }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah Tiket
            </a>
        </div>

        @if($seminar->tiket->count())
            <div class="row">
                @foreach($seminar->tiket as $t)
                    <div class="col-md-6 mb-3">
                        <div class="card border-success">
                            <div class="card-body">
                                <h5 class="card-title">{{ $t->JENIS_TIKET }}</h5>
                                <p class="card-text">
                                    <strong class="text-success">Rp{{ number_format($t->HARGA, 2, ',', '.') }}</strong>
                                </p>
                                <p class="card-text text-muted">
                                    {{ substr($t->FASILITAS, 0, 60) }}{{ strlen($t->FASILITAS) > 60 ? '...' : '' }}
                                </p>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailTiket{{ $t->ID_TIKET }}">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                                <a href="{{ route('tikets.edit', [$seminar->ID_SEMINAR, $t->ID_TIKET]) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('tikets.destroy', [$seminar->ID_SEMINAR, $t->ID_TIKET]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detail Tiket -->
                    <div class="modal fade" id="detailTiket{{ $t->ID_TIKET }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title"><i class="fas fa-ticket-alt"></i> Detail Tiket</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Jenis Tiket:</strong></p>
                                    <p class="bg-light p-2 rounded">{{ $t->JENIS_TIKET }}</p>
                                    
                                    <p class="mt-3"><strong>Harga:</strong></p>
                                    <p class="bg-light p-2 rounded">
                                        <span class="text-success" style="font-size: 1.3rem; font-weight: bold;">
                                            Rp{{ number_format($t->HARGA, 2, ',', '.') }}
                                        </span>
                                    </p>
                                    
                                    <p class="mt-3"><strong>Fasilitas:</strong></p>
                                    <div class="bg-light p-2 rounded">
                                        {!! nl2br(e($t->FASILITAS)) !!}
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada tiket. Silakan tambahkan tiket untuk seminar ini.
            </div>
        @endif
    </div>

    <!-- Peserta Terdaftar Section -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3><i class="fas fa-users"></i> Peserta Terdaftar ({{ $seminar->peserta->count() }})</h3>
            <a href="{{ route('pendaftaran.create', $seminar->ID_SEMINAR) }}" class="btn btn-success">
                <i class="fas fa-user-plus"></i> Daftarkan Peserta
            </a>
        </div>

        @if($seminar->peserta->count())
            <div class="row">
                @foreach($seminar->peserta as $ps)
                    <div class="col-md-6 mb-3">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h5 class="card-title">{{ $ps->NAMA_PESERTA }}</h5>
                                <p class="card-text text-muted">
                                    <i class="fas fa-envelope"></i> {{ $ps->EMAIL }}
                                </p>
                                <p class="card-text text-muted mb-3">
                                    <i class="fas fa-phone"></i> {{ $ps->NO_HP }}
                                </p>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailPeserta{{ $ps->ID_PESERTA }}">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                                <form action="{{ route('pendaftaran.destroy', [$seminar->ID_SEMINAR, $ps->ID_PESERTA]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus peserta?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detail Peserta -->
                    <div class="modal fade" id="detailPeserta{{ $ps->ID_PESERTA }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-warning text-white">
                                    <h5 class="modal-title"><i class="fas fa-user"></i> Detail Peserta</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Nama:</strong></p>
                                    <p class="bg-light p-2 rounded">{{ $ps->NAMA_PESERTA }}</p>
                                    
                                    <p class="mt-3"><strong>Email:</strong></p>
                                    <p class="bg-light p-2 rounded">{{ $ps->EMAIL }}</p>
                                    
                                    <p class="mt-3"><strong>No. HP:</strong></p>
                                    <p class="bg-light p-2 rounded">{{ $ps->NO_HP }}</p>
                                    
                                    <p class="mt-3"><strong>Instansi:</strong></p>
                                    <p class="bg-light p-2 rounded">{{ $ps->INSTANSI }}</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada peserta terdaftar. Silakan daftarkan peserta untuk seminar ini.
            </div>
        @endif
    </div>

    <div class="mt-4">
        <a href="{{ route('seminars.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <form action="{{ route('seminars.destroy', $seminar->ID_SEMINAR) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus seminar ini? Data terkait juga akan dihapus.')">
                <i class="fas fa-trash"></i> Hapus Seminar
            </button>
        </form>
    </div>
@endsection
