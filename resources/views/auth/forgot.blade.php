@extends('layouts.app')

@section('content')
    <div class="row justify-content-center mt-4">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">Lupa Password</div>
                <div class="card-body">
                    @if(isset($message))
                        <div class="alert alert-info">{{ $message }} <br> <strong>{{ $resetUrl ?? '' }}</strong></div>
                    @endif
                    <form method="POST" action="{{ route('password.forgot.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Masukkan email Anda</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary">Kirim Link Reset (dev)</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
