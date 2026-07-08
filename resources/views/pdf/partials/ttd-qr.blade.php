<table style="width: 100%; margin-top: 50px;">
    <tr>
        <td style="width: 60%;"></td>
        <td style="width: 40%; text-align: center;">
            Parepare, {{ $tanggal_cetak }}<br>
            <strong>Dokter Pemeriksa / Penanggung Jawab</strong>

            <div style="margin: 20px 0;">
                <img src="data:{{ $qrCodeMime ?? 'image/svg+xml' }};base64,{{ $qrCode }}" alt="QR Code"
                    style="width: 80px; height: 80px;">
                <div style="font-size: 9px; margin-top: 5px; color: #555;">Scan QR Code untuk verifikasi keaslian dokumen
                </div>
            </div>

            <span style="text-decoration: underline; font-weight: bold;">( .........................................
                )</span><br>
            NIP. ........................................
        </td>
    </tr>
</table>
