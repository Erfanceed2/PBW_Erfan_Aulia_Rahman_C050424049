@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Daftar Peserta</h1>
        <a href="{{ route('pesertas.create') }}" class="btn btn-primary">Tambah Peserta</a>
    </div>

    @if($pesertas->count())
        <div class="table-responsive">
            <table class="table table-bordered w-100">
            <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Instansi</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach($pesertas as $p)
                <tr>
                    <td>{{ $p->ID_PESERTA }}</td>
                    <td>{{ $p->NAMA_PESERTA }}</td>
                    <td>{{ $p->EMAIL }}</td>
                    <td>{{ $p->NO_HP }}</td>
                    <td>{{ $p->INSTANSI }}</td>
                    <td>
                        <a href="{{ route('pesertas.show', $p->ID_PESERTA) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                        <a href="{{ route('pesertas.edit', $p->ID_PESERTA) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                        <form action="{{ route('pesertas.destroy', $p->ID_PESERTA) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
            </table>
        </div>

        <div class="mt-2">
            {{ $pesertas->links() }}
        </div>
    @else
        <p>Tidak ada peserta.</p>
    @endif
@endsection
