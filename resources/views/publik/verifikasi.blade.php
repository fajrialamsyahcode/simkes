<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Keaslian Dokumen - SIMKES</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #F3F4F6;
            margin: 0;
            padding: 2rem 1rem;
            color: #1F2937;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .header {
            text-align: center;
            padding: 2rem;
            border-bottom: 1px solid #E5E7EB;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        .content {
            padding: 2rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 2rem;
            width: 100%;
            box-sizing: border-box;
        }

        .status-valid {
            background: #D1FAE5;
            color: #065F46;
            border: 2px solid #34D399;
        }

        .status-invalid {
            background: #FEE2E2;
            color: #991B1B;
            border: 2px solid #F87171;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed #E5E7EB;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #6B7280;
            font-size: 14px;
            font-weight: 600;
        }

        .detail-value {
            color: #111827;
            font-size: 14px;
            font-weight: 700;
            text-align: right;
        }

        .footer {
            background: #F9FAFB;
            padding: 1.5rem;
            text-align: center;
            font-size: 12px;
            color: #6B7280;
        }

        .icon-check {
            width: 24px;
            height: 24px;
            margin-right: 8px;
            fill: currentColor;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <h1>Sistem Informasi Kesehatan</h1>
            <p style="margin: 5px 0 0; color: #6B7280; font-size: 14px;">RSUD Andi Makkasau Parepare</p>
        </div>

        <div class="content">
            @if ($valid)
                <div class="status-badge status-valid">
                    <svg class="icon-check" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    DOKUMEN VALID
                </div>

                <p style="text-align: center; color: #4B5563; margin-bottom: 2rem; font-size: 14px;">
                    Dokumen ini diterbitkan secara resmi oleh sistem RSUD Andi Makkasau Parepare dan tercatat di
                    pangkalan data kami.
                </p>

                <div style="background: #F9FAFB; border-radius: 8px; padding: 1rem; border: 1px solid #E5E7EB;">
                    <div class="detail-row">
                        <span class="detail-label">Jenis Dokumen</span>
                        <span class="detail-value">{{ $pendaftaran->label_layanan }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Nama Pemohon</span>
                        <span class="detail-value">{{ $maskedName }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Nomor Rekam Medis</span>
                        <span class="detail-value">{{ $pendaftaran->no_rm }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Tanggal Pemeriksaan</span>
                        <span class="detail-value">{{ $pendaftaran->tanggal_pemeriksaan->format('d F Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status Dokumen</span>
                        <span class="detail-value" style="color: #059669;">Selesai (Resmi)</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Dicetak / Diunggah Pada</span>
                        <span class="detail-value">{{ $suket->updated_at->format('d M Y, H:i') }} WITA</span>
                    </div>
                </div>
            @else
                <div class="status-badge status-invalid">
                    <svg class="icon-check" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    DOKUMEN TIDAK VALID / TIDAK DITEMUKAN
                </div>

                <p style="text-align: center; color: #4B5563; font-size: 14px;">
                    QR Code atau Tautan Verifikasi yang Anda pindai <strong>tidak terdaftar</strong> atau telah ditarik
                    dari pangkalan data kami.
                    <br><br>Mohon berhati-hati terhadap pemalsuan dokumen. Jika ini adalah dokumen Anda, harap hubungi
                    petugas medis RSUD Andi Makkasau.
                </p>
            @endif
        </div>

        <div class="footer">
            Diterbitkan oleh SIMKES &copy; {{ date('Y') }} RSUD Andi Makkasau
        </div>
    </div>

</body>

</html>
