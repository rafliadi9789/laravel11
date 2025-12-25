<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan Auth di-import
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah pengguna sudah login DAN apakah perannya adalah 'Admin'
        // Pastikan nilai 'Admin' sama persis dengan yang Anda simpan di database
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            // Jika tidak, redirect ke halaman home atau tampilkan error 403 (Forbidden)
            // atau redirect ke halaman login jika mereka belum login sama sekali
            if (!Auth::check()) {
                return redirect()->route('login');
            }
            // Jika sudah login tapi bukan Admin, redirect ke home dengan pesan error
            return redirect('/')->with('error', 'Anda tidak memiliki hak akses Admin.');
            // Alternatif: abort(403, 'ANDA TIDAK MEMILIKI HAK AKSES ADMIN.'); 
        }

        return $next($request);
    }
}