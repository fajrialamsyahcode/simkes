<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Layanan — SIMKES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="background: #F5F5F5;">

    <nav class="navbar-simkes">
        <div
            style="max-width: 860px; margin: 0 auto; padding: 0 1.5rem; display: flex; align-items: center; justify-content: space-between; height: 56px;">
            <a href="{{ route('peserta.dashboard') }}"
                style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: white;">
                <span style="font-size: 14px; font-weight: 500;">Kembali ke Dashboard</span>
            </a>
            <span style="font-size: 13px; opacity: 0.85; font-weight: 600;">SIMKES — Pendaftaran Baru</span>
        </div>
    </nav>

    <div style="max-width: 600px; margin: 0 auto; padding: 3rem 1.5rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="font-size: 24px; font-weight: 700; color: #1A1A1A; margin-bottom: 8px;">Pilih Jenis Layanan</h1>
            <p style="font-size: 14px; color: #5C5C5C;">Silakan pilih surat keterangan yang ingin Anda buat.</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger"
                style="margin-bottom: 1.5rem; background: #FFF5F5; border: 1px solid #FFE0E0; color: #D32F2F; padding: 12px; border-radius: 8px; font-size: 14px;">
                {{ session('error') }}
            </div>
        @endif

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <a href="{{ route('peserta.daftar.biodata', ['layanan' => 'sehat_jasmani']) }}"
                style="display: flex; align-items: center; padding: 1.5rem; background: white; border: 1px solid #E0E0E0; border-radius: 12px; text-decoration: none; color: inherit; transition: all 0.2s; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                <div
                    style="width: 50px; height: 50px; background: #FFF3E8; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1.25rem;">
                    <span style="font-size: 24px;">🏥</span>
                </div>
                <div style="flex: 1;">
                    <h3 style="font-size: 16px; font-weight: 600; margin: 0 0 4px; color: #1A1A1A;">Surat Keterangan
                        Berbadan Sehat</h3>
                    <p style="font-size: 13px; color: #5C5C5C; margin: 0;">Pemeriksaan kesehatan fisik umum.</p>
                </div>
                <span style="color: #F47920;">&#8594;</span>
            </a>

            <a href="{{ route('peserta.daftar.biodata', ['layanan' => 'sehat_rohani']) }}"
                style="display: flex; align-items: center; padding: 1.5rem; background: white; border: 1px solid #E0E0E0; border-radius: 12px; text-decoration: none; color: inherit; transition: all 0.2s; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                <div
                    style="width: 50px; height: 50px; background: #FFF3E8; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1.25rem;">
                    <span style="font-size: 24px;">🧠</span>
                </div>
                <div style="flex: 1;">
                    <h3 style="font-size: 16px; font-weight: 600; margin: 0 0 4px; color: #1A1A1A;">Surat Keterangan
                        Kesehatan Jiwa</h3>
                    <p style="font-size: 13px; color: #5C5C5C; margin: 0;">Meliputi psikotest kepribadian secara online
                        (tes tertulis).</p>
                </div>
                <span style="color: #F47920;">&#8594;</span>
            </a>

            <a href="{{ route('peserta.daftar.biodata', ['layanan' => 'bebas_napza']) }}"
                style="display: flex; align-items: center; padding: 1.5rem; background: white; border: 1px solid #E0E0E0; border-radius: 12px; text-decoration: none; color: inherit; transition: all 0.2s; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                <div
                    style="width: 50px; height: 50px; background: #FFF3E8; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1.25rem;">
                    <span style="font-size: 24px;">🔬</span>
                </div>
                <div style="flex: 1;">
                    <h3 style="font-size: 16px; font-weight: 600; margin: 0 0 4px; color: #1A1A1A;">Surat Keterangan
                        Bebas NAPZA</h3>
                    <p style="font-size: 13px; color: #5C5C5C; margin: 0;">Pemeriksaan urine di laboratorium untuk tes
                        narkoba.</p>
                </div>
                <span style="color: #F47920;">&#8594;</span>
            </a>
        </div>
    </div>
</body>

</html>
