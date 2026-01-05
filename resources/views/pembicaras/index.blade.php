@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-microphone"></i> Daftar Pembicara</h1>
        <a href="{{ route('pembicaras.create.standalone') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Tambah Pembicara
        </a>
    </div>

    @if($pembicaras->count())
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Pembicara</th>
                    <th>Keahlian</th>
                    <th>Institusi</th>
                    <th>Seminar</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach($pembicaras as $p)
                    <tr>
                        <td>{{ $p->ID_PEMBICARA }}</td>
                        <td>
                            <strong>{{ $p->NAMA_PEMBICARA }}</strong>
                        </td>
                        <td>{{ $p->KEAHLIAN }}</td>
                        <td>{{ $p->INSTITUSI }}</td>
                        <td>
                            @if($p->seminar)
                                <a href="{{ route('seminars.show', $p->seminar->ID_SEMINAR) }}" class="badge bg-primary">
                                    {{ $p->seminar->JUDUL_SEMINAR }}
                                </a>
                            @else
                                <span class="badge bg-secondary">Tidak ada seminar</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailPembicara{{ $p->ID_PEMBICARA }}">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                            @if($p->seminar)
                                <a href="{{ route('pembicaras.edit', [$p->seminar->ID_SEMINAR, $p->ID_PEMBICARA]) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('pembicaras.destroy', [$p->seminar->ID_SEMINAR, $p->ID_PEMBICARA]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>

                    <!-- Modal Detail Pembicara -->
                    <div class="modal fade" id="detailPembicara{{ $p->ID_PEMBICARA }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title"><i class="fas fa-microphone"></i> Detail Pembicara</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <p><strong>Nama Pembicara:</strong></p>
                                            <p class="bg-light p-3 rounded">{{ $p->NAMA_PEMBICARA }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Keahlian:</strong></p>
                                            <p class="bg-light p-3 rounded">{{ $p->KEAHLIAN }}</p>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <p><strong>Institusi/Organisasi:</strong></p>
                                            <p class="bg-light p-3 rounded">{{ $p->INSTITUSI }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Seminar:</strong></p>
                                            @if($p->seminar)
                                                <div class="bg-light p-3 rounded">
                                                    <strong>{{ $p->seminar->JUDUL_SEMINAR }}</strong><br>
                                                    <small class="text-muted">{{ $p->seminar->TEMA }}</small><br>
                                                    <small class="text-muted">{{ \Carbon\Carbon::parse($p->seminar->TANGGAL)->format('d M Y') }}</small>
                                                </div>
                                            @else
                                                <p class="bg-light p-3 rounded text-muted">Tidak ada seminar</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                </tbody>
            </table>
        </div>

        {{ $pembicaras->links() }}
    @else
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Belum ada pembicara.
        </div>
    @endif
@endsection
