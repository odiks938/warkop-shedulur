<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        // Periksa apakah pengguna sudah login
        if (!auth()->check()) {
            return redirect()->route('masuk');
        }

        // Periksa peran pengguna
        if (!in_array(auth()->user()->peran, $peran)) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
