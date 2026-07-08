<x-admin-layout>
    <x-slot name="title">{{ $title ?? 'Segera Hadir' }}</x-slot>

    <div class="card" style="text-align: center; padding: 3rem;">
        <div style="font-size: 48px; margin-bottom: 1rem;">🚧</div>
        <h2 style="margin: 0 0 8px; color: #1A1A1A;">{{ $title ?? 'Halaman Segera Hadir' }}</h2>
        <p style="color: #5C5C5C; font-size: 14px; margin: 0 0 1.5rem;">
            Modul ini sedang dalam pengembangan dan akan tersedia di tahap berikutnya.
        </p>
        <a href="{{ route('admin.dashboard') }}" class="btn-primary btn-sm">
            ← Kembali ke Dashboard
        </a>
    </div>

</x-admin-layout>
