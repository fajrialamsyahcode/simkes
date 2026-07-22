<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran — SIMKES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .countdown-box {
            background: linear-gradient(135deg, #FF6B35, #F47920);
            color: white;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .countdown-timer {
            font-size: 36px;
            font-weight: 900;
            letter-spacing: 2px;
            font-family: monospace;
        }

        .expired-box {
            background: #FEE2E2;
            border: 2px solid #F87171;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            color: #B91C1C;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #F3F4F6;
            font-size: 14px;
        }

        .info-row:last-child {
            border-bottom: none;
        }
    </style>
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
            <span style="font-size: 13px; opacity: 0.85; font-weight: 600;">SIMKES — Konfirmasi Pembayaran</span>
        </div>
    </nav>

    <div style="max-width: 620px; margin: 0 auto; padding: 2rem 1.5rem;">

        {{-- ─── Kode Antrean ─────────────────────── --}}
        <div
            style="background: white; border-radius: 16px; padding: 2rem; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 1.5rem;">
            <div
                style="width: 64px; height: 64px; background: #D1FAE5; color: #047857; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6L9 17l-5-5" />
                </svg>
            </div>
            <h1 style="font-size: 22px; font-weight: 800; color: #1A1A1A; margin-bottom: 6px;">Pendaftaran Berhasil! 🎉
            </h1>
            <p style="font-size: 13px; color: #5C5C5C; margin-bottom: 1.5rem;">Selesaikan pembayaran dalam waktu 30
                menit agar kode antrean Anda tidak hangus.</p>

            <div
                style="background: #FFF3E8; border: 2px dashed #F47920; border-radius: 12px; padding: 1.25rem; margin-bottom: 0;">
                <div
                    style="font-size: 11px; font-weight: 700; color: #F47920; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 6px;">
                    KODE ANTREAN</div>
                <div style="font-size: 32px; font-weight: 900; color: #1A1A1A; letter-spacing: 3px;">
                    {{ $pendaftaran->kode_antrean }}</div>
                <div style="font-size: 12px; color: #5C5C5C; margin-top: 6px;">No. RM: {{ $pendaftaran->no_rm }}</div>
            </div>
        </div>

        {{-- ─── Countdown Timer ─────────────────── --}}
        @if (!$pendaftaran->status_bayar && $pendaftaran->batas_bayar_at)
            @php $sisaDetik = max(0, now()->diffInSeconds($pendaftaran->batas_bayar_at, false)); @endphp

            @if ($pendaftaran->isExpired())
                <div class="expired-box" style="margin-bottom: 1.5rem;">
                    <div style="font-size: 32px; margin-bottom: 8px;">⏰</div>
                    <div style="font-size: 18px; font-weight: 800; margin-bottom: 6px;">Waktu Pembayaran Habis!</div>
                    <div style="font-size: 14px;">Kode antrean Anda telah hangus. Silakan daftar ulang dari awal.</div>
                    <a href="{{ route('peserta.daftar.layanan') }}"
                        style="display: inline-block; margin-top: 1rem; background: #B91C1C; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 14px;">
                        Daftar Ulang
                    </a>
                </div>
            @else
                <div class="countdown-box" style="margin-bottom: 1.5rem;">
                    <div style="font-size: 13px; font-weight: 600; margin-bottom: 4px; opacity: 0.9;">⏱ Sisa Waktu
                        Pembayaran</div>
                    <div class="countdown-timer" id="countdown">--:--</div>
                    <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Kode hangus jika tidak dibayar tepat
                        waktu</div>
                </div>
            @endif
        @elseif ($pendaftaran->status_bayar)
            <div
                style="background: #D1FAE5; border-radius: 12px; padding: 1rem; text-align: center; margin-bottom: 1.5rem; color: #047857; font-weight: 700; font-size: 15px;">
                ✅ Pembayaran Anda sudah terverifikasi!
            </div>
        @endif

        {{-- ─── Info Jadwal & Dokter ─────────────── --}}
        @if ($pendaftaran->jadwal)
            <div
                style="background: white; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                <div
                    style="font-size: 13px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px;">
                    📅 Detail Jadwal</div>
                <div class="info-row">
                    <span style="color: #6B7280;">Layanan</span>
                    <span style="font-weight: 600;">{{ $pendaftaran->label_layanan }}</span>
                </div>
                <div class="info-row">
                    <span style="color: #6B7280;">Dokter</span>
                    <span style="font-weight: 600;">{{ $pendaftaran->jadwal->nama_dokter ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span style="color: #6B7280;">Tanggal</span>
                    <span
                        style="font-weight: 600;">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_pemeriksaan)->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
                <div class="info-row">
                    <span style="color: #6B7280;">Jam</span>
                    <span style="font-weight: 600;">
                        {{ \Carbon\Carbon::parse($pendaftaran->jadwal->jam_mulai)->format('H:i') }}
                        – {{ \Carbon\Carbon::parse($pendaftaran->jadwal->jam_selesai)->format('H:i') }} WITA
                    </span>
                </div>
                <div class="info-row">
                    <span style="color: #6B7280;">Total Biaya</span>
                    <span style="font-weight: 800; font-size: 18px; color: #F47920;">
                        Rp {{ number_format($pendaftaran->jadwal->harga ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        @endif

        {{-- ─── Info Pembayaran ─────────────────── --}}
        @if (!$pendaftaran->isExpired())
            <div
                style="background: white; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                <div
                    style="font-size: 13px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1rem;">
                    💳 Cara Pembayaran</div>

                @if ($infoBayar)
                    @if ($infoBayar->gambar_qris)
                        <div style="text-align: center; margin-bottom: 1.25rem;">
                            <img src="{{ Storage::url($infoBayar->gambar_qris) }}" alt="QRIS Pembayaran"
                                style="max-width: 200px; display: block; margin: 0 auto; border-radius: 10px; border: 1px solid #E5E7EB;">
                            <div style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Scan QRIS di atas untuk
                                membayar</div>
                        </div>
                        <div
                            style="text-align: center; color: #9CA3AF; font-size: 12px; font-weight: 700; margin-bottom: 1rem; letter-spacing: 0.1em;">
                            — ATAU TRANSFER —</div>
                    @endif

                    <div
                        style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 10px; padding: 1rem; text-align: center;">
                        <div style="font-size: 12px; color: #6B7280; margin-bottom: 4px;">Transfer ke</div>
                        <div style="font-size: 22px; font-weight: 800; color: #1F2937;">{{ $infoBayar->nama_bank }}
                        </div>
                        <div
                            style="font-size: 20px; font-weight: 700; color: #F47920; letter-spacing: 0.05em; margin: 4px 0;">
                            {{ $infoBayar->no_rekening }}</div>
                        <div style="font-size: 13px; color: #374151;">a/n {{ $infoBayar->atas_nama }}</div>
                    </div>

                    @if ($infoBayar->keterangan)
                        <div
                            style="margin-top: 10px; font-size: 12px; color: #6B7280; font-style: italic; text-align: center;">
                            {{ $infoBayar->keterangan }}
                        </div>
                    @endif
                @else
                    <div style="text-align: center; padding: 1.5rem; color: #9CA3AF; font-size: 13px;">
                        Informasi pembayaran belum dikonfigurasi oleh admin.<br>
                        Silakan hubungi petugas RS.
                    </div>
                @endif

                {{-- Upload Bukti --}}
                @if (!$pendaftaran->status_bayar && !$pendaftaran->isExpired())
                    <div style="margin-top: 1.5rem; border-top: 1px solid #F3F4F6; padding-top: 1.25rem;">
                        <div style="font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 10px;">📤 Upload
                            Bukti Transfer / Screenshot Pembayaran</div>

                        @if (session('error'))
                            <div
                                style="background: #FEE2E2; color: #B91C1C; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 12px;">
                                {{ session('error') }}
                            </div>
                        @endif
                        @if (session('success'))
                            <div
                                style="background: #D1FAE5; color: #047857; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 12px;">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($pendaftaran->bukti_bayar)
                            <div style="margin-bottom: 12px; font-size: 13px; color: #047857;">
                                ✅ Bukti sudah diupload. Menunggu verifikasi admin.
                                <a href="{{ Storage::url($pendaftaran->bukti_bayar) }}" target="_blank"
                                    style="color: #F47920; margin-left: 6px; font-weight: 600;">Lihat Bukti</a>
                            </div>
                        @endif

                        <form action="{{ route('peserta.upload-bukti') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="pendaftaran_id" value="{{ $pendaftaran->id }}">
                            <input type="file" name="bukti_bayar" class="form-control" accept="image/*"
                                style="margin-bottom: 10px;" required>
                            <button type="submit" class="btn-primary"
                                style="width: 100%; padding: 12px; font-size: 15px; border-radius: 10px;">
                                📤 Kirim Bukti Pembayaran
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endif

        <a href="{{ route('peserta.dashboard') }}" class="btn-primary"
            style="display: block; text-align: center; text-decoration: none; padding: 14px; border-radius: 12px; font-size: 15px;">
            Kembali ke Dashboard
        </a>
    </div>

    @if (isset($sisaDetik) && $sisaDetik > 0)
        <script>
            let seconds = {{ intval($sisaDetik) }};
            const el = document.getElementById('countdown');

            function updateTimer() {
                if (seconds <= 0) {
                    el.textContent = '00:00';
                    // Reload halaman agar tampilan berubah ke "expired"
                    setTimeout(() => location.reload(), 1500);
                    return;
                }
                const m = String(Math.floor(seconds / 60)).padStart(2, '0');
                const s = String(seconds % 60).padStart(2, '0');
                el.textContent = m + ':' + s;
                seconds--;
                setTimeout(updateTimer, 1000);
            }

            updateTimer();
        </script>
    @endif

</body>

</html>
