<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1️⃣ LOGIN DULU
        $request->authenticate();

        // 2️⃣ REGENERATE SESSION
        $request->session()->regenerate();

        // 3️⃣ BARU AMBIL USER
        $user = Auth::user();

        // 4️⃣ SAFETY CHECK (PENTING)
        if (!$user) {
            Auth::logout();
            return redirect()->route('login');
        }

        // 5️⃣ AUTO-BUAT MAHASISWA JIKA PERLU
        if ($user->role === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();

            if (!$mahasiswa) {
                Mahasiswa::create([
                    'user_id' => $user->id,
                    'nim'     => $user->email, // placeholder
                    'nama'    => $user->name,
                ]);
            }
        }

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
