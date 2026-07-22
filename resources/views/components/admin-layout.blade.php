<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Panel Admin SIMKES — UPT RSUD Andi Makkasau Kota Parepare">
    <title>{{ isset($title) ? $title . ' — ' : '' }}Admin | SIMKES</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('Lambang_Kota_Parepare.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('Lambang_Kota_Parepare.jpeg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-content {
            flex: 1;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            background-color: #F8FAFC;
        }

        /* Simple Pagination Styles (Bootstrap 5 fallback) */
        .pagination {
            display: flex;
            flex-wrap: wrap;
            padding-left: 0;
            list-style: none;
            margin-top: 1.5rem;
            gap: 4px;
        }

        .page-item .page-link,
        .page-item span.page-link {
            position: relative;
            display: block;
            padding: 0.5rem 0.85rem;
            font-size: 14px;
            text-decoration: none;
            background-color: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            color: var(--color-primary);
            font-weight: 500;
        }

        .page-item.active .page-link,
        .page-item.active span.page-link {
            z-index: 3;
            color: #fff;
            background-color: var(--color-primary);
            border-color: var(--color-primary);
        }

        .page-item.disabled .page-link,
        .page-item.disabled span.page-link {
            color: #94a3b8;
            pointer-events: none;
            background-color: #f8fafc;
            border-color: #e2e8f0;
        }

        .page-item .page-link:hover {
            background-color: var(--color-primary-light);
        }

        .admin-topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid #E0E0E0;
            padding: 0 1.5rem;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }

        .admin-main {
            padding: 1.5rem;
            flex: 1;
        }
    </style>
</head>

<body style="background-color: #F5F5F5; font-family: 'Inter', sans-serif;">

    <div class="admin-layout">

        {{-- ─── Sidebar ────────────────────────────────────────────── --}}
        <aside class="sidebar">
            {{-- Logo --}}
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}"
                    style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                    <div
                        style="width: 36px; height: 36px; background: #F47920; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="white" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                            <path d="M8 12h8" />
                            <path d="M12 8v8" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-size: 15px; font-weight: 700; color: white; line-height: 1.2;">SIMKES</div>
                        <div style="font-size: 10px; color: #999; line-height: 1.2;">Panel Admin</div>
                    </div>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="sidebar-nav">
                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}"
                    class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                        <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                        <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                    </svg>
                    Dashboard
                </a>

                {{-- Manajemen Jadwal --}}
                <div class="menu-section">Manajemen Ruangan</div>
                <a href="{{ route('admin.jadwal.index') }}"
                    class="menu-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                        <path d="M16 3v4" />
                        <path d="M8 3v4" />
                        <path d="M4 11h16" />
                        <path d="M11 15h1" />
                        <path d="M12 15v3" />
                    </svg>
                    Manajemen Jadwal
                </a>


                {{-- Pendaftaran --}}
                <div class="menu-section">Layanan</div>
                <a href="{{ route('admin.pendaftaran.index') }}"
                    class="menu-item {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                        <path d="M9 15l2 2l4 -4" />
                    </svg>
                    Semua Pendaftaran
                </a>
                <a href="{{ route('admin.narkoba.index') }}"
                    class="menu-item {{ request()->routeIs('admin.narkoba.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M9 3h6l3 7l-6 2l-6 -2z" />
                        <path d="M9.956 10.739l-5.756 8.261h15.6l-5.756 -8.261" />
                        <path d="M12 12v6" />
                    </svg>
                    Hasil Narkoba
                </a>
                <a href="{{ route('admin.kesehatan.index') }}"
                    class="menu-item {{ request()->routeIs('admin.kesehatan.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M11.5 21h-4.5a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v8" />
                        <path d="M9 7h6" />
                        <path d="M9 11h6" />
                        <path d="M9 15h4" />
                        <path d="M16.5 21l3.5 -3.5" />
                        <path d="M21.5 21l-3.5 -3.5" />
                        <circle cx="19" cy="17" r="3" />
                    </svg>
                    Hasil Kesehatan
                </a>
                <a href="{{ route('admin.rohani.index') }}"
                    class="menu-item {{ request()->routeIs('admin.rohani.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                        <path d="M12 9h.01" />
                        <path d="M11 12h1v4h1" />
                    </svg>
                    Hasil Rohani
                </a>

                {{-- Psikotest --}}
                <div class="menu-section">Psikotest</div>
                <a href="{{ route('admin.psikotest.index') }}"
                    class="menu-item {{ request()->routeIs('admin.psikotest.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M8 9h8" />
                        <path d="M8 13h6" />
                        <path
                            d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3z" />
                    </svg>
                    Hasil Psikotest
                </a>

                {{-- Manajemen Sistem --}}
                <div class="menu-section">Manajemen Sistem</div>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.psikotes-soal.index') }}"
                        class="menu-item {{ request()->routeIs('admin.psikotes-soal.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                        Manajemen Soal Psikotes
                    </a>
                @endif

                {{-- Laporan --}}
                <div class="menu-section">Laporan</div>
                <a href="{{ route('admin.laporan.index') }}"
                    class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                        <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                        <path d="M9 17v-5" />
                        <path d="M12 17v-1" />
                        <path d="M15 17v-3" />
                    </svg>
                    Laporan & Ekspor
                </a>

                @if (auth()->user()->isAdmin())
                    <div class="menu-section">Pengaturan</div>
                    <a href="{{ route('admin.users.index') }}"
                        class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                            <path d="M16 11h6m-3 -3v6" />
                        </svg>
                        Manajemen Pengguna
                    </a>
                    <a href="{{ route('admin.pembayaran-info.index') }}"
                        class="menu-item {{ request()->routeIs('admin.pembayaran-info.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 5m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z" />
                            <path d="M3 10h18" />
                            <path d="M7 15h.01" />
                            <path d="M11 15h2" />
                        </svg>
                        Pengaturan Pembayaran
                    </a>
                @endif
            </nav>

            {{-- Bottom User Info --}}
            <div style="padding: 16px; border-top: 1px solid #333;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div
                        style="width: 34px; height: 34px; background: #F47920; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; font-size: 13px; flex-shrink: 0;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div
                            style="font-size: 13px; font-weight: 600; color: white; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ auth()->user()->name ?? 'User' }}
                        </div>
                        <div style="font-size: 11px; color: #999;">
                            {{ ucfirst(auth()->user()->role ?? '-') }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar"
                            style="background: none; border: none; color: #999; cursor: pointer; padding: 4px; border-radius: 4px; transition: color 0.2s;"
                            onmouseover="this.style.color='#F47920'" onmouseout="this.style.color='#999'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                <path d="M9 12h12l-3 -3" />
                                <path d="M18 15l3 -3" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ─── Main Content Area ──────────────────────────────────── --}}
        <div class="admin-content">

            {{-- Topbar --}}
            <header class="admin-topbar">
                <div>
                    <span style="font-size: 15px; font-weight: 600; color: #1A1A1A;">
                        {{ $title ?? 'Dashboard' }}
                    </span>
                    @if (isset($subtitle))
                        <span style="font-size: 13px; color: #5C5C5C; margin-left: 8px;">— {{ $subtitle }}</span>
                    @endif
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span style="font-size: 12px; color: #5C5C5C;">
                        {{ now()->isoFormat('dddd, D MMMM Y') }}
                    </span>
                    <a href="{{ url('/') }}" style="font-size: 12px; color: #F47920; text-decoration: none;">
                        ← Ke Halaman Publik
                    </a>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if (session()->has('success') || session()->has('error'))
                <div style="padding: 1rem 1.5rem 0;">
                    @if (session('success'))
                        <div class="alert alert-success" style="margin-bottom: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger" style="margin-bottom: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <circle cx="12" cy="12" r="9" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
            @endif

            {{-- Slot konten --}}
            <main class="admin-main">
                {{ $slot }}
            </main>

        </div>{{-- end admin-content --}}
    </div>{{-- end admin-layout --}}

</body>

</html>
