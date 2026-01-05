@extends('layouts.app')

@section('content')
    <h1>Edit Peserta</h1>

    <form method="POST" action="{{ route('pesertas.update', $peserta->ID_PESERTA) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Peserta</label>
            <input name="NAMA_PESERTA" class="form-control" value="{{ old('NAMA_PESERTA', $peserta->NAMA_PESERTA) }}">
            @error('NAMA_PESERTA') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="EMAIL" class="form-control" value="{{ old('EMAIL', $peserta->EMAIL) }}">
            @error('EMAIL') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input name="NO_HP" class="form-control" value="{{ old('NO_HP', $peserta->NO_HP) }}">
            @error('NO_HP') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Instansi</label>
            <input name="INSTANSI" class="form-control" value="{{ old('INSTANSI', $peserta->INSTANSI) }}">
            @error('INSTANSI') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('pesertas.show', $peserta->ID_PESERTA) }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
