@extends('layouts.app')

@section('content')
    <h1>Buat Seminar</h1>

    <form method="POST" action="{{ route('seminars.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Judul Seminar</label>
            <input name="JUDUL_SEMINAR" class="form-control" value="{{ old('JUDUL_SEMINAR') }}">
            @error('JUDUL_SEMINAR') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tema</label>
            <input name="TEMA" class="form-control" value="{{ old('TEMA') }}">
            @error('TEMA') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="TANGGAL" class="form-control" value="{{ old('TANGGAL') }}">
            @error('TANGGAL') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input name="LOKASI" class="form-control" value="{{ old('LOKASI') }}">
            @error('LOKASI') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('seminars.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
