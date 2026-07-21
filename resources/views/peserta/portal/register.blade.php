<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar — Sistem Informasi Tes Kesehatan, Narkoba dan Psikotest RSUD Andi Makkasau">
    <title>Daftar Akun Peserta — SIMKES</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            background-color: #F5F5F5;
        }

        /* Sisi kiri — branding */
        .login-branding {
            flex: 1;
            background: linear-gradient(135deg, #F47920 0%, #D4620F 60%, #b8510c 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .login-branding::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .login-branding::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
        }

        /* Sisi kanan — form */
        .login-form-side {
            width: 440px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: white;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
        }

        @media (max-width: 768px) {
            .login-branding {
                display: none;
            }

            .login-form-side {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="login-page">

        {{-- ─── Sisi Kiri — Branding ─────────────────────────────── --}}
        <div class="login-branding">
            <div style="position: relative; z-index: 1; text-align: center;">
                {{-- Logo --}}
                <div
                    style="width: 80px; height: 80px; background: rgba(255,255,255,0.15); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24"
                        fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                        <path d="M8 12h8" />
                        <path d="M12 8v8" />
                    </svg>
                </div>

                <h1 style="font-size: 32px; font-weight: 700; margin: 0 0 8px;">SIMKES</h1>
                <p style="font-size: 15px; opacity: 0.9; margin: 0 0 2rem; line-height: 1.5;">
                    Sistem Informasi Tes Kesehatan,<br>Narkoba & Psikotest Kepribadian
                </p>

                {{-- Layanan --}}
                <div style="display: flex; flex-direction: column; gap: 10px; text-align: left;">
                    @foreach ([['icon' => '🏥', 'label' => 'Surat Keterangan Berbadan Sehat'], ['icon' => '🧠', 'label' => 'Surat Keterangan Kesehatan Jiwa'], ['icon' => '🔬', 'label' => 'Surat Keterangan Bebas NAPZA'], ['icon' => '📊', 'label' => 'Psikotest Kepribadian Big Five']] as $item)
                        <div
                            style="display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,0.12); padding: 10px 14px; border-radius: 10px;">
                            <span style="font-size: 18px;">{{ $item['icon'] }}</span>
                            <span style="font-size: 13px; font-weight: 500;">{{ $item['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <p style="font-size: 11px; opacity: 0.65; margin-top: 2rem;">
                    UPT RSUD Andi Makkasau — Kota Parepare
                </p>
            </div>
        </div>

        {{-- ─── Sisi Kanan — Form Register ──────────────────────────── --}}
        <div class="login-form-side">
            <div class="login-box">

                {{-- Header --}}
                <div style="text-align: center; margin-bottom: 2rem;">
                    <a href="{{ route('home') }}"
                        style="font-size: 14px; font-weight: 600; color: #F47920; text-decoration: none; margin-bottom: 10px; display: inline-block;">
                        Kembali ke Halaman Awal
                    </a>
                    <h2 style="font-size: 22px; font-weight: 700; color: #1A1A1A; margin: 0 0 6px;">
                        Daftar Akun Baru 📝
                    </h2>
                    <p style="font-size: 14px; color: #5C5C5C; margin: 0;">
                        Isi form di bawah ini untuk membuat akun peserta
                    </p>
                </div>

                {{-- Form Register --}}
                <form id="register-form" method="POST" action="{{ route('peserta.register.post') }}">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name"
                            class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            value="{{ old('name') }}" placeholder="Masukkan nama lengkap" autofocus required>
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="form-group">
                        <label class="form-label" for="email">Alamat Email</label>
                        <input type="email" id="email" name="email"
                            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email') }}" placeholder="nama@domain.com" required>
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label class="form-label" for="password">Kata Sandi</label>
                        <div style="position: relative;">
                            <input type="password" id="password" name="password"
                                class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                placeholder="Minimal 8 karakter" required>
                        </div>
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <div style="position: relative;">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" placeholder="Ulangi kata sandi" required>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-primary"
                        style="width: 100%; justify-content: center; padding: 12px; font-size: 15px; margin-top: 1rem;">
                        Buat Akun Peserta
                    </button>
                </form>

                <div style="margin-top: 1.5rem; text-align: center; font-size: 14px;">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" style="color: #F47920; font-weight: 600; text-decoration: none;">
                        Masuk di sini
                    </a>
                </div>

                {{-- Footer --}}
                <p style="text-align: center; font-size: 11px; color: #999; margin-top: 2rem; line-height: 1.6;">
                    © {{ date('Y') }} SIMKES — UPT RSUD Andi Makkasau<br>
                    Kota Parepare, Sulawesi Selatan
                </p>

            </div>
        </div>

    </div>

</body>

</html>
