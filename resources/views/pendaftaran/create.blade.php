@extends('layouts.app')

@section('content')
    <h1>Daftarkan Peserta ke Seminar</h1>
    <p><strong>Seminar:</strong> {{ $seminar->JUDUL_SEMINAR }}</p>

    <form method="POST" action="{{ route('pendaftaran.store', $seminar->ID_SEMINAR) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Pilih Peserta</label>
            <select name="ID_PESERTA" class="form-control" required>
                <option value="">-- Pilih Peserta --</option>
                @foreach($pesertas as $p)
                    <option value="{{ $p->ID_PESERTA }}">{{ $p->NAMA_PESERTA }} ({{ $p->EMAIL }})</option>
                @endforeach
            </select>
            @error('ID_PESERTA') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Daftarkan</button>
        <a href="{{ route('seminars.show', $seminar->ID_SEMINAR) }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
