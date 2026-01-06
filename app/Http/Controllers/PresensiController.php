<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Presensi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth::id())->firstOrFail();

        if (!$mahasiswa->face_descriptor) {
            abort(403, 'Wajah belum diregistrasi');
        }

        return view('presensi.index', [
            'faceDescriptor' => $mahasiswa->face_descriptor
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto_presensi' => 'required',
            'status' => 'required',
            'scan_descriptor' => 'required'
        ]);

        $mahasiswa = Mahasiswa::where('user_id', auth::id())->firstOrFail();

        $registered = json_decode($mahasiswa->face_descriptor, true);
        $scanned    = json_decode($request->scan_descriptor, true);

        if (!$registered || !$scanned) {
            abort(403, 'Data wajah tidak valid');
        }

        // hitung jarak euclidean (PHP)
        $sum = 0;
        for ($i = 0; $i < count($registered); $i++) {
            $sum += pow($registered[$i] - $scanned[$i], 2);
        }
        $distance = sqrt($sum);

        if ($distance > 0.45) {
            return redirect()->route('presensi.index')
                ->with('error', 'Wajah tidak sesuai');
        }

        $image = preg_replace('#^data:image/\w+;base64,#i', '', $request->foto_presensi);
        $image = base64_decode($image);

        $filename = 'presensi_' . $mahasiswa->id . '_' . now()->format('Ymd_His') . '.png';

        file_put_contents(
            storage_path('app/public/presensi/' . $filename),
            $image
        );

        Presensi::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tanggal'      => now()->toDateString(),
            'waktu'        => now()->toTimeString(),
            'status'       => $request->status,
            'foto_presensi'=> 'presensi/' . $filename,
        ]);

        return redirect()->route('rekap.saya')
            ->with('success', 'Presensi berhasil');
    }
}