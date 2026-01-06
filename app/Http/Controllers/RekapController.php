<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekapController extends Controller
{
    // REKAP UNTUK DOSEN
    public function index(Request $request)
    {
        $query = Presensi::with('mahasiswa');

        if ($request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $presensis = $query->orderBy('tanggal', 'desc')->get();

        return view('rekap.index', compact('presensis'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:hadir,sakit,alpha'
        ]);

        Presensi::where('id', $id)->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status presensi diperbarui');
    }

    // REKAP UNTUK MAHASISWA
    public function rekapSaya(Request $request)
    {
        $mahasiswa = Mahasiswa::where('user_id', auth::id())->firstOrFail();

        $query = Presensi::where('mahasiswa_id', $mahasiswa->id);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $presensis = $query
            ->orderBy('tanggal', 'desc')
            ->orderBy('waktu', 'desc')
            ->get();

        return view('rekap.saya', compact('presensis'));
    }
}

