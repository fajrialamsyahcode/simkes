<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pasien - RS SIMKES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="background: #F9FAFB; padding: 2rem;">

    <div style="max-width: 800px; margin: 0 auto;">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="font-size: 24px; font-weight: 800; color: #1A1A1A; margin: 0;">Dashboard Pasien</h1>
            <form action="{{ route('peserta.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-secondary" style="background: white;">Keluar</button>
            </form>
        </div>

        @if (session('success'))
            <div
                style="background: #D1FAE5; color: #047857; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 14px; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Kartu Info Peserta --}}
        <div
            style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 2rem; margin-bottom: 2rem; display: flex; gap: 2rem; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 250px;">
                <p style="font-size: 13px; color: #999; margin: 0 0 4px;">Nama Lengkap</p>
                <h2 style="font-size: 18px; font-weight: 700; color: #1A1A1A; margin: 0 0 1rem;">
                    {{ $pendaftaran->nama_lengkap }}</h2>

                <p style="font-size: 13px; color: #999; margin: 0 0 4px;">No. RM</p>
                <div style="font-weight: 600; color: #1A1A1A; margin-bottom: 1rem;">{{ $pendaftaran->no_rm }}</div>

                <p style="font-size: 13px; color: #999; margin: 0 0 4px;">Layanan</p>
                <div style="font-weight: 600; color: #F47920;">
                    {{ $pendaftaran->jenis_layanan == 'sehat_jasmani' ? 'Kesehatan Jasmani' : ($pendaftaran->jenis_layanan == 'sehat_rohani' ? 'Kesehatan Rohani (Jiwa)' : 'Bebas NAPZA') }}
                </div>
            </div>

            <div
                style="flex: 1; min-width: 250px; background: #F9FAFB; padding: 1.5rem; border-radius: 12px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
                <p style="font-size: 13px; color: #999; margin: 0 0 8px;">Status Layanan Saat Ini</p>

                @if ($pendaftaran->status == 'menunggu')
                    <span
                        style="background: #FEF3C7; color: #D97706; padding: 8px 16px; border-radius: 30px; font-size: 14px; font-weight: 700; display: inline-block;">Menunggu
                        Pembayaran</span>
                @elseif($pendaftaran->status == 'diperiksa')
                    <span
                        style="background: #DBEAFE; color: #1D4ED8; padding: 8px 16px; border-radius: 30px; font-size: 14px; font-weight: 700; display: inline-block;">Sedang
                        Diperiksa</span>
                @elseif($pendaftaran->status == 'selesai')
                    <span
                        style="background: #D1FAE5; color: #047857; padding: 8px 16px; border-radius: 30px; font-size: 14px; font-weight: 700; display: inline-block;">Selesai</span>
                @endif

                <div style="margin-top: 1rem; font-size: 32px; font-weight: 800; color: #1A1A1A; letter-spacing: 2px;">
                    {{ $pendaftaran->kode_antrean }}
                </div>
                <p style="font-size: 12px; color: #999; margin: 4px 0 0;">Kode Antrean Anda</p>
            </div>
        </div>

        {{-- Aksi Sesuai Status --}}

        {{-- Modul Psikotes (Khusus Sehat Rohani) --}}
        @if ($pendaftaran->jenis_layanan === 'sehat_rohani')
            <div
                style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 2rem; margin-bottom: 2rem; text-align: center;">
                <h3 style="font-size: 18px; font-weight: 700; color: #1A1A1A; margin: 0 0 1rem;">Psikotes Kepribadian
                    (Big Five)</h3>

                @if (!$pendaftaran->bigFiveResult)
                    <p style="font-size: 14px; color: #5C5C5C; margin: 0 0 1.5rem;">Silakan lengkapi kuesioner psikotes
                        kepribadian sebagai bagian dari pemeriksaan kesehatan jiwa Anda.</p>
                    <a href="{{ route('peserta.psikotes.form') }}" class="btn-primary"
                        style="display: inline-block; text-decoration: none;">Mulai Psikotes</a>
                @else
                    <p style="font-size: 14px; color: #5C5C5C; margin: 0 0 1.5rem;">Anda telah menyelesaikan kuesioner
                        psikotes.</p>
                    <a href="{{ route('peserta.psikotes.hasil') }}" class="btn-secondary"
                        style="display: inline-block; text-decoration: none;">Lihat Hasil Psikotes</a>
                @endif
            </div>
        @endif {{-- Jika Menunggu Bayar --}}
        @if ($pendaftaran->status == 'menunggu')
            <div
                style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 2rem;">
                <h3 style="font-size: 18px; font-weight: 700; color: #1A1A1A; margin: 0 0 1rem;">Upload Bukti Pembayaran
                </h3>

                @if ($pendaftaran->bukti_bayar)
                    <div
                        style="background: #FFF3E8; border: 1px solid #FFE4CC; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; gap: 1rem; align-items: flex-start;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="#F47920" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" style="flex-shrink: 0; margin-top: 2px;">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                            <path d="M12 9v4" />
                            <path d="M12 16v.01" />
                        </svg>
                        <div>
                            <div style="font-weight: 600; color: #F47920; margin-bottom: 4px;">Bukti pembayaran sedang
                                diverifikasi!</div>
                            <div style="font-size: 13px; color: #5C5C5C;">Anda sudah mengupload bukti transfer. Silakan
                                tunggu kasir melakukan verifikasi untuk dapat dipanggil ke ruangan pemeriksaan. Jika
                                Anda membayar secara tunai, abaikan form ini.</div>
                        </div>
                    </div>
                @else
                    <p style="font-size: 14px; color: #5C5C5C; margin: 0 0 1.5rem; line-height: 1.6;">Silakan lakukan
                        pembayaran via transfer ke rekening RS SIMKES atau QRIS, lalu upload bukti pembayarannya di
                        bawah ini. Jika Anda berencana membayar secara <strong>Tunai</strong> di loket, silakan abaikan
                        form ini dan bawa kode antrean ke kasir.</p>
                @endif

                <form action="{{ route('peserta.upload-bukti') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="bukti_bayar">Upload Foto Bukti Transfer (JPG/PNG, Max
                            2MB)</label>
                        <input type="file" id="bukti_bayar" name="bukti_bayar" class="form-control" accept="image/*"
                            required>
                        @error('bukti_bayar')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn-primary" style="margin-top: 1rem;">Upload Bukti</button>
                </form>
            </div>
        @endif

        {{-- Jika Sedang Diperiksa --}}
        @if ($pendaftaran->status == 'diperiksa')
            <div
                style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 2rem; text-align: center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none"
                    stroke="#1D4ED8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    style="margin-bottom: 1rem;">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M9 12h6" />
                    <path d="M9 16h6" />
                </svg>
                <h3 style="font-size: 20px; font-weight: 800; color: #1A1A1A; margin: 0 0 0.5rem;">Sedang Diperiksa
                </h3>
                <p style="font-size: 14px; color: #5C5C5C; margin: 0;">Pemeriksaan Anda sedang diproses oleh petugas.
                    Dokumen hasil akan tersedia setelah pemeriksaan selesai dan dokumen diterbitkan.</p>
            </div>
        @endif

        {{-- Jika Selesai --}}
        @if ($pendaftaran->status == 'selesai')
            @php($dokumenTersedia = $suket && filled($suket->file_surat))
            <div
                style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 2rem; text-align: center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none"
                    stroke="#2EA84F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    style="margin-bottom: 1rem;">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    <path d="M9 15l2 2l4 -4" />
                </svg>
                <h3 style="font-size: 20px; font-weight: 800; color: #1A1A1A; margin: 0 0 0.5rem;">Pemeriksaan Selesai!
                </h3>
                @if ($dokumenTersedia)
                    <p style="font-size: 14px; color: #5C5C5C; margin: 0 0 2rem;">Dokumen hasil Anda telah tersedia dan
                        dapat diunduh sekarang.</p>

                    <a href="{{ route('peserta.download-hasil') }}" class="btn-primary"
                        style="display: inline-flex; justify-content: center; padding: 1rem 2rem; font-size: 16px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" style="margin-right: 8px;">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <path d="M7 11l5 5l5 -5" />
                            <path d="M12 4l0 12" />
                        </svg>
                        Download Hasil
                    </a>
                @else
                    <p style="font-size: 14px; color: #5C5C5C; margin: 0;">Dokumen hasil belum tersedia.</p>
                @endif
            </div>
        @endif

    </div>

</body>

</html>
