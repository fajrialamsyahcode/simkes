<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RuanganMiddleware
{
    /**
     * Handle an incoming request.
     * Hanya role r_jiwa, r_kesehatan, atau lab_narkoba yang bisa akses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (! auth()->user()->isRuangan()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk petugas ruangan medis.');
        }

        return $next($request);
    }
}
