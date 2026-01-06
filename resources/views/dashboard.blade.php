@extends('layouts.app')

@section('content')
<div class="w-full px-8 py-6 min-h-screen bg-gray-100">

    @if(auth()->user()->role === 'mahasiswa')

    <!-- HEADER -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Halo, {{ auth()->user()->name }} 👋
        </h1>
        <h3>
            Role: <span class="font-semibold capitalize">{{ auth()->user()->role }}</span>
        </h3>
    </div>

    <!-- STATUS CARD -->
    <div class="table-wrapper">
        <table class="status-table">
            <thead>
                <tr>
                    <th>Status Presensi Hari Ini</th>
                    <th>Total Hadir</th>
                    <th>Total Sakit</th>
                    <th>Total Alpha</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>
                        @if($presensiHariIni)
                            <span class="badge badge-success">
                                Sudah Presensi
                            </span>
                        @else
                            <span class="badge badge-warning">
                                Belum Presensi
                            </span>
                        @endif
                    </td>

                    <td class="text-center text-hadir">
                        {{ $totalHadir }}
                    </td>

                    <td class="text-center text-sakit">
                        {{ $totalSakit }}
                    </td>

                    <td class="text-center text-alpha">
                        {{ $totalAlpha }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="action-grid">
        <a href="{{ route('presensi.index') }}" class="btn-presensi">
            📷 Presensi Sekarang
        </a>

        <a href="{{ route('rekap.saya') }}" class="btn-rekap">
            📊 Rekap Kehadiran
        </a>

        <a href="{{ route('mahasiswa.wajah') }}" class="btn-wajah">
            🧑 Registrasi Wajah
        </a>
    </div>

    @else

    <div class="card">
        <h2>Dashboard Dosen</h2>
        <p>Ringkasan Presensi Mahasiswa</p>
    </div>

    <div class="card table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Total Mahasiswa</th>
                    <th>Total Presensi</th>
                    <th>Total Hadir</th>
                    <th>Total Sakit</th>
                    <th>Total Alpha</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $totalMahasiswa }}</td>
                    <td>{{ $totalPresensi }}</td>
                    <td class="badge-hadir">{{ $totalHadir }}</td>
                    <td class="badge-sakit">{{ $totalSakit }}</td>
                    <td class="badge-alpha">{{ $totalAlpha }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="action-grid">
        <a href="{{ route('mahasiswa.index') }}" class="btn-blue">
            👥 Kelola Mahasiswa
        </a>

        <a href="{{ route('rekap.index') }}" class="btn-green">
            📊 Rekap Presensi
        </a>
    </div>
    @endif
</div>
@endsection