<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pasien - RS SIMKES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    style="background: #F9FAFB; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 2rem;">

    <div
        style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 2.5rem; width: 100%; max-width: 450px;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="font-size: 24px; font-weight: 800; color: #1A1A1A; margin: 0 0 0.5rem;">Cek Status Layanan</h1>
            <p style="font-size: 14px; color: #5C5C5C; margin: 0;">Masukkan No. RM dan Kode Antrean Anda</p>
        </div>

        @if (session('error'))
            <div
                style="background: #FEE2E2; color: #DC2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 14px; text-align: center; font-weight: 500;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('peserta.authenticate') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="no_rm">Nomor Rekam Medis (No. RM)</label>
                <input type="text" id="no_rm" name="no_rm" class="form-control"
                    placeholder="Contoh: RM-20260615-..." value="{{ old('no_rm') }}" required>
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label class="form-label" for="kode_antrean">Kode Antrean</label>
                <input type="text" id="kode_antrean" name="kode_antrean" class="form-control"
                    placeholder="Contoh: JSM-001" value="{{ old('kode_antrean') }}" style="text-transform: uppercase;"
                    required>
            </div>

            <button type="submit" class="btn-primary"
                style="width: 100%; justify-content: center; font-size: 16px; padding: 0.8rem;">Masuk</button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ route('home') }}"
                style="font-size: 14px; font-weight: 600; color: #F47920; text-decoration: none;">Kembali ke Halaman
                Utama</a>
        </div>
    </div>

</body>

</html>
