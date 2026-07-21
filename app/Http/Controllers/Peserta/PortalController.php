<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortalController extends Controller
{
    public function registerForm()
    {
        return view('peserta.portal.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'peserta',
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect()->route('peserta.dashboard')->with('success', 'Akun berhasil dibuat! Silakan mulai pendaftaran layanan Anda.');
    }

    public function dashboard()
    {
        $pendaftarans = auth()->user()->pendaftarans()->latest()->get();

        return view('peserta.portal.dashboard', compact('pendaftarans'));
    }

    public function uploadBukti(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftarans,id',
            'bukti_bayar' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $pendaftaran = auth()->user()->pendaftarans()->findOrFail($request->pendaftaran_id);

        if ($request->hasFile('bukti_bayar')) {
            $path = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
            $pendaftaran->update(['bukti_bayar' => $path]);
        }

        return back()->with('success', 'Bukti pembayaran berhasil diupload. Silakan tunggu verifikasi admin.');
    }

    public function downloadHasil(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftarans,id',
        ]);

        $pendaftaran = auth()->user()->pendaftarans()->findOrFail($request->pendaftaran_id);
        abort_unless($pendaftaran->status === 'selesai', 404, 'Dokumen hasil belum tersedia.');

        $suket = $pendaftaran->hasilSuket();
        abort_unless($suket && $suket->file_surat, 404, 'Dokumen hasil belum tersedia.');
        abort_unless(Storage::disk('local')->exists($suket->file_surat), 404, 'File dokumen hasil tidak ditemukan.');

        return Storage::disk('local')->download(
            $suket->file_surat,
            $this->downloadName($pendaftaran, $suket->file_surat)
        );
    }

    private function downloadName(Pendaftaran $pendaftaran, string $path): string
    {
        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';
        $baseName = Str::slug($pendaftaran->label_layanan . ' ' . $pendaftaran->no_rm . ' ' . $pendaftaran->nama_lengkap);

        return ($baseName ?: 'dokumen-hasil') . '.' . $extension;
    }
}
