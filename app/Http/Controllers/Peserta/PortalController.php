<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortalController extends Controller
{
    public function loginForm()
    {
        return view('peserta.portal.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'no_rm' => 'required|string',
            'kode_antrean' => 'required|string',
        ]);

        $pendaftaran = Pendaftaran::where('no_rm', $request->no_rm)
            ->where('kode_antrean', $request->kode_antrean)
            ->first();

        if (!$pendaftaran) {
            return back()->with('error', 'Kombinasi No. RM dan Kode Antrean tidak ditemukan.');
        }

        // Simpan sesi login peserta
        session(['peserta_id' => $pendaftaran->id]);

        return redirect()->route('peserta.dashboard');
    }

    public function dashboard()
    {
        $pesertaId = session('peserta_id');
        if (!$pesertaId) {
            return redirect()->route('peserta.login');
        }

        $pendaftaran = Pendaftaran::findOrFail($pesertaId);

        // Ambil data suket jika sudah ada (untuk semua status >= diperiksa)
        $suket = $pendaftaran->hasilSuket();

        return view('peserta.portal.dashboard', compact('pendaftaran', 'suket'));
    }

    public function uploadBukti(Request $request)
    {
        $pesertaId = session('peserta_id');
        if (!$pesertaId) {
            return redirect()->route('peserta.login');
        }

        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $pendaftaran = Pendaftaran::findOrFail($pesertaId);

        if ($request->hasFile('bukti_bayar')) {
            $path = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
            $pendaftaran->update(['bukti_bayar' => $path]);
        }

        return redirect()->route('peserta.dashboard')->with('success', 'Bukti pembayaran berhasil diupload. Silakan tunggu verifikasi admin.');
    }

    public function downloadHasil()
    {
        $pesertaId = session('peserta_id');
        if (!$pesertaId) {
            return redirect()->route('peserta.login');
        }

        $pendaftaran = Pendaftaran::findOrFail($pesertaId);
        abort_unless($pendaftaran->status === 'selesai', 404, 'Dokumen hasil belum tersedia.');

        $suket = $pendaftaran->hasilSuket();
        abort_unless($suket && $suket->file_surat, 404, 'Dokumen hasil belum tersedia.');
        abort_unless(Storage::disk('local')->exists($suket->file_surat), 404, 'File dokumen hasil tidak ditemukan.');

        return Storage::disk('local')->download(
            $suket->file_surat,
            $this->downloadName($pendaftaran, $suket->file_surat)
        );
    }

    public function logout()
    {
        session()->forget('peserta_id');
        return redirect()->route('peserta.login');
    }

    private function downloadName(Pendaftaran $pendaftaran, string $path): string
    {
        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';
        $baseName = Str::slug($pendaftaran->label_layanan . ' ' . $pendaftaran->no_rm . ' ' . $pendaftaran->nama_lengkap);

        return ($baseName ?: 'dokumen-hasil') . '.' . $extension;
    }
}
