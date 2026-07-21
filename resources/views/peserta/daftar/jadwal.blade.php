<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jadwal — SIMKES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .jadwal-card {
            background: white;
            border: 1px solid #E0E0E0;
            border-radius: 12px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 1rem;
        }

        .jadwal-card:hover {
            border-color: #F47920;
            box-shadow: 0 4px 12px rgba(244, 121, 32, 0.1);
        }

        .jadwal-card.selected {
            border-color: #F47920;
            background: #FFF3E8;
            box-shadow: 0 4px 12px rgba(244, 121, 32, 0.15);
        }
    </style>
</head>

<body style="background: #F5F5F5;">

    <nav class="navbar-simkes">
        <div
            style="max-width: 860px; margin: 0 auto; padding: 0 1.5rem; display: flex; align-items: center; justify-content: space-between; height: 56px;">
            <a href="{{ route('peserta.daftar.biodata', ['layanan' => $layanan]) }}"
                style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: white;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M15 6l-6 6l6 6" />
                </svg>
                <span style="font-size: 14px; font-weight: 500;">Kembali ke Biodata</span>
            </a>
            <span style="font-size: 13px; opacity: 0.85; font-weight: 600;">SIMKES — Pilih Jadwal</span>
        </div>
    </nav>

    <div style="max-width: 600px; margin: 0 auto; padding: 3rem 1.5rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="font-size: 24px; font-weight: 700; color: #1A1A1A; margin-bottom: 8px;">Pilih Jadwal Kedatangan
            </h1>
            <p style="font-size: 14px; color: #5C5C5C;">Silakan pilih jadwal untuk datang ke RSUD melakukan tes
                fisik/darah.</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger"
                style="margin-bottom: 1.5rem; background: #FFF5F5; border: 1px solid #FFE0E0; color: #D32F2F; padding: 12px; border-radius: 8px; font-size: 14px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('peserta.daftar.jadwal.post') }}" method="POST">
            @csrf

            @forelse($jadwals as $jadwal)
                <label class="jadwal-card"
                    onclick="document.querySelectorAll('.jadwal-card').forEach(c => c.classList.remove('selected')); this.classList.add('selected');">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <input type="radio" name="jadwal_id" value="{{ $jadwal->id }}"
                            style="accent-color: #F47920; width: 18px; height: 18px;" required>
                        <div>
                            <div style="font-size: 16px; font-weight: 700; color: #1A1A1A;">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->isoFormat('dddd, D MMMM Y') }}</div>
                            <div style="font-size: 13px; color: #5C5C5C; margin-top: 4px;">
                                Jam: {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                            </div>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span
                            style="display: inline-block; padding: 4px 10px; background: #E6F4EA; color: #137333; font-size: 12px; font-weight: 700; border-radius: 20px;">
                            Sisa {{ $jadwal->kuota - $jadwal->terisi }} Kuota
                        </span>
                        <div style="font-size: 11px; color: #999; margin-top: 4px;">
                            {{ $jadwal->terisi }}/{{ $jadwal->kuota }} Terisi</div>
                    </div>
                </label>
            @empty
                <div
                    style="text-align: center; padding: 3rem; background: white; border-radius: 12px; border: 1px dashed #CCC;">
                    <div style="font-size: 32px; margin-bottom: 10px;">🗓️</div>
                    <h3 style="font-size: 16px; font-weight: 600; color: #1A1A1A; margin-bottom: 4px;">Belum ada jadwal
                        tersedia</h3>
                    <p style="font-size: 13px; color: #5C5C5C;">Jadwal untuk layanan ini belum dibuka atau sudah penuh.
                        Silakan cek kembali nanti secara berkala.</p>
                </div>
            @endforelse

            @if ($jadwals->isNotEmpty())
                <button type="submit" class="btn-primary"
                    style="width: 100%; font-size: 16px; padding: 14px; border-radius: 12px; margin-top: 1rem;">
                    Simpan & Lanjut Pembayaran
                </button>
            @endif
        </form>
    </div>
</body>

</html>
