<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="SIMKES — Sistem Informasi Tes Kesehatan, Narkoba, dan Psikotest Kepribadian UPT RSUD Andi Makkasau Kota Parepare. Daftar online sekarang.">
    <title>SIMKES — Sistem Informasi Tes Kesehatan | RSUD Andi Makkasau Parepare</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('Lambang_Kota_Parepare.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('Lambang_Kota_Parepare.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hero {
            background: linear-gradient(135deg, #F47920 0%, #D4620F 50%, #b8510c 100%);
            color: white;
            padding: 4rem 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 700px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #E0E0E0;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(244, 121, 32, 0.15);
            border-color: #F47920;
        }

        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 28px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            max-width: 1100px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem 0;
        }

        .step-number {
            width: 36px;
            height: 36px;
            background: #F47920;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }
    </style>
</head>

<body>

    {{-- ─── Navbar ─────────────────────────────────────────────────────── --}}
    <nav class="navbar-simkes" style="position: sticky; top: 0; z-index: 100;">
        <div
            style="max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; display: flex; align-items: center; justify-content: space-between; height: 60px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div
                    style="width: 34px; height: 34px; background: rgba(255,255,255,0.2); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                        <path d="M8 12h8" />
                        <path d="M12 8v8" />
                    </svg>
                </div>
                <div>
                    <div style="font-size: 16px; font-weight: 700; color: white; line-height: 1.2;">SIMKES</div>
                    <div style="font-size: 10px; color: rgba(255,255,255,0.8); line-height: 1.2;">RSUD Andi Makkasau
                        Parepare</div>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}"
                            style="color: white; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); padding: 6px 14px; border-radius: 6px; font-size: 13px; text-decoration: none;">
                            Panel Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit"
                            style="color: white; background: none; border: 1px solid rgba(255,255,255,0.3); padding: 6px 14px; border-radius: 6px; font-size: 13px; cursor: pointer;">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        style="color: white; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); padding: 6px 14px; border-radius: 6px; font-size: 13px; text-decoration: none;">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ─── Hero Section ───────────────────────────────────────────────── --}}
    <section class="hero">
        <div class="hero-content">
            <div
                style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.15); padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-bottom: 1.5rem; letter-spacing: 0.05em;">
                🏥 UPT RSUD ANDI MAKKASAU — KOTA PAREPARE
            </div>
            <h1 style="font-size: 36px; font-weight: 700; margin: 0 0 1rem; line-height: 1.25;">
                Sistem Informasi Tes Kesehatan,<br>Narkoba & Psikotest
            </h1>
            <p style="font-size: 16px; opacity: 0.9; margin: 0 0 2rem; line-height: 1.6;">
                Daftarkan diri Anda secara online untuk layanan surat keterangan kesehatan, bebas NAPZA,
                dan psikotest kepribadian Big Five di RSUD Andi Makkasau Parepare.
            </p>
            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                <a href="#alur"
                    style="background: white; color: #F47920; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">Alur
                    Pendaftaran</a>
                <a href="{{ route('login') }}"
                    style="background: #2EA84F; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: 2px solid white;">Cek
                    Status / Upload Bukti Bayar</a>
            </div>
        </div>
    </section>

    {{-- ─── Layanan ────────────────────────────────────────────────────── --}}
    <section id="layanan" style="background: #F5F5F5;">
        <div style="max-width: 1100px; margin: 0 auto; padding: 3rem 1.5rem 0;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2 style="font-size: 26px; font-weight: 700; color: #1A1A1A; margin: 0 0 8px;">Pilih Layanan Anda</h2>
                <p style="color: #5C5C5C; font-size: 14px; margin: 0;">
                    Pilih jenis surat keterangan yang Anda butuhkan, lalu isi formulir pendaftaran online.
                </p>
            </div>
        </div>

        <div class="service-grid">

            {{-- Surat Kesehatan Jasmani --}}
            <div class="service-card">
                <div class="service-icon" style="background: #FFF3E8;">
                    <span>🏥</span>
                </div>
                <h3 style="font-size: 17px; font-weight: 700; color: #1A1A1A; margin: 0 0 8px;">
                    Surat Keterangan Berbadan Sehat
                </h3>
                <p style="font-size: 13px; color: #5C5C5C; flex: 1; line-height: 1.6; margin: 0 0 1.25rem;">
                    Surat keterangan kesehatan jasmani berdasarkan pemeriksaan fisik meliputi tekanan darah,
                    tinggi badan, berat badan, suhu tubuh, dan denyut nadi.
                </p>
                <div style="margin-bottom: 1rem;">
                    @foreach (['Pemeriksaan tekanan darah', 'Tinggi & berat badan', 'Suhu tubuh & nadi', 'Dokumen resmi berQR Code'] as $item)
                        <div
                            style="display: flex; align-items: center; gap: 8px; padding: 4px 0; font-size: 13px; color: #5C5C5C;">
                            <span style="color: #2EA84F; font-weight: 700;">✓</span> {{ $item }}
                        </div>
                    @endforeach
                </div>
                <div
                    style="background: #FFF3E8; color: #F47920; font-size: 12px; font-weight: 600; padding: 8px; border-radius: 6px; text-align: center;">
                    Pendaftaran di Loket RS
                </div>
            </div>

            {{-- Surat Kesehatan Rohani --}}
            <div class="service-card">
                <div class="service-icon" style="background: #E6F0FA;">
                    <span>🧠</span>
                </div>
                <h3 style="font-size: 17px; font-weight: 700; color: #1A1A1A; margin: 0 0 8px;">
                    Surat Keterangan Kesehatan Jiwa
                </h3>
                <p style="font-size: 13px; color: #5C5C5C; flex: 1; line-height: 1.6; margin: 0 0 1.25rem;">
                    Surat keterangan sehat secara psikiatrik berdasarkan pemeriksaan psikopatologi,
                    kepribadian, kecerdasan, dan fungsi eksekutif oleh dokter spesialis jiwa.
                </p>
                <div style="margin-bottom: 1rem;">
                    @foreach (['Pemeriksaan psikopatologi', 'Asesmen kepribadian', 'Evaluasi kecerdasan', 'Fungsi eksekutif'] as $item)
                        <div
                            style="display: flex; align-items: center; gap: 8px; padding: 4px 0; font-size: 13px; color: #5C5C5C;">
                            <span style="color: #2EA84F; font-weight: 700;">✓</span> {{ $item }}
                        </div>
                    @endforeach
                </div>
                <div
                    style="background: #E6F0FA; color: #1E6DB7; font-size: 12px; font-weight: 600; padding: 8px; border-radius: 6px; text-align: center;">
                    Pendaftaran di Loket RS
                </div>
            </div>

            {{-- Surat Bebas NAPZA --}}
            <div class="service-card">
                <div class="service-icon" style="background: #E8F7EC;">
                    <span>🔬</span>
                </div>
                <h3 style="font-size: 17px; font-weight: 700; color: #1A1A1A; margin: 0 0 8px;">
                    Surat Keterangan Bebas NAPZA
                </h3>
                <p style="font-size: 13px; color: #5C5C5C; flex: 1; line-height: 1.6; margin: 0 0 1.25rem;">
                    Surat keterangan hasil tes urine untuk mendeteksi kandungan narkotika dan psikotropika.
                    Tersedia pilihan 3 parameter atau 6 parameter sesuai kebutuhan.
                </p>
                <div style="margin-bottom: 1rem;">
                    @foreach (['3 Parameter: AMP/MET, THC, MOP/OPI', '6 Parameter: + BZO, COC, BAR/MDMA', 'Tes urine laboratorium', 'Hasil Negatif / Positif per zat'] as $item)
                        <div
                            style="display: flex; align-items: center; gap: 8px; padding: 4px 0; font-size: 13px; color: #5C5C5C;">
                            <span style="color: #2EA84F; font-weight: 700;">✓</span> {{ $item }}
                        </div>
                    @endforeach
                </div>
                <div
                    style="background: #E8F7EC; color: #2EA84F; font-size: 12px; font-weight: 600; padding: 8px; border-radius: 6px; text-align: center;">
                    Pendaftaran di Loket RS
                </div>
            </div>

        </div>
    </section>

    {{-- ─── Alur Pendaftaran ──────────────────────────────────────────── --}}
    <section id="alur" style="background: white; padding: 3rem 1.5rem;">
        <div style="max-width: 700px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2 style="font-size: 24px; font-weight: 700; color: #1A1A1A; margin: 0 0 8px;">Alur Pendaftaran</h2>
                <p style="color: #5C5C5C; font-size: 14px; margin: 0;">Ikuti langkah berikut untuk mendapatkan surat
                    keterangan Anda.</p>
            </div>

            @foreach ([['Datang ke Loket Pendaftaran', 'Bawa KTP asli Anda ke loket pendaftaran MCU di RSUD Andi Makkasau.', '#1E6DB7'], ['Scan QR Code', 'Petugas akan memberikan QR Code khusus. Scan menggunakan kamera HP Anda.', '#F47920'], ['Isi Form di HP', 'Isi data diri Anda di HP sambil duduk mengantre. Setelah selesai, tunjukkan kode antrean ke petugas.', '#2EA84F'], ['Pemeriksaan', 'Ikuti proses pemeriksaan di ruangan yang telah ditentukan.', '#F5C800']] as $i => $step)
                <div class="step-item" style="{{ $loop->last ? '' : 'border-bottom: 1px solid #F0F0F0;' }}">
                    <div class="step-number" style="background: {{ $step[2] }};">{{ $i + 1 }}</div>
                    <div>
                        <div style="font-size: 15px; font-weight: 600; color: #1A1A1A; margin-bottom: 4px;">
                            {{ $step[0] }}</div>
                        <div style="font-size: 13px; color: #5C5C5C; line-height: 1.6;">{{ $step[1] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ─── Info Kontak ────────────────────────────────────────────────── --}}
    <section style="background: #1A1A1A; color: white; padding: 2rem 1.5rem; text-align: center;">
        <div style="max-width: 700px; margin: 0 auto;">
            <div style="font-size: 15px; font-weight: 700; color: #F47920; margin-bottom: 8px;">UPT RSUD Andi Makkasau
            </div>
            <div style="font-size: 13px; color: #B0B0B0; line-height: 1.8;">
                Kota Parepare, Sulawesi Selatan<br>
                Pelayanan Senin – Sabtu, Pukul 08.00 – 14.00 WITA
            </div>
            <div
                style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #333; font-size: 12px; color: #666;">
                © {{ date('Y') }} SIMKES — Sistem Informasi Tes Kesehatan, Narkoba, dan Psikotest Kepribadian
            </div>
        </div>
    </section>

</body>

</html>
