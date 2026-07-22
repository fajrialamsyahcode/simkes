<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Services\SuketPdfService;

class DokumenHasilController extends Controller
{
    private const DISK = 'local';

    public function upload(Request $request, Pendaftaran $pendaftaran)
    {
        // Hanya boleh upload jika sudah bayar dan bukan status draft/menunggu
        if (! $pendaftaran->status_bayar || in_array($pendaftaran->status, ['draft', 'menunggu'])) {
            return back()->with('error', 'Dokumen hasil hanya bisa diupload setelah pembayaran diverifikasi dan data pemeriksaan sudah diisi.');
        }

        $request->validate([
            'file_surat' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'max:10240',
            ],
        ]);

        $suket = $pendaftaran->ensureHasilSuket();
        $oldPath = $suket->file_surat;
        $path = $request->file('file_surat')->store(
            'dokumen_hasil/' . $pendaftaran->jenis_layanan,
            self::DISK
        );

        if ($oldPath && $oldPath !== $path && Storage::disk(self::DISK)->exists($oldPath)) {
            Storage::disk(self::DISK)->delete($oldPath);
        }

        $suket->file_surat = $path;

        if (! $suket->token_verifikasi) {
            $suket->token_verifikasi = $this->generateToken($suket::class);
        }

        $suket->save();
        $pendaftaran->update(['status' => 'selesai']);

        return back()->with('success', 'Dokumen hasil berhasil diupload.');
    }

    public function show(Pendaftaran $pendaftaran): BinaryFileResponse
    {
        [$suket, $fullPath] = $this->resolveDocument($pendaftaran);

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . $this->downloadName($pendaftaran, $suket->file_surat) . '"',
        ]);
    }

    public function download(Pendaftaran $pendaftaran): StreamedResponse
    {
        [$suket] = $this->resolveDocument($pendaftaran);

        return Storage::disk(self::DISK)->download(
            $suket->file_surat,
            $this->downloadName($pendaftaran, $suket->file_surat)
        );
    }

    private function resolveDocument(Pendaftaran $pendaftaran): array
    {
        $suket = $pendaftaran->hasilSuket();

        abort_unless($suket && $suket->file_surat, 404, 'Dokumen hasil belum tersedia.');
        abort_unless(Storage::disk(self::DISK)->exists($suket->file_surat), 404, 'File dokumen hasil tidak ditemukan.');

        return [$suket, Storage::disk(self::DISK)->path($suket->file_surat)];
    }

    private function downloadName(Pendaftaran $pendaftaran, string $path): string
    {
        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';
        $baseName = Str::slug($pendaftaran->label_layanan . ' ' . $pendaftaran->no_rm . ' ' . $pendaftaran->nama_lengkap);

        return ($baseName ?: 'dokumen-hasil') . '.' . $extension;
    }

    private function generateToken(string $modelClass): string
    {
        do {
            $token = Str::random(40);
        } while ($modelClass::where('token_verifikasi', $token)->exists());

        return $token;
    }

    public function generatePdf(Request $request, Pendaftaran $pendaftaran, SuketPdfService $pdfService)
    {
        // Hanya boleh generate jika sudah bayar dan bukan status draft/menunggu
        if (! $pendaftaran->status_bayar || in_array($pendaftaran->status, ['draft', 'menunggu'])) {
            return back()->with('error', 'Dokumen hasil hanya bisa digenerate setelah data pemeriksaan sudah diisi.');
        }

        $request->validate([
            'nomor_surat' => 'required|string|max:100',
        ]);

        $pendaftaran->update([
            'nomor_surat' => $request->nomor_surat,
        ]);

        [$success, $message, $path] = $pdfService->generatePdf($pendaftaran);

        if ($success) {
            return back()->with('success', $message);
        }

        return back()->with('error', $message);
    }
}
