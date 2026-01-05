@extends('layouts.app')

@section('content')
    <h1>Tambah Tiket untuk: {{ $seminar->JUDUL_SEMINAR }}</h1>

    <form method="POST" action="{{ route('tikets.store', $seminar->ID_SEMINAR) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Jenis Tiket</label>
            <input name="JENIS_TIKET" class="form-control" value="{{ old('JENIS_TIKET') }}" placeholder="Contoh: VIP, Regular, Early Bird">
            @error('JENIS_TIKET') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="HARGA" class="form-control" step="0.01" value="{{ old('HARGA') }}" placeholder="0.00">
            @error('HARGA') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Fasilitas</label>
            <textarea name="FASILITAS" class="form-control" rows="4" placeholder="Daftar fasilitas yang termasuk dalam tiket">{{ old('FASILITAS') }}</textarea>
            @error('FASILITAS') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Simpan Tiket</button>
        <a href="{{ route('seminars.show', $seminar->ID_SEMINAR) }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
