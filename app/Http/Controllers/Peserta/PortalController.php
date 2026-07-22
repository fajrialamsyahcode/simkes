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

        // Cek apakah waktu pembayaran sudah habis
        if ($pendaftaran->isExpired()) {
            return back()->with('error', 'Waktu pembayaran sudah habis (lebih dari 30 menit). Kode antrean Anda hangus. Silakan daftar ulang.');
        }

        if ($pendaftaran->status_bayar) {
            return back()->with('error', 'Pembayaran sudah terverifikasi sebelumnya.');
        }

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

        if (in_array(auth()->user()->role, ['admin', 'petugas'])) {
            $pendaftaran = Pendaftaran::findOrFail($request->pendaftaran_id);
        } else {
            $pendaftaran = auth()->user()->pendaftarans()->findOrFail($request->pendaftaran_id);
        }

        // Jika layanan kesehatan jiwa (rohani) dan sudah isi psikotes, generate otomatis jika belum ada PDF
        if ($pendaftaran->jenis_layanan === 'sehat_rohani' && $pendaftaran->bigFiveResult) {
            if ($pendaftaran->status !== 'selesai' || !$pendaftaran->nomor_surat) {
                $pendaftaran->update([
                    'status' => 'selesai',
                    'tanggal_pemeriksaan' => $pendaftaran->tanggal_pemeriksaan ?? now(),
                    'nomor_surat' => $pendaftaran->nomor_surat ?? ('440/RSUD/' . str_pad($pendaftaran->id, 4, '0', STR_PAD_LEFT) . '/' . date('Y')),
                ]);
            }

            $suket = \App\Models\SuketRohani::firstOrNew(['pendaftaran_id' => $pendaftaran->id]);
            if (!$suket->exists) {
                $suket->fill([
                    'no_rm' => $pendaftaran->no_rm,
                    'nama_dokter' => 'dr. Spesialis Kedokteran Jiwa',
                    'psikopatologi' => 'Dalam Batas Normal / Tidak Ditemukan Kelainan',
                    'kepribadian' => 'Sesuai hasil profil Big Five',
                    'kecerdasan' => 'Rata-rata (Normal)',
                    'fungsi_eksekutif' => 'Baik',
                    'status_hasil' => 'sehat_jiwa',
                    'catatan' => 'Diterbitkan otomatis oleh sistem SIMKES berdasarkan hasil Psikotes Kepribadian.',
                ]);
                $suket->token_verifikasi = Str::random(32);
                $suket->save();
            } else if (!$suket->psikopatologi) {
                $suket->update([
                    'psikopatologi' => 'Dalam Batas Normal / Tidak Ditemukan Kelainan',
                    'kepribadian' => 'Sesuai hasil profil Big Five',
                    'kecerdasan' => 'Rata-rata (Normal)',
                    'fungsi_eksekutif' => 'Baik',
                ]);
            }

            // Hapus file lama jika sebelumnya digenerate dalam keadaan kosong, agar ter-generate ulang dengan lengkap
            if ($suket->file_surat && Storage::disk('local')->exists($suket->file_surat)) {
                Storage::disk('local')->delete($suket->file_surat);
                $suket->update(['file_surat' => null]);
            }

            if (!$suket->file_surat || !Storage::disk('local')->exists($suket->file_surat)) {
                $bigFive = $pendaftaran->bigFiveResult;
                $tanggal_cetak = date('d F Y');
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.suket-rohani', compact('pendaftaran', 'suket', 'bigFive', 'tanggal_cetak'));
                $filename = 'suket_rohani_' . $pendaftaran->id . '_' . time() . '.pdf';
                Storage::disk('local')->put($filename, $pdf->output());
                $suket->update(['file_surat' => $filename]);
            }
        }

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
