@extends('layouts.app')

@section('content')
    <h1><i class="fas fa-microphone"></i> Tambah Pembicara</h1>

    <form method="POST" action="{{ route('pembicaras.store.standalone') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Pilih Seminar</label>
            <select name="ID_SEMINAR" class="form-control" required>
                <option value="">-- Pilih Seminar --</option>
                @foreach($seminars as $s)
                    <option value="{{ $s->ID_SEMINAR }}" {{ old('ID_SEMINAR') == $s->ID_SEMINAR ? 'selected' : '' }}>
                        {{ $s->JUDUL_SEMINAR }} ({{ \Carbon\Carbon::parse($s->TANGGAL)->format('d M Y') }})
                    </option>
                @endforeach
            </select>
            @error('ID_SEMINAR') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Pembicara</label>
            <input name="NAMA_PEMBICARA" class="form-control" value="{{ old('NAMA_PEMBICARA') }}" placeholder="Nama lengkap pembicara" required>
            @error('NAMA_PEMBICARA') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Keahlian</label>
            <input name="KEAHLIAN" class="form-control" value="{{ old('KEAHLIAN') }}" placeholder="Bidang keahlian atau topik khusus" required>
            @error('KEAHLIAN') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Institusi/Organisasi</label>
            <input name="INSTITUSI" class="form-control" value="{{ old('INSTITUSI') }}" placeholder="Nama institusi atau organisasi" required>
            @error('INSTITUSI') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pembicara</button>
        <a href="{{ route('pembicaras.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal</a>
    </form>
@endsection
