<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login — Sistem Informasi Tes Kesehatan, Narkoba dan Psikotest RSUD Andi Makkasau">
    <title>Masuk — SIMKES | RSUD Andi Makkasau</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('Lambang_Kota_Parepare.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('Lambang_Kota_Parepare.jpeg') }}">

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

        {{-- ─── Sisi Kanan — Form Login ──────────────────────────── --}}
        <div class="login-form-side">
            <div class="login-box">

                {{-- Header --}}
                <div style="text-align: center; margin-bottom: 2rem;">
                    <a href="{{ route('home') }}"
                        style="font-size: 14px; font-weight: 600; color: #F47920; text-decoration: none; margin-bottom: 10px; display: inline-block;">
                        Kembali ke Halaman Awal
                    </a>
                    <h2 style="font-size: 22px; font-weight: 700; color: #1A1A1A; margin: 0 0 6px;">
                        Selamat Datang 👋
                    </h2>
                    <p style="font-size: 14px; color: #5C5C5C; margin: 0;">
                        Masuk ke sistem SIMKES untuk melanjutkan
                    </p>
                </div>

                {{-- Flash Error --}}
                @if (session('error'))
                    <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <circle cx="12" cy="12" r="9" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Form Login --}}
                <form id="login-form" method="POST" action="{{ route('login.post') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="form-group">
                        <label class="form-label" for="email">Alamat Email</label>
                        <input type="email" id="email" name="email"
                            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email') }}" placeholder="nama@domain.com" autocomplete="email" autofocus
                            required>
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label class="form-label" for="password">
                            Kata Sandi
                            <a href="#"
                                style="float: right; font-size: 12px; color: #F47920; font-weight: 400; text-decoration: none;">
                                Lupa kata sandi?
                            </a>
                        </label>
                        <div style="position: relative;">
                            <input type="password" id="password" name="password"
                                class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                            {{-- Toggle show/hide password --}}
                            <button type="button" id="toggle-password"
                                style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #5C5C5C; padding: 4px;"
                                onclick="togglePassword()">
                                <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                    <path
                                        d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember --}}
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 1.5rem;">
                        <input type="checkbox" id="remember" name="remember"
                            style="width: 16px; height: 16px; accent-color: #F47920; cursor: pointer;">
                        <label for="remember" style="font-size: 13px; color: #5C5C5C; cursor: pointer;">
                            Ingat saya selama 30 hari
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-primary"
                        style="width: 100%; justify-content: center; padding: 12px; font-size: 15px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                            <path d="M20 12h-13l3 -3m0 6l-3 -3" />
                        </svg>
                        Masuk ke Sistem
                    </button>
                </form>

                <div style="margin-top: 1.5rem; text-align: center; font-size: 14px;">
                    Belum punya akun?
                    <a href="{{ route('peserta.register') }}"
                        style="color: #F47920; font-weight: 600; text-decoration: none;">
                        Daftar sebagai Peserta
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

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M3 3l18 18" />
            <path d="M10.584 10.587a2 2 0 0 0 2.828 2.83" />
            <path d="M9.363 5.365a9.466 9.466 0 0 1 2.637 -.365c3.6 0 6.6 2 9 6c-.888 1.479 -1.845 2.7 -2.875 3.668m-1.9 1.48c-1.38 .77 -2.779 1.152 -4.225 1.152c-3.6 0 -6.6 -2 -9 -6c.766 -1.277 1.611 -2.395 2.536 -3.354" />
        `;
            } else {
                input.type = 'password';
                icon.innerHTML = `
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
        `;
            }
        }
    </script>

</body>

</html>
