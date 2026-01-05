<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Peserta Seminar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4F46E5;
            --secondary-color: #10B981;
            --danger-color: #EF4444;
            --warning-color: #F59E0B;
        }

        body {
            background-color: #F3F4F6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 15px;
            line-height: 1.4;
            color: #111827;
            margin: 0;
            padding: 0;
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, #6366F1 100%);
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            padding: .5rem 0;
        }

        .navbar-custom .navbar-brand { font-weight: 700; font-size: 1.25rem; color: #fff !important; }
        .navbar-custom .nav-link { color: rgba(255,255,255,0.9) !important; margin: 0 8px; }

        /* Make main content fill available width to avoid large empty side areas */
        .main-content { width: 100%; max-width: none; margin: 0 auto; padding: 0 12px; }

        .card { border-radius: 8px; margin-bottom: .6rem; }
        .card .card-header { padding: .45rem .75rem; }
        .card .card-body { padding: .6rem .75rem; }

        .stat-card { border-left: 4px solid var(--primary-color); }

        .table { width: 100%; }
        .table th, .table td { padding: .45rem .6rem; vertical-align: middle; }

        /* Tighter row spacing globally to remove large vertical gaps */
        .row.mb-4 { margin-bottom: .7rem !important; }

        /* Reduce spacing inside light lists used in cards */
        .bg-light { padding: .35rem .5rem !important; }

        .table-responsive { margin-bottom: 0; }

        .badge { display: inline-block; max-width: 280px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        html, body { overflow-x: hidden; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="{{ route('dashboard') }}">Data Peserta Seminar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('seminars.index') }}"><i class="fas fa-calendar"></i> Seminar</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pesertas.index') }}"><i class="fas fa-users"></i> Peserta</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pembicaras.index') }}"><i class="fas fa-microphone"></i> Pembicara</a></li>

                @auth
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-light ms-2">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
