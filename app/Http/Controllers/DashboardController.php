<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ======================
        // DATA UNTUK DOSEN
        // ======================
        if ($user->role === 'dosen') {
            return view('dashboard', [
                'totalMahasiswa'   => Mahasiswa::count(),
                'totalPresensi'    => Presensi::count(),
                'totalHadir'       => Presensi::where('status', 'hadir')->count(),
                'totalSakit'       => Presensi::where('status', 'sakit')->count(),
                'totalAlpha'       => Presensi::where('status', 'alpha')->count(),
            ]);
        }

        // ======================
        // DATA UNTUK MAHASISWA
        // ======================
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();

        $presensiHariIni = false;

        if ($mahasiswa) {
            $presensiHariIni = Presensi::where('mahasiswa_id', $mahasiswa->id)
                ->whereDate('tanggal', now())
                ->exists();
        }

        return view('dashboard', [
            'presensiHariIni' => $presensiHariIni,
            'totalHadir'      => Presensi::where('mahasiswa_id', $mahasiswa?->id)
                                    ->where('status', 'hadir')
                                    ->count(),
            'totalSakit'      => Presensi::where('mahasiswa_id', $mahasiswa?->id)
                                    ->where('status', 'sakit')
                                    ->count(),
            'totalAlpha'      => Presensi::where('mahasiswa_id', $mahasiswa?->id)
                                    ->where('status', 'alpha')
                                    ->count(),
        ]);
    }
}