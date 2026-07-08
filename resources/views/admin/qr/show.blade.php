<x-admin-layout>
    <x-slot name="title">{{ $title }}</x-slot>
    <x-slot name="subtitle">{{ $pendaftaran->label_layanan }}</x-slot>

    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 70vh;">
        <div class="card" style="max-width: 500px; width: 100%; text-align: center; padding: 3rem; border: 2px solid #F47920;">
            <div style="font-size: 14px; font-weight: 700; color: #5C5C5C; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 8px;">
                Silakan Scan QR Code
            </div>
            <h2 style="font-size: 20px; font-weight: 700; color: #1A1A1A; margin: 0 0 2rem;">
                {{ $pendaftaran->label_layanan }}
            </h2>

            <div style="background: white; padding: 1.5rem; border-radius: 16px; display: inline-block; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 2rem;">
                {!! QrCode::size(250)->generate($url) !!}
            </div>

            <div style="background: #FFF3E8; border-radius: 12px; padding: 1rem; margin-bottom: 2rem;">
                <div style="font-size: 12px; color: #7A3500; font-weight: 600; margin-bottom: 4px;">KODE ANTREAN:</div>
                <div style="font-size: 28px; font-family: monospace; font-weight: 800; color: #F47920; letter-spacing: 2px;">
                    {{ $pendaftaran->kode_antrean }}
                </div>
            </div>

            <p style="font-size: 13px; color: #5C5C5C; margin: 0 0 1rem; line-height: 1.6;">
                Minta pasien untuk scan QR Code di atas menggunakan kamera HP.<br>
                Halaman pendaftaran akan otomatis terbuka di HP pasien.
            </p>

            {{-- Link Testing --}}
            <div style="margin-bottom: 2rem;">
                <a href="{{ $url }}" target="_blank" style="font-size: 13px; color: #1E6DB7; font-weight: 600; text-decoration: underline;">
                    Buka Link Form Pendaftaran (Untuk Testing)
                </a>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="{{ route('admin.qr.index') }}" class="btn-secondary">
                    ← Kembali
                </a>
                <button onclick="window.location.reload()" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                        <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                    </svg>
                    Refresh Status
                </button>
            </div>
        </div>
    </div>

</x-admin-layout>
