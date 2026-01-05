@extends('layouts.app')

@section('content')
    <h1>Tambah Pembicara untuk: {{ $seminar->JUDUL_SEMINAR }}</h1>

    <form method="POST" action="{{ route('pembicaras.store', $seminar->ID_SEMINAR) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Pembicara</label>
            <input name="NAMA_PEMBICARA" class="form-control" value="{{ old('NAMA_PEMBICARA') }}" placeholder="Nama lengkap pembicara">
            @error('NAMA_PEMBICARA') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Keahlian</label>
            <input name="KEAHLIAN" class="form-control" value="{{ old('KEAHLIAN') }}" placeholder="Bidang keahlian atau topik khusus">
            @error('KEAHLIAN') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Institusi/Organisasi</label>
            <input name="INSTITUSI" class="form-control" value="{{ old('INSTITUSI') }}" placeholder="Nama institusi atau organisasi">
            @error('INSTITUSI') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Simpan Pembicara</button>
        <a href="{{ route('seminars.show', $seminar->ID_SEMINAR) }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
