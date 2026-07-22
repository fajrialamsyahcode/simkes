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
            <div>
                <h1 style="font-size: 24px; font-weight: 800; color: #1A1A1A; margin: 0 0 4px;">Dashboard Pasien</h1>
                <p style="font-size: 14px; color: #5C5C5C; margin: 0;">Halo, {{ auth()->user()->name }}</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('peserta.daftar.layanan') }}" class="btn-primary"
                    style="text-decoration: none; display: flex; align-items: center; gap: 6px;">
                    <span style="font-size: 18px;">+</span> Daftar Layanan Baru
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-secondary" style="background: white;">Keluar</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div
                style="background: #D1FAE5; color: #047857; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 14px; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        @forelse($pendaftarans as $pendaftaran)
            <div
                style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 2rem; margin-bottom: 2rem; border: 1px solid #E0E0E0;">
                <div style="display: flex; gap: 2rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
                    <div style="flex: 1; min-width: 250px;">
                        <div
                            style="display: inline-block; padding: 4px 10px; background: #FFF3E8; color: #F47920; font-size: 11px; font-weight: 700; border-radius: 20px; margin-bottom: 10px;">
                            {{ $pendaftaran->created_at->format('d M Y') }}
                        </div>
                        <h2 style="font-size: 18px; font-weight: 700; color: #1A1A1A; margin: 0 0 1rem;">
                            {{ $pendaftaran->jenis_layanan == 'sehat_jasmani' ? 'Kesehatan Jasmani' : ($pendaftaran->jenis_layanan == 'sehat_rohani' ? 'Kesehatan Rohani (Jiwa)' : 'Bebas NAPZA') }}
                        </h2>

                        <p style="font-size: 13px; color: #999; margin: 0 0 4px;">Nama Lengkap / No. RM</p>
                        <div style="font-weight: 600; color: #1A1A1A;">{{ $pendaftaran->nama_lengkap }} /
                            {{ $pendaftaran->no_rm }}</div>
                    </div>

                    <div
                        style="flex: 1; min-width: 250px; background: #F9FAFB; padding: 1.5rem; border-radius: 12px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
                        <p style="font-size: 13px; color: #999; margin: 0 0 8px;">Status Layanan Saat Ini</p>

                        @if ($pendaftaran->status == 'menunggu')
                            <span
                                style="background: #FEF3C7; color: #D97706; padding: 6px 12px; border-radius: 30px; font-size: 12px; font-weight: 700;">Menunggu
                                Pembayaran</span>
                        @elseif($pendaftaran->status == 'diperiksa')
                            <span
                                style="background: #DBEAFE; color: #1D4ED8; padding: 6px 12px; border-radius: 30px; font-size: 12px; font-weight: 700;">Sedang
                                Diperiksa</span>
                        @elseif($pendaftaran->status == 'selesai' && $pendaftaran->status_kehadiran === 'tidak_hadir')
                            <span
                                style="background: #FEE2E2; color: #991B1B; padding: 6px 12px; border-radius: 30px; font-size: 12px; font-weight: 700;">❌
                                Tidak Hadir</span>
                        @elseif($pendaftaran->status == 'selesai')
                            <span
                                style="background: #D1FAE5; color: #047857; padding: 6px 12px; border-radius: 30px; font-size: 12px; font-weight: 700;">✅
                                Selesai</span>
                        @endif

                        <div
                            style="margin-top: 1rem; font-size: 24px; font-weight: 800; color: #1A1A1A; letter-spacing: 2px;">
                            {{ $pendaftaran->kode_antrean }}
                        </div>
                        <p style="font-size: 11px; color: #999; margin: 4px 0 0;">Kode Antrean</p>
                    </div>
                </div>

                {{-- Modul Psikotes (Khusus Sehat Rohani) --}}
                @if ($pendaftaran->jenis_layanan === 'sehat_rohani')
                    <div
                        style="background: #F8F9FA; border-top: 1px solid #E0E0E0; padding: 1.5rem; margin: 0 -2rem; text-align: center;">
                        <h3 style="font-size: 16px; font-weight: 700; color: #1A1A1A; margin: 0 0 10px;">Psikotes
                            Kepribadian (Big Five)</h3>
                        @if (!$pendaftaran->bigFiveResult)
                            <p style="font-size: 13px; color: #5C5C5C; margin: 0 0 1rem;">Silakan lengkapi kuesioner
                                psikotes kepribadian sebagai bagian dari pemeriksaan.</p>
                            @if ($pendaftaran->status != 'menunggu')
                                <a href="{{ route('peserta.psikotes.form', $pendaftaran->id) }}" class="btn-primary"
                                    style="display: inline-block; text-decoration: none; padding: 8px 16px; font-size: 14px;">Mulai
                                    Psikotes</a>
                            @else
                                <span
                                    style="font-size: 12px; color: #D97706; background: #FEF3C7; padding: 4px 8px; border-radius: 4px;">Upload
                                    Bukti Bayar / Lakukan Verifikasi Kasir Dahulu</span>
                            @endif
                        @else
                            <p style="font-size: 13px; color: #5C5C5C; margin: 0 0 1rem;">Anda telah menyelesaikan
                                kuesioner psikotes.</p>
                            <a href="{{ route('peserta.psikotes.hasil', $pendaftaran->id) }}" class="btn-secondary"
                                style="display: inline-block; text-decoration: none; padding: 8px 16px; font-size: 14px;">Lihat
                                Hasil Psikotes</a>
                        @endif
                    </div>
                @endif

                {{-- Jika Menunggu Bayar (Khusus Rohani) --}}
                @if ($pendaftaran->status == 'menunggu' && $pendaftaran->jenis_layanan === 'sehat_rohani')
                    <div style="background: #FFF3E8; padding: 1.5rem; margin: 0 -2rem; border-top: 1px solid #FFE4CC;">
                        <h3 style="font-size: 16px; font-weight: 700; color: #1A1A1A; margin: 0 0 10px;">Upload Bukti
                            Pembayaran</h3>
                        @if ($pendaftaran->bukti_bayar)
                            <div style="font-size: 13px; color: #F47920; font-weight: 600;">Bukti pembayaran sedang
                                diverifikasi! Silakan tunggu konfirmasi admin.</div>
                        @else
                            <form action="{{ route('peserta.upload-bukti') }}" method="POST"
                                enctype="multipart/form-data" style="display: flex; gap: 10px; align-items: flex-end;">
                                @csrf
                                <input type="hidden" name="pendaftaran_id" value="{{ $pendaftaran->id }}">
                                <div style="flex: 1;">
                                    <input type="file" name="bukti_bayar" class="form-control" accept="image/*"
                                        required style="font-size: 13px; padding: 8px;">
                                </div>
                                <button type="submit" class="btn-primary"
                                    style="padding: 10px 16px; font-size: 13px;">Upload</button>
                            </form>
                        @endif
                    </div>
                @endif

                {{-- Jika Tidak Hadir --}}
                @if ($pendaftaran->status_kehadiran === 'tidak_hadir')
                    <div
                        style="background: #FEE2E2; border-top: 1px solid #FECACA; padding: 1.5rem; margin: 0 -2rem -2rem -2rem; border-radius: 0 0 20px 20px; text-align: center;">
                        <div style="font-size: 32px; margin-bottom: 8px;">😔</div>
                        <h3 style="font-size: 16px; font-weight: 700; color: #991B1B; margin: 0 0 0.5rem;">Anda Tidak
                            Hadir</h3>
                        <p style="font-size: 13px; color: #7F1D1D; margin: 0 0 1rem;">Pendaftaran ini telah ditandai
                            tidak hadir oleh petugas.<br>Silakan buat pendaftaran baru jika masih membutuhkan layanan.
                        </p>
                        <a href="{{ route('peserta.daftar.layanan') }}" class="btn-primary"
                            style="display: inline-block; text-decoration: none; font-size: 13px; padding: 8px 16px; background: #991B1B;">
                            + Daftar Ulang
                        </a>
                    </div>

                    {{-- Jika Selesai Normal --}}
                @elseif ($pendaftaran->status == 'selesai')
                    @php
                        $suket = $pendaftaran->hasilSuket();
                        $dokumenTersedia = $suket && filled($suket->file_surat);
                    @endphp
                    <div
                        style="background: #E6F4EA; border-top: 1px solid #CEEAD6; padding: 1.5rem; margin: 0 -2rem -2rem -2rem; border-radius: 0 0 20px 20px; text-align: center;">
                        <h3 style="font-size: 16px; font-weight: 700; color: #137333; margin: 0 0 0.5rem;">Pemeriksaan
                            Selesai!</h3>
                        @if ($dokumenTersedia)
                            <a href="{{ route('peserta.download-hasil', ['pendaftaran_id' => $pendaftaran->id]) }}"
                                class="btn-primary"
                                style="display: inline-flex; justify-content: center; padding: 10px 20px; font-size: 14px; background: #137333;">
                                Download Hasil (PDF)
                            </a>
                        @else
                            <p style="font-size: 13px; color: #5C5C5C; margin: 0;">Dokumen hasil belum tersedia.</p>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div
                style="background: white; border-radius: 20px; text-align: center; padding: 4rem 2rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <div style="font-size: 48px; margin-bottom: 1rem;">📋</div>
                <h2 style="font-size: 20px; font-weight: 700; color: #1A1A1A; margin-bottom: 10px;">Belum ada
                    pendaftaran</h2>
                <p style="font-size: 14px; color: #5C5C5C; margin-bottom: 2rem;">Anda belum pernah mendaftar layanan
                    surat keterangan. Silakan daftar layanan baru untuk memulai.</p>
                <a href="{{ route('peserta.daftar.layanan') }}" class="btn-primary" style="text-decoration: none;">Buat
                    Pendaftaran Baru</a>
            </div>
        @endforelse

    </div>

</body>

</html>
