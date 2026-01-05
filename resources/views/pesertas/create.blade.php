@extends('layouts.app')

@section('content')
    <h1>Tambah Peserta</h1>

    <form method="POST" action="{{ route('pesertas.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Peserta</label>
            <input name="NAMA_PESERTA" class="form-control" value="{{ old('NAMA_PESERTA') }}">
            @error('NAMA_PESERTA') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="EMAIL" class="form-control" value="{{ old('EMAIL') }}">
            @error('EMAIL') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input name="NO_HP" class="form-control" value="{{ old('NO_HP') }}">
            @error('NO_HP') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Instansi</label>
            <input name="INSTANSI" class="form-control" value="{{ old('INSTANSI') }}">
            @error('INSTANSI') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('pesertas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
