<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QrPendaftaranController extends Controller
{
    public function index()
    {
        return view('admin.qr.index', [
            'title'    => 'Buat QR Pendaftaran',
            'subtitle' => 'Kiosk / Pendaftaran On-Site',
        ]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'jenis_layanan' => 'required|in:sehat_jasmani,sehat_rohani,bebas_napza',
        ]);

        $layanan = $request->jenis_layanan;
        $kode    = Pendaftaran::generateKodeAntrean($layanan);
        $token   = Str::random(40);

        $draft = Pendaftaran::create([
            'jenis_layanan'       => $layanan,
            'kode_antrean'        => $kode,
            'token_pendaftaran'   => $token,
            'status'              => 'draft',
            'tanggal_pemeriksaan' => now()->toDateString(),
        ]);

        return redirect()->route('admin.qr.show', $draft->id);
    }

    public function show(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->status !== 'draft') {
            return redirect()->route('admin.qr.index')->with('error', 'Token QR sudah terpakai.');
        }

        $url = route('peserta.register'); // Arahkan ke halaman pendaftaran akun baru

        return view('admin.qr.show', [
            'title'       => 'QR Code Pendaftaran',
            'pendaftaran' => $pendaftaran,
            'url'         => $url,
        ]);
    }
}
