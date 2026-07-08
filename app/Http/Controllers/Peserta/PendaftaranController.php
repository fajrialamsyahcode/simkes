<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\PendaftaranRequest;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    /**
     * Tampilkan form pendaftaran berdasarkan token dari QR Code.
     */
    public function form($token)
    {
        $pendaftaran = Pendaftaran::where('token_pendaftaran', $token)
            ->where('status', 'draft')
            ->first();

        if (!$pendaftaran) {
            abort(404, 'Link pendaftaran tidak valid atau sudah kadaluarsa/terpakai.');
        }

        return view('peserta.daftar.form', [
            'layanan'      => $pendaftaran->jenis_layanan,
            'labelLayanan' => $pendaftaran->label_layanan,
            'token'        => $token,
        ]);
    }

    /**
     * Simpan data pendaftaran dari form peserta.
     */
    public function simpan(PendaftaranRequest $request, $token)
    {
        $pendaftaran = Pendaftaran::where('token_pendaftaran', $token)
            ->where('status', 'draft')
            ->first();

        if (!$pendaftaran) {
            abort(404, 'Sesi pendaftaran tidak valid.');
        }

        $validated = $request->validated();
        $parameterNarkoba = $validated['parameter'] ?? $request->input('parameter', '3');
        unset($validated['parameter']);

        // Upload foto
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('foto_peserta', 'public');
            $validated['foto'] = $path;
        }

        // Generate No RM karena pendaftaran sudah fix
        $validated['no_rm'] = Pendaftaran::generateNoRm();

        // Hanguskan token dan set status menjadi menunggu
        $validated['token_pendaftaran'] = null;
        $validated['status']            = 'menunggu';

        // Update row pendaftaran (yang tadinya draft)
        $pendaftaran->update($validated);

        // Jika bebas napza, simpan parameter ke suket_narkobas
        if ($pendaftaran->jenis_layanan === 'bebas_napza') {
            $pendaftaran->suketNarkoba()->create([
                'no_rm'     => $pendaftaran->no_rm,
                'parameter' => $parameterNarkoba,
            ]);
        } elseif ($pendaftaran->jenis_layanan === 'sehat_jasmani') {
            $pendaftaran->suketSehat()->create([
                'no_rm' => $pendaftaran->no_rm,
            ]);
        } elseif ($pendaftaran->jenis_layanan === 'sehat_rohani') {
            $pendaftaran->suketRohani()->create([
                'no_rm' => $pendaftaran->no_rm,
            ]);
        }

        return redirect()->route('pendaftaran.sukses', $pendaftaran->kode_antrean);
    }

    /**
     * Tampilkan halaman sukses berisi kode antrean dan no rm
     */
    public function sukses($kode_antrean)
    {
        $pendaftaran = Pendaftaran::where('kode_antrean', $kode_antrean)->firstOrFail();

        return view('peserta.daftar.sukses', [
            'pendaftaran' => $pendaftaran,
        ]);
    }
}
