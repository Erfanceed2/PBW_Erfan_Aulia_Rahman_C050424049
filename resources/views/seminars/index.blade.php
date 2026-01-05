@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Daftar Seminar</h1>
        <a href="{{ route('seminars.create') }}" class="btn btn-primary">Buat Seminar</a>
    </div>

    @if($seminars->count())
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>#</th>
                <th>Judul</th>
                <th>Tema</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach($seminars as $s)
                <tr>
                    <td>{{ $s->ID_SEMINAR }}</td>
                    <td>{{ $s->JUDUL_SEMINAR }}</td>
                    <td>{{ $s->TEMA }}</td>
                    <td>{{ $s->TANGGAL }}</td>
                    <td>{{ $s->LOKASI }}</td>
                    <td>
                        <a href="{{ route('seminars.show', $s->ID_SEMINAR) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                        <form action="{{ route('seminars.destroy', $s->ID_SEMINAR) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus seminar ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $seminars->links() }}
    @else
        <p>Tidak ada seminar.</p>
    @endif
@endsection
