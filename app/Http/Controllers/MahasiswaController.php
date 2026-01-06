<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    // =====================
    // DOSEN
    // =====================

    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required'
        ]);

        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'user_id' => null,
        ]);

        return redirect()->route('mahasiswa.index');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required'
        ]);

        $mahasiswa->update($request->only('nim', 'nama'));
        return redirect()->route('mahasiswa.index');
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);
        return redirect()->route('mahasiswa.index');
    }

    // =====================
    // MAHASISWA (DIRI SENDIRI)
    // =====================

    public function wajahSaya()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->firstOrFail();
        return view('mahasiswa.wajah', compact('mahasiswa'));
    }

    public function simpanWajahSaya(Request $request)
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'image' => 'required',
            'descriptor' => 'required',
        ]);

        $image = preg_replace('#^data:image/\w+;base64,#i', '', $request->image);
        $image = base64_decode($image);

        $filename = 'wajah_' . $mahasiswa->id . '.png';

        file_put_contents(
            storage_path('app/public/wajah/' . $filename),
            $image
        );

        $mahasiswa->update([
            'foto_wajah'      => 'wajah/' . $filename,
            'face_descriptor' => $request->descriptor
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Wajah berhasil diregistrasi');
    }
}