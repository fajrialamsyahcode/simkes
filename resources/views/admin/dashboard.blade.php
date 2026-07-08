<x-admin-layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="subtitle">Ringkasan Pendaftaran</x-slot>

    @php
        $cards = [
            [
                'value' => $stats['total_pendaftaran'] ?? 0,
                'label' => 'Total Pendaftaran',
                'class' => 'stat-icon-primary',
            ],
            ['value' => $stats['menunggu'] ?? 0, 'label' => 'Menunggu', 'class' => 'stat-icon-warning'],
            ['value' => $stats['diperiksa'] ?? 0, 'label' => 'Diproses', 'class' => 'stat-icon-info'],
            ['value' => $stats['selesai'] ?? 0, 'label' => 'Selesai', 'class' => 'stat-icon-success'],
            ['value' => $stats['suket_sehat'] ?? 0, 'label' => 'Suket Sehat', 'class' => 'stat-icon-info'],
            ['value' => $stats['suket_rohani'] ?? 0, 'label' => 'Suket Rohani', 'class' => 'stat-icon-warning'],
            [
                'value' => $stats['narkoba_parameter_3'] ?? 0,
                'label' => 'Narkoba Parameter 3',
                'class' => 'stat-icon-success',
            ],
            [
                'value' => $stats['narkoba_parameter_6'] ?? 0,
                'label' => 'Narkoba Parameter 6',
                'class' => 'stat-icon-primary',
            ],
        ];
    @endphp

    {{-- Stat Cards --}}
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
        @foreach ($cards as $card)
            <div class="stat-card">
                <div class="stat-icon {{ $card['class'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    </svg>
                </div>
                <div>
                    <div class="stat-value">{{ $card['value'] }}</div>
                    <div class="stat-label">{{ $card['label'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Info Card --}}
    <div class="card">
        <h3 style="margin: 0 0 8px;">Sistem siap digunakan</h3>
        <p style="color: #5C5C5C; font-size: 14px; margin: 0;">
            Ringkasan di atas diambil dari data pendaftaran dan hasil pemeriksaan yang sudah tersimpan.
        </p>
    </div>

</x-admin-layout>
