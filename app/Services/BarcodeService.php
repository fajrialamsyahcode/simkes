<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * BarcodeService
 *
 * Generate QR Code untuk surat keterangan.
 * QR Code mengarah ke route: /verifikasi/surat/{token}
 *
 * Implementasi upload & embed PDF akan diselesaikan di Tahap 4.
 */
class BarcodeService
{
    /**
     * Generate QR Code SVG untuk token surat tertentu.
     *
     * @param  string  $token  Token unik surat keterangan
     * @param  int     $size   Ukuran QR Code dalam pixel
     * @return string          SVG string siap embed ke HTML/PDF
     */
    public function generateQrCode(string $token, int $size = 150): string
    {
        $url = route('surat.verifikasi', $token);

        return QrCode::format('svg')
            ->size($size)
            ->errorCorrection('H')
            ->generate($url);
    }

    /**
     * Generate token unik untuk surat keterangan.
     */
    public function generateToken(): string
    {
        return bin2hex(random_bytes(16));
    }

    /**
     * URL verifikasi untuk token tertentu.
     */
    public function verificationUrl(string $token): string
    {
        return route('surat.verifikasi', $token);
    }
}
