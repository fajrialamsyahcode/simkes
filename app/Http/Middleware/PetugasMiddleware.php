<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PetugasMiddleware
{
    /**
     * Admin atau Petugas bisa mengakses panel.
     * Peserta biasa tidak boleh masuk.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (! auth()->user()->isStaff()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk petugas atau administrator.');
        }

        return $next($request);
    }
}
