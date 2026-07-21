<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran — SIMKES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="background: #F5F5F5;">

    <nav class="navbar-simkes">
        <div
            style="max-width: 860px; margin: 0 auto; padding: 0 1.5rem; display: flex; align-items: center; justify-content: space-between; height: 56px;">
            <a href="{{ route('peserta.dashboard') }}"
                style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: white;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M15 6l-6 6l6 6" />
                </svg>
                <span style="font-size: 14px; font-weight: 500;">Ke Dashboard Saya</span>
            </a>
            <span style="font-size: 13px; opacity: 0.85; font-weight: 600;">SIMKES — Pendaftaran Selesai</span>
        </div>
    </nav>

    <div style="max-width: 600px; margin: 0 auto; padding: 3rem 1.5rem;">

        <div
            style="background: white; border-radius: 16px; padding: 2.5rem; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin-bottom: 2rem;">
            <div
                style="width: 80px; height: 80px; background: #E6F4EA; color: #137333; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6L9 17l-5-5" />
                </svg>
            </div>
            <h1 style="font-size: 24px; font-weight: 800; color: #1A1A1A; margin-bottom: 10px;">Pendaftaran Berhasil!
            </h1>
            <p style="font-size: 14px; color: #5C5C5C; line-height: 1.6; margin-bottom: 2rem;">
                Data Anda telah tersimpan di sistem. Berikut adalah kode antrean / registrasi Anda:
            </p>

            <div
                style="background: #FFF3E8; border: 2px dashed #F47920; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
                <div
                    style="font-size: 12px; font-weight: 600; color: #F47920; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 8px;">
                    KODE ANTREAN</div>
                <div style="font-size: 36px; font-weight: 900; color: #1A1A1A; letter-spacing: 2px;">
                    {{ $pendaftaran->kode_antrean }}</div>
                <div style="font-size: 13px; color: #5C5C5C; margin-top: 8px;">No. RM: {{ $pendaftaran->no_rm }}</div>
            </div>

            <div style="text-align: left; background: #F9FAFB; padding: 1.5rem; border-radius: 12px;">
                <h3
                    style="font-size: 15px; font-weight: 700; color: #1A1A1A; margin-bottom: 1rem; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 18px;">💳</span> Informasi Pembayaran
                </h3>

                @if (in_array($pendaftaran->jenis_layanan, ['sehat_jasmani', 'bebas_napza']))
                    <p style="font-size: 13px; color: #444; line-height: 1.6; margin-bottom: 12px;">
                        Silakan datang ke RSUD Andi Makkasau pada:<br>
                        <strong>{{ \Carbon\Carbon::parse($pendaftaran->tanggal_pemeriksaan)->isoFormat('dddd, D MMMM Y') }}</strong>
                        @if ($pendaftaran->jadwal)
                            <br>Jam: <strong>{{ \Carbon\Carbon::parse($pendaftaran->jadwal->jam_mulai)->format('H:i') }}
                                - {{ \Carbon\Carbon::parse($pendaftaran->jadwal->jam_selesai)->format('H:i') }}</strong>
                        @endif
                    </p>
                    <div
                        style="background: #FFF8E1; border-left: 4px solid #FFC107; padding: 12px; border-radius: 4px; font-size: 13px; color: #856404; line-height: 1.5;">
                        <strong>Penting:</strong> Pembayaran dilakukan secara langsung di loket kasir rumah sakit pada
                        hari kedatangan Anda, atau membawa bukti transfer bank asli.
                    </div>
                @else
                    <p style="font-size: 13px; color: #444; line-height: 1.6; margin-bottom: 12px;">
                        Untuk melanjutkan ke Tes Psikotest (Online), silakan lakukan pembayaran sebesar biaya yang
                        ditentukan ke rekening Rumah Sakit:
                    </p>
                    <div
                        style="background: white; border: 1px solid #E0E0E0; padding: 12px; border-radius: 8px; margin-bottom: 12px;">
                        <div style="font-weight: 700; font-size: 14px; color: #1A1A1A;">Bank BPD Sulselbar</div>
                        <div
                            style="font-family: monospace; font-size: 16px; color: #F47920; font-weight: bold; margin: 4px 0;">
                            123-456-7890</div>
                        <div style="font-size: 12px; color: #5C5C5C;">a.n. RSUD Andi Makkasau</div>
                    </div>
                    <div
                        style="background: #E6F4EA; border-left: 4px solid #137333; padding: 12px; border-radius: 4px; font-size: 13px; color: #137333; line-height: 1.5;">
                        Setelah mentransfer, silakan <strong>unggah bukti pembayaran Anda melalui Dashboard</strong>
                        agar petugas kami dapat memverifikasi dan membuka akses tes jiwa Anda.
                    </div>
                @endif
            </div>

            <a href="{{ route('peserta.dashboard') }}" class="btn-primary"
                style="display: block; width: 100%; text-decoration: none; padding: 14px; margin-top: 2rem; border-radius: 12px; font-size: 15px;">
                Mengerti, Lanjut ke Dashboard
            </a>
        </div>
    </div>
</body>

</html>
