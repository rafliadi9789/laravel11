<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan Auth di-import
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role  // Parameter untuk peran yang diizinkan
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Cek apakah pengguna sudah login DAN apakah perannya sesuai dengan yang diizinkan
        if (!Auth::check() || Auth::user()->role !== $role) {
            // Jika tidak, redirect ke halaman home atau tampilkan error 403 (Forbidden)
            // abort(403, 'ANDA TIDAK MEMILIKI AKSES UNTUK HALAMAN INI.');
            return redirect('/')->with('error', 'Anda tidak memiliki hak akses untuk halaman tersebut.');
        }

        return $next($request);
    }
}