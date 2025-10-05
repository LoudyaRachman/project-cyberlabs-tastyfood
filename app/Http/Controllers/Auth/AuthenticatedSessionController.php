<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    // Tampilkan halaman login
    public function create(): View
    {
        return view('admin.login');
    }

    // Proses login
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba login dengan credentials yang diberikan
        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Regenerate session setelah berhasil login
        $request->session()->regenerate();

        // Cek apakah user yang login adalah admin dengan email tertentu
        if (Auth::user()->email !== 'admin@tastyfood.com') {
            // Kalau bukan admin, logout dan reset session
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Hanya admin yang bisa login.',
            ]);
        }

        // Redirect ke dashboard admin
        return redirect()->intended('/admin/dashboard');
    }

    // Proses logout
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'Anda telah logout, silakan login kembali.');
    }
}
