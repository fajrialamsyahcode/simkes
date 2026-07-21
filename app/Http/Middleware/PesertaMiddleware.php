<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PesertaMiddleware
{
    /**
     * Handle an incoming request.
     * Hanya role peserta yang bisa akses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login sebagai peserta terlebih dahulu.');
        }

        if (! auth()->user()->isPeserta()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk peserta/pasien.');
        }

        return $next($request);
    }
}
