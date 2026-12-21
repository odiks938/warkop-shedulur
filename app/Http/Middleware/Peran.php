<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Peran
{
    public function handle(
        Request $request,
        Closure $next,
        ...$peran
    ): Response {

        // Memeriksa apakah pengguna sudah login
        if (!auth()->check()) {
            return redirect()->route('masuk');
        }

        // Memeriksa hak akses pengguna
        $pengguna = auth()->user();

        if (!in_array($pengguna->peran, $peran)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
