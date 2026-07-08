<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil — SIMKES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background: #F5F5F5; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem 1rem;">

    <div style="max-width: 560px; width: 100%;">

        {{-- Card Sukses --}}
        <div style="background: white; border-radius: 16px; padding: 2.5rem; box-shadow: 0 4px 24px rgba(0,0,0,0.08); text-align: center; border: 1px solid #E0E0E0;">

            {{-- Icon Sukses --}}
            <div style="width: 72px; height: 72px; background: #E8F7EC; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#2EA84F" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
            </div>

            <h1 style="font-size: 22px; font-weight: 700; color: #1A1A1A; margin: 0 0 8px;">
                Pendaftaran Berhasil! 🎉
            </h1>
            <p style="font-size: 14px; color: #5C5C5C; margin: 0 0 2rem; line-height: 1.6;">
                Tunjukkan <strong>Kode Antrean</strong> di bawah ini kepada petugas loket untuk melanjutkan proses pendaftaran dan pembayaran.
            </p>

            {{-- Kode Antrean --}}
            <div style="background: #FFF3E8; border: 2px dashed #F47920; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem;">
                <div style="font-size: 12px; font-weight: 600; color: #7A3500; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px;">
                    Kode Antrean Anda
                </div>
                <div style="font-size: 32px; font-weight: 800; color: #F47920; letter-spacing: 0.05em; font-family: monospace;">
                    {{ $pendaftaran->kode_antrean }}
                </div>
            </div>

            {{-- Detail Pendaftaran --}}
            <div style="background: #F9F9F9; border-radius: 10px; padding: 1rem; margin-bottom: 1.5rem; text-align: left;">
                <div style="font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.05em;">
                    Detail Pendaftaran
                </div>
                @foreach([
                    ['No. RM', $pendaftaran->no_rm],
                    ['Nama', $pendaftaran->nama_lengkap],
                    ['Layanan', $pendaftaran->label_layanan],
                    ['Tanggal Periksa', $pendaftaran->tanggal_pemeriksaan->format('d M Y')],
                ] as [$label, $value])
                    <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 0.5px solid #E0E0E0; font-size: 13px;">
                        <span style="color: #5C5C5C;">{{ $label }}</span>
                        <span style="color: #1A1A1A; font-weight: 500; text-align: right; max-width: 60%;">{{ $value }}</span>
                    </div>
                @endforeach
                @if($pendaftaran->jenis_layanan === 'bebas_napza' && $pendaftaran->suketNarkoba)
                    <div style="display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px;">
                        <span style="color: #5C5C5C;">Parameter Narkoba</span>
                        <span style="color: #1A1A1A; font-weight: 500;">{{ $pendaftaran->suketNarkoba->parameter }} Parameter</span>
                    </div>
                @endif
            </div>

            {{-- Info Langkah Selanjutnya --}}
            <div style="background: #E6F0FA; border-radius: 10px; padding: 1rem; margin-bottom: 1.5rem; text-align: left;">
                <div style="font-size: 13px; font-weight: 700; color: #0D3F7A; margin-bottom: 8px;">
                    📌 Langkah Selanjutnya:
                </div>
                @foreach([
                    'Silakan menuju Loket Kasir RSUD Andi Makkasau.',
                    'Sebutkan Kode Antrean Anda kepada petugas.',
                    'Lakukan pembayaran sesuai jenis layanan.',
                    'Ikuti pemeriksaan sesuai petunjuk petugas.',
                ] as $step)
                    <div style="display: flex; gap: 8px; font-size: 13px; color: #0D3F7A; padding: 3px 0;">
                        <span style="font-weight: 700; flex-shrink: 0;">→</span>
                        <span>{{ $step }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Tombol --}}
            <div style="display: flex; justify-content: center;">
                <a href="{{ route('home') }}" class="btn-primary" style="width: 100%; justify-content: center;">
                    Tutup Halaman Ini
                </a>
            </div>

        </div>

        {{-- Footer kecil --}}
        <p style="text-align: center; font-size: 12px; color: #999; margin-top: 1.5rem;">
            © {{ date('Y') }} SIMKES — UPT RSUD Andi Makkasau Kota Parepare
        </p>
    </div>

    <script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('No. RM berhasil disalin: ' + text);
        });
    }
    </script>

</body>
</html>
