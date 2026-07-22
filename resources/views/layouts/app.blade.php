<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="{{ $metaDescription ?? 'Sistem Informasi Tes Kesehatan, Narkoba dan Psikotest Kepribadian - UPT RSUD Andi Makkasau Kota Parepare' }}">
    <title>{{ isset($title) ? $title . ' — ' : '' }}SIMKES | RSUD Andi Makkasau</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('Lambang_Kota_Parepare.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('Lambang_Kota_Parepare.jpeg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    {{-- ─── Navbar ─────────────────────────────────────────────── --}}
    <nav class="navbar-simkes" style="position: sticky; top: 0; z-index: 100;">
        <div
            style="max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; display: flex; align-items: center; justify-content: space-between; height: 60px;">

            {{-- Logo & Nama --}}
            <a href="{{ url('/') }}"
                style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: white;">
                <div
                    style="width: 36px; height: 36px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="#F47920" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                        <path d="M8 12h8" />
                        <path d="M12 8v8" />
                    </svg>
                </div>
                <div>
                    <div style="font-size: 16px; font-weight: 700; line-height: 1.2;">SIMKES</div>
                    <div style="font-size: 10px; opacity: 0.85; line-height: 1.2;">RSUD Andi Makkasau Parepare</div>
                </div>
            </a>

            {{-- Nav Links --}}
            <div style="display: flex; align-items: center; gap: 6px;">
                <a href="{{ url('/') }}"
                    style="color: white; text-decoration: none; padding: 6px 12px; border-radius: 6px; font-size: 14px; font-weight: 500; opacity: 0.9; transition: opacity 0.2s;">
                    Beranda
                </a>
                <a href="{{ route('home') }}#layanan"
                    style="color: white; text-decoration: none; padding: 6px 12px; border-radius: 6px; font-size: 14px; font-weight: 500; opacity: 0.9; transition: opacity 0.2s;">
                    Daftar Layanan
                </a>

                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}" class="btn-secondary btn-sm" style="margin-left: 8px;">
                            Panel Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit"
                            style="color: white; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); padding: 6px 14px; border-radius: 6px; font-size: 14px; cursor: pointer; margin-left: 4px;">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        style="color: white; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); padding: 6px 14px; border-radius: 6px; font-size: 14px; text-decoration: none; margin-left: 8px;">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ─── Main Content ───────────────────────────────────────── --}}
    <main style="min-height: calc(100vh - 120px);">
        @if (session('success'))
            <div style="max-width: 1100px; margin: 1rem auto; padding: 0 1.5rem;">
                <div class="alert alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l5 5l10 -10" />
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div style="max-width: 1100px; margin: 1rem auto; padding: 0 1.5rem;">
                <div class="alert alert-danger">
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
            </div>
        @endif

        {{ $slot }}
    </main>

    {{-- ─── Footer ─────────────────────────────────────────────── --}}
    <footer
        style="background-color: #1A1A1A; color: #B0B0B0; padding: 1.5rem; text-align: center; font-size: 13px; margin-top: auto;">
        <p style="margin: 0;">
            &copy; {{ date('Y') }}
            <strong style="color: #F47920;">SIMKES</strong> —
            UPT RSUD Andi Makkasau Kota Parepare
        </p>
        <p style="margin: 4px 0 0; font-size: 11px; opacity: 0.6;">
            Sistem Informasi Tes Kesehatan, Narkoba, dan Psikotest Kepribadian
        </p>
    </footer>

</body>

</html>
