<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User; 
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException; 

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
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi input dari form
        $request->validate([
            'role' => ['required', 'string'],
            'nrp' => ['required', 'string'],
        ]);

        // 2. Cari pengguna berdasarkan role dan nrp
        $user = User::where('role', $request->role)
                    ->where('nrp', $request->nrp)
                    ->first();

        // 3. Jika pengguna ditemukan, loginkan. Jika tidak, kembalikan dengan error.
        if (!$user) {
            throw ValidationException::withMessages([
                'nrp' => __('Kombinasi Peran dan NRP tidak ditemukan atau tidak cocok.'),
            ]);
        }
        
        // 4. Proses Login jika berhasil
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(route('home', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}