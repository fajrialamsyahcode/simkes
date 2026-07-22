<?php

namespace App\Services;

use App\Models\Pendaftaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SuketPdfService
{
    private const DISK = 'local';

    /**
     * Generate PDF berdasarkan jenis layanan Pendaftaran
     * 
     * @param Pendaftaran $pendaftaran
     * @return array [bool $success, string $message, string $path]
     */
    public function generatePdf(Pendaftaran $pendaftaran): array
    {
        $suket = $pendaftaran->hasilSuket();

        if (!$suket) {
            return [false, 'Data pemeriksaan belum diisi.', ''];
        }

        // Generate Token Verifikasi jika belum ada
        if (!$suket->token_verifikasi) {
            $suket->token_verifikasi = $this->generateToken($suket::class);
        }

        // Siapkan Data untuk View
        $data = $this->prepareData($pendaftaran, $suket);

        // Pilih view berdasarkan jenis layanan
        $view = $this->getViewName($pendaftaran->jenis_layanan);
        if (!$view) {
            return [false, 'Jenis layanan tidak valid untuk generate PDF.', ''];
        }

        // Clear OPcache & Blade cache agar Hostinger PHP-FPM selalu membaca file PHP & Blade terbaru
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }
        \Illuminate\Support\Facades\Artisan::call('view:clear');

        // Render PDF
        $pdf = Pdf::loadView($view, $data);
        $pdf->setPaper('A4', 'portrait');

        // Simpan File
        $fileName = Str::slug($pendaftaran->label_layanan . '_' . $pendaftaran->no_rm . '_' . time()) . '.pdf';
        $directory = 'dokumen_hasil/' . $pendaftaran->jenis_layanan;
        $path = $directory . '/' . $fileName;

        // Hapus file lama jika ada
        if ($suket->file_surat && Storage::disk(self::DISK)->exists($suket->file_surat)) {
            Storage::disk(self::DISK)->delete($suket->file_surat);
        }

        Storage::disk(self::DISK)->put($path, $pdf->output());

        // Update Database
        $suket->file_surat = $path;
        $suket->save();

        $pendaftaran->update(['status' => 'selesai']);

        return [true, 'Dokumen hasil berhasil digenerate dan disimpan.', $path];
    }

    private function prepareData(Pendaftaran $pendaftaran, $suket): array
    {
        // Buat QR Code Verifikasi (Base64 SVG agar tidak membutuhkan extension Imagick).
        $urlVerifikasi = route('surat.verifikasi', $suket->token_verifikasi);
        $qrCode = base64_encode(QrCode::format('svg')->size(100)->generate($urlVerifikasi));

        // Cari nama dokter dari jadwal yang dipilih peserta
        $namaDokter = $pendaftaran->jadwal->nama_dokter ?? null;

        $doctor = null;
        if ($namaDokter) {
            $doctor = \App\Models\User::where('name', $namaDokter)->first();
        }

        // Fallback pintar: Jika nama dokter di jadwal adalah string lama (misal "Dokkter 1") 
        // yang sudah diubah di Manajemen Pengguna, cari dokter aktif yang ditugaskan di layanan ini.
        if (!$doctor) {
            $doctor = \App\Models\User::where('is_active', true)
                ->where(function ($query) use ($pendaftaran) {
                    $query->whereJsonContains('penugasan_dokter', $pendaftaran->jenis_layanan)
                        ->orWhere('role', 'petugas');
                })
                ->whereNotNull('signature_image')
                ->first() ?? \App\Models\User::where('is_active', true)
                ->whereJsonContains('penugasan_dokter', $pendaftaran->jenis_layanan)
                ->first();

            if ($doctor) {
                $namaDokter = $doctor->name;
            }
        }

        // Pastikan locale Carbon adalah bahasa Indonesia
        \Carbon\Carbon::setLocale('id');

        $data = [
            'pendaftaran' => $pendaftaran,
            'suket' => $suket,
            'qrCode' => $qrCode,
            'qrCodeMime' => 'image/svg+xml',
            'urlVerifikasi' => $urlVerifikasi,
            'tanggal_cetak' => \Carbon\Carbon::now()->translatedFormat('d F Y'),
            'namaDokter' => $namaDokter,
            'doctorSignature' => $doctor ? $doctor->signature_image : null,
            'nipDokter' => $doctor ? $doctor->nip : null,
        ];

        // Tambahan khusus untuk rohani
        if ($pendaftaran->jenis_layanan === 'sehat_rohani') {
            $data['bigFive'] = $pendaftaran->bigFiveResult;
        }

        // Tambahan khusus narkoba
        if ($pendaftaran->jenis_layanan === 'bebas_napza') {
            $data['zatList'] = $suket->getZatList();
        }

        return $data;
    }

    private function getViewName(string $jenisLayanan): ?string
    {
        return match ($jenisLayanan) {
            'sehat_jasmani' => 'pdf.suket-sehat',
            'sehat_rohani'  => 'pdf.suket-rohani',
            'bebas_napza'   => 'pdf.suket-narkoba',
            default         => null,
        };
    }

    private function generateToken(string $modelClass): string
    {
        do {
            $token = Str::random(40);
        } while ($modelClass::where('token_verifikasi', $token)->exists());

        return $token;
    }
}
