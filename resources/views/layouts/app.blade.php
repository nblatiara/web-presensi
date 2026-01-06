<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Presensi Face Recognition</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
<nav class="navbar">
    <div class="nav-left">
        <h2>Sistem Presensi Mahasiswa (Face Recognition)</h2>
    </div>

    <ul class="nav-menu">
        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>

        {{-- MENU DOSEN --}}
        @if(auth()->user()->role === 'dosen')
            <li><a href="{{ route('mahasiswa.index') }}">Mahasiswa</a></li>
            <li><a href="{{ route('rekap.index') }}">Rekap Presensi</a></li>
        @endif

        {{-- MENU MAHASISWA --}}
        @if(auth()->user()->role === 'mahasiswa' && auth()->user()->mahasiswa)
            <li>
                <a href="{{ route('mahasiswa.wajah', auth()->user()->mahasiswa->id) }}">
                    Registrasi Wajah
                </a>
            </li>
            <li>
                <a href="{{ route('presensi.index', auth()->user()->mahasiswa->id) }}">
                    Presensi
                </a>
            </li>
            <li>
                <a href="{{ route('rekap.saya', auth()->user()->mahasiswa->id) }}">
                    Rekap Kehadiran
                </a>
            </li>
        @endif
    </ul>

    <div class="nav-right">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

@stack('scripts')

</body>
</html>
