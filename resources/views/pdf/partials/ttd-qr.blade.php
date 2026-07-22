<table style="width: 100%; margin-top: 50px;">
    <tr>
        <td style="width: 60%;"></td>
        <td style="width: 40%; text-align: center;">
            Parepare, {{ $tanggal_cetak ?? date('d F Y') }}<br>
            <strong>Dokter Pemeriksa / Penanggung Jawab</strong>

            <div style="margin: 20px 0; min-height: 80px;">
                @if (isset($doctorSignature) && $doctorSignature)
                    @php
                        // Membaca file gambar sebagai base64 agar tampil di PDF (karena DOMPDF butuh path absolut atau base64)
                        $imagePath = storage_path('app/public/' . $doctorSignature);
                        $imageData = '';
                        if (file_exists($imagePath)) {
                            $type = pathinfo($imagePath, PATHINFO_EXTENSION);
                            $data = file_get_contents($imagePath);
                            $imageData = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        }
                    @endphp
                    @if (isset($imageData) && $imageData)
                        <img src="{{ $imageData }}" alt="Tanda Tangan" style="max-width: 150px; max-height: 80px;">
                    @elseif (isset($qrCode) && $qrCode)
                        <!-- Fallback jika file gambar tidak ditemukan -->
                        <img src="data:{{ $qrCodeMime ?? 'image/svg+xml' }};base64,{{ $qrCode }}" alt="QR Code"
                            style="width: 80px; height: 80px;">
                        <div style="font-size: 9px; margin-top: 5px; color: #555;">Scan QR Code untuk verifikasi
                            keaslian dokumen</div>
                    @elseif (isset($suket) && $suket->token_verifikasi)
                        @php
                            $verifyUrl = url('/verifikasi/' . $suket->token_verifikasi);
                            try {
                                $qrRaw = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                                    ->size(100)
                                    ->generate($verifyUrl);
                                $qrBase64 = base64_encode($qrRaw);
                            } catch (\Throwable $e) {
                                $qrBase64 = null;
                            }
                        @endphp
                        @if ($qrBase64)
                            <img src="data:image/png;base64,{{ $qrBase64 }}" alt="QR Code"
                                style="width: 80px; height: 80px;">
                        @else
                            <div style="border: 1px dashed #999; padding: 10px; font-size: 9px; display: inline-block;">
                                [ QR Verifikasi ]</div>
                        @endif
                        <div style="font-size: 9px; margin-top: 5px; color: #555;">Scan QR Code untuk verifikasi
                            keaslian dokumen</div>
                    @else
                        <div style="border: 1px dashed #999; padding: 10px; font-size: 9px; display: inline-block;">[ QR
                            Verifikasi ]</div>
                    @endif
                @else
                    @if (isset($qrCode) && $qrCode)
                        <!-- Fallback QR Verifikasi -->
                        <img src="data:{{ $qrCodeMime ?? 'image/svg+xml' }};base64,{{ $qrCode }}" alt="QR Code"
                            style="width: 80px; height: 80px;">
                        <div style="font-size: 9px; margin-top: 5px; color: #555;">Scan QR Code untuk verifikasi
                            keaslian dokumen</div>
                    @elseif (isset($suket) && $suket->token_verifikasi)
                        @php
                            $verifyUrl = url('/verifikasi/' . $suket->token_verifikasi);
                            try {
                                $qrRaw = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                                    ->size(100)
                                    ->generate($verifyUrl);
                                $qrBase64 = base64_encode($qrRaw);
                            } catch (\Throwable $e) {
                                $qrBase64 = null;
                            }
                        @endphp
                        @if ($qrBase64)
                            <img src="data:image/png;base64,{{ $qrBase64 }}" alt="QR Code"
                                style="width: 80px; height: 80px;">
                        @else
                            <div style="border: 1px dashed #999; padding: 10px; font-size: 9px; display: inline-block;">
                                [ QR Verifikasi ]</div>
                        @endif
                        <div style="font-size: 9px; margin-top: 5px; color: #555;">Scan QR Code untuk verifikasi
                            keaslian dokumen</div>
                    @else
                        <div style="border: 1px dashed #999; padding: 10px; font-size: 9px; display: inline-block;">[ QR
                            Verifikasi ]</div>
                    @endif
                @endif
            </div>

            <span style="text-decoration: underline; font-weight: bold;">
                @if (isset($namaDokter) && $namaDokter)
                    {{ $namaDokter }}
                @elseif (isset($suket) && $suket->nama_dokter)
                    {{ $suket->nama_dokter }}
                @else
                    dr. Spesialis Kedokteran Jiwa
                @endif
            </span><br>
            NIP dokter.
            {{ isset($nipDokter) && $nipDokter ? $nipDokter : (isset($suket->nip_dokter) ? $suket->nip_dokter : '........................................') }}
        </td>
    </tr>
</table>
