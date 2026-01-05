@extends('layouts.app')

@section('content')
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="mb-0">{{ $peserta->NAMA_PESERTA }}</h1>
            <div>
                <a href="{{ route('pesertas.edit', $peserta->ID_PESERTA) }}" class="btn btn-sm btn-warning me-2">Edit</a>
                <a href="{{ route('pesertas.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:84px;height:84px;font-size:28px;">
                            {{ strtoupper(substr($peserta->NAMA_PESERTA,0,1)) }}
                        </div>
                    </div>
                    <h4 class="card-title mb-1">{{ $peserta->NAMA_PESERTA }}</h4>
                    <p class="text-muted mb-2">{{ $peserta->INSTANSI }}</p>

                    <dl class="row text-start small">
                        <dt class="col-5">Email</dt>
                        <dd class="col-7">{{ $peserta->EMAIL }}</dd>

                        <dt class="col-5">No. HP</dt>
                        <dd class="col-7">{{ $peserta->NO_HP }}</dd>

                        <dt class="col-5">Alamat</dt>
                        <dd class="col-7">{{ $peserta->ALAMAT ?? '-' }}</dd>
                    </dl>

                    <div class="mt-3">
                        <form action="{{ route('pesertas.destroy', $peserta->ID_PESERTA) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus peserta ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus Peserta</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-3">
            <div class="card">
                <div class="card-header bg-transparent">
                    <strong>Seminar yang Diikuti</strong>
                    <span class="text-muted">({{ $peserta->seminars->count() }})</span>
                </div>
                <div class="card-body">
                    @if($peserta->seminars->count())
                        <ul class="list-group list-group-flush">
                            @foreach($peserta->seminars as $s)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <a href="{{ route('seminars.show', $s->ID_SEMINAR) }}" class="fw-semibold">{{ $s->JUDUL_SEMINAR }}</a>
                                        <div class="text-muted small">{{ \Carbon\Carbon::parse($s->TANGGAL)->format('d M Y') }}</div>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">Detail</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mb-0">Belum mendaftar seminar apapun.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
