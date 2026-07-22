<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $icon = match ($layanan) {
            'sehat_jasmani' => '🏥',
            'sehat_rohani' => '🧠',
            'bebas_napza' => '🔬',
            default => '📋',
        };
        $labelLayanan = match ($layanan) {
            'sehat_jasmani' => 'Surat Keterangan Berbadan Sehat',
            'sehat_rohani' => 'Surat Keterangan Kesehatan Jiwa',
            'bebas_napza' => 'Surat Keterangan Bebas NAPZA',
            default => 'Pendaftaran',
        };
    @endphp
    <title>Formulir Pendaftaran — {{ $labelLayanan }} | SIMKES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .form-section {
            background: white;
            border-radius: 12px;
            border: 0.5px solid #E0E0E0;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .form-section-title {
            font-size: 14px;
            font-weight: 700;
            color: #F47920;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding-bottom: 10px;
            border-bottom: 2px solid #FFF3E8;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .foto-preview {
            width: 100px;
            height: 130px;
            border: 2px dashed #E0E0E0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #F9F9F9;
        }

        .foto-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .parameter-card {
            border: 2px solid #E0E0E0;
            border-radius: 10px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .parameter-card:has(input:checked),
        .parameter-card.selected {
            border-color: #F47920;
            background: #FFF3E8;
        }

        .parameter-card input[type="radio"] {
            accent-color: #F47920;
        }
    </style>
</head>

<body style="background: #F5F5F5;">

    {{-- Navbar --}}
    <nav class="navbar-simkes">
        <div
            style="max-width: 860px; margin: 0 auto; padding: 0 1.5rem; display: flex; align-items: center; justify-content: space-between; height: 56px;">
            <a href="{{ route('peserta.daftar.layanan') }}"
                style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: white;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M15 6l-6 6l6 6" />
                </svg>
                <span style="font-size: 14px; font-weight: 500;">Ganti Layanan</span>
            </a>
            <span style="font-size: 13px; opacity: 0.85; font-weight: 600;">SIMKES — Formulir Pendaftaran</span>
        </div>
    </nav>

    <div style="max-width: 860px; margin: 0 auto; padding: 2rem 1.5rem;">

        {{-- Header --}}
        <div style="margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">

                <span style="font-size: 24px;">{{ $icon }}</span>
                <h1 style="font-size: 20px; font-weight: 700; color: #1A1A1A; margin: 0;">{{ $labelLayanan }}</h1>
            </div>
            <p style="font-size: 13px; color: #5C5C5C; margin: 0;">
                Isi semua kolom dengan data yang sesuai KTP. Tanda <span style="color: #E8303A;">*</span> wajib diisi.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <circle cx="12" cy="12" r="9" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <strong>Terdapat {{ $errors->count() }} kesalahan. Harap perbaiki sebelum melanjutkan.</strong>
                    <ul style="margin: 6px 0 0 16px; font-size: 13px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form id="form-pendaftaran" action="{{ route('peserta.daftar.biodata.post') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            @if (isset($lastPendaftaran) && $lastPendaftaran->foto)
                <input type="hidden" name="foto_lama" value="{{ $lastPendaftaran->foto }}">
            @endif

            {{-- ─── Data Pribadi ─────────────────────────────────────── --}}
            <div class="form-section">
                <div class="form-section-title">
                    👤 Data Pribadi
                </div>

                <div class="form-group">
                    <label class="form-label" for="nama_lengkap">Nama Lengkap <span
                            style="color:#E8303A;">*</span></label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap"
                        class="form-control {{ $errors->has('nama_lengkap') ? 'is-invalid' : '' }}"
                        value="{{ old('nama_lengkap', $lastPendaftaran->nama_lengkap ?? auth()->user()->name) }}"
                        placeholder="Sesuai KTP" required>
                    @error('nama_lengkap')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="tempat_lahir">Tempat Lahir <span
                                style="color:#E8303A;">*</span></label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir"
                            class="form-control {{ $errors->has('tempat_lahir') ? 'is-invalid' : '' }}"
                            value="{{ old('tempat_lahir', $lastPendaftaran->tempat_lahir ?? '') }}"
                            placeholder="Kota/Kabupaten" required>
                        @error('tempat_lahir')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="tanggal_lahir">Tanggal Lahir <span
                                style="color:#E8303A;">*</span></label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                            class="form-control {{ $errors->has('tanggal_lahir') ? 'is-invalid' : '' }}"
                            value="{{ old('tanggal_lahir', isset($lastPendaftaran->tanggal_lahir) ? $lastPendaftaran->tanggal_lahir->format('Y-m-d') : '') }}"
                            max="{{ date('Y-m-d', strtotime('-1 day')) }}" required>
                        @error('tanggal_lahir')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="jenis_kelamin">Jenis Kelamin <span
                                style="color:#E8303A;">*</span></label>
                        <select class="form-control {{ $errors->has('jenis_kelamin') ? 'is-invalid' : '' }}"
                            id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L"
                                {{ old('jenis_kelamin', $lastPendaftaran->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="P"
                                {{ old('jenis_kelamin', $lastPendaftaran->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="pekerjaan">Pekerjaan <span
                                style="color:#E8303A">*</span></label>
                        <input type="text" id="pekerjaan" name="pekerjaan"
                            class="form-control {{ $errors->has('pekerjaan') ? 'is-invalid' : '' }}"
                            value="{{ old('pekerjaan', $lastPendaftaran->pekerjaan ?? '') }}"
                            placeholder="Contoh: PNS, Wiraswasta" required>
                        @error('pekerjaan')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="no_hp">Nomor WhatsApp <span
                            style="color:#E8303A">*</span></label>
                    <input type="text" id="no_hp" name="no_hp"
                        class="form-control {{ $errors->has('no_hp') ? 'is-invalid' : '' }}"
                        value="{{ old('no_hp', $lastPendaftaran->no_hp ?? '') }}"
                        placeholder="Contoh: 0812-3456-7890" required>
                    @error('no_hp')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ─── Alamat ────────────────────────────────────────────── --}}
            <div class="form-section">
                <div class="form-section-title">📍 Alamat Sesuai KTP</div>

                {{-- Provinsi (terkunci Sulawesi Selatan) --}}
                <div class="form-group">
                    <label class="form-label">Provinsi</label>
                    <input type="text" class="form-control" value="SULAWESI SELATAN" readonly
                        style="background:#F5F5F5; color:#555; cursor:not-allowed;">
                    <input type="hidden" name="provinsi" value="SULAWESI SELATAN">
                </div>

                {{-- Kabupaten/Kota --}}
                <div class="form-group">
                    <label class="form-label" for="kabupaten_kota">Kabupaten/Kota <span
                            style="color:#E8303A;">*</span></label>
                    <select id="kabupaten_kota" name="kabupaten_kota"
                        class="form-control {{ $errors->has('kabupaten_kota') ? 'is-invalid' : '' }}" required>
                        <option value="">— Pilih Kabupaten/Kota —</option>
                        @if (old('kabupaten_kota', $lastPendaftaran->kabupaten_kota ?? ''))
                            <option value="{{ old('kabupaten_kota', $lastPendaftaran->kabupaten_kota ?? '') }}"
                                selected>
                                {{ old('kabupaten_kota', $lastPendaftaran->kabupaten_kota ?? '') }}
                            </option>
                        @endif
                    </select>
                    @error('kabupaten_kota')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kecamatan --}}
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="kecamatan">Kecamatan <span
                                style="color:#E8303A;">*</span></label>
                        <select id="kecamatan" name="kecamatan"
                            class="form-control {{ $errors->has('kecamatan') ? 'is-invalid' : '' }}" required
                            disabled>
                            <option value="">— Pilih Kecamatan —</option>
                            @if (old('kecamatan', $lastPendaftaran->kecamatan ?? ''))
                                <option value="{{ old('kecamatan', $lastPendaftaran->kecamatan ?? '') }}" selected>
                                    {{ old('kecamatan', $lastPendaftaran->kecamatan ?? '') }}
                                </option>
                            @endif
                        </select>
                        @error('kecamatan')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kelurahan --}}
                    <div class="form-group">
                        <label class="form-label" for="kelurahan">Kelurahan/Desa <span
                                style="color:#E8303A;">*</span></label>
                        <select id="kelurahan" name="kelurahan"
                            class="form-control {{ $errors->has('kelurahan') ? 'is-invalid' : '' }}" required
                            disabled>
                            <option value="">— Pilih Kelurahan —</option>
                            @if (old('kelurahan', $lastPendaftaran->kelurahan ?? ''))
                                <option value="{{ old('kelurahan', $lastPendaftaran->kelurahan ?? '') }}" selected>
                                    {{ old('kelurahan', $lastPendaftaran->kelurahan ?? '') }}
                                </option>
                            @endif
                        </select>
                        @error('kelurahan')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Alamat Detail --}}
                <div class="form-group">
                    <label class="form-label" for="nama_jalan">Nama Jalan / Perumahan <span
                            style="color:#E8303A;">*</span></label>
                    <input type="text" id="nama_jalan" name="nama_jalan"
                        class="form-control {{ $errors->has('nama_jalan') ? 'is-invalid' : '' }}"
                        value="{{ old('nama_jalan', $lastPendaftaran->nama_jalan ?? '') }}"
                        placeholder="Contoh: Jl. Bau Massepe, Perumahan Bukit Indah" required>
                    @error('nama_jalan')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="alamat">Nomor Rumah / Unit <span
                            style="color:#E8303A;">*</span></label>
                    <input type="text" id="alamat" name="alamat"
                        class="form-control {{ $errors->has('alamat') ? 'is-invalid' : '' }}"
                        value="{{ old('alamat', $lastPendaftaran->alamat ?? '') }}"
                        placeholder="Contoh: No. 12, Blok A3, RT 02/RW 04" required>
                    @error('alamat')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ─── Info Layanan ──────────────────────────────────────── --}}
            <div class="form-section">
                <div class="form-section-title">📋 Informasi Layanan</div>

                <div class="form-group">
                    <label class="form-label" for="keperluan">Keperluan Surat <span
                            style="color:#E8303A">*</span></label>
                    <textarea id="keperluan" name="keperluan" rows="2"
                        class="form-control {{ $errors->has('keperluan') ? 'is-invalid' : '' }}"
                        placeholder="Contoh: Melamar pekerjaan di PT XYZ, Keperluan CPNS, dsb." required>{{ old('keperluan') }}</textarea>
                    @error('keperluan')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_pemeriksaan">Tanggal Pemeriksaan <span
                            style="color:#E8303A">*</span></label>
                    {{-- Tanggal pemeriksaan otomatis = hari ini, tidak bisa diubah pengguna --}}
                    <input type="text" id="tanggal_pemeriksaan_display" class="form-control"
                        value="{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}" readonly
                        style="background: #F5F5F5; color: #555; cursor: not-allowed;">
                    <input type="hidden" name="tanggal_pemeriksaan" value="{{ now()->format('Y-m-d') }}">
                    <p style="font-size: 11px; color: #999; margin-top: 4px;">
                        📅 Tanggal pemeriksaan ditetapkan otomatis sesuai hari pendaftaran.
                    </p>
                    @error('tanggal_pemeriksaan')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilihan Parameter Narkoba --}}
                @if ($layanan === 'bebas_napza')
                    <div class="form-group">
                        <label class="form-label">Parameter Tes Narkoba <span style="color:#E8303A">*</span></label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 8px;">

                            <label class="parameter-card {{ old('parameter', '3') === '3' ? 'selected' : '' }}"
                                onclick="document.querySelectorAll('.parameter-card').forEach(c => c.classList.remove('selected')); this.classList.add('selected');">
                                <input type="radio" name="parameter" value="3"
                                    {{ old('parameter', '3') === '3' ? 'checked' : '' }} required>
                                <div style="margin-top: 8px;">
                                    <div
                                        style="font-size: 15px; font-weight: 700; color: #1A1A1A; margin-bottom: 6px;">
                                        3 Parameter
                                    </div>
                                    @foreach (['AMP/MET — Sabu/Ekstasi', 'THC — Ganja', 'MOP/OPI — Morfin/Opiat'] as $zat)
                                        <div style="font-size: 12px; color: #5C5C5C; padding: 2px 0;">•
                                            {{ $zat }}</div>
                                    @endforeach
                                </div>
                            </label>

                            <label class="parameter-card {{ old('parameter') === '6' ? 'selected' : '' }}"
                                onclick="document.querySelectorAll('.parameter-card').forEach(c => c.classList.remove('selected')); this.classList.add('selected');">
                                <input type="radio" name="parameter" value="6"
                                    {{ old('parameter') === '6' ? 'checked' : '' }}>
                                <div style="margin-top: 8px;">
                                    <div
                                        style="font-size: 15px; font-weight: 700; color: #1A1A1A; margin-bottom: 6px;">
                                        6 Parameter
                                    </div>
                                    @foreach (['AMP/MET — Sabu/Ekstasi', 'THC — Ganja', 'MOP/OPI — Morfin/Opiat', 'BZO — Benzodiazepine', 'COC — Cocaine', 'BAR/MDMA — Barbiturat'] as $zat)
                                        <div style="font-size: 12px; color: #5C5C5C; padding: 2px 0;">•
                                            {{ $zat }}</div>
                                    @endforeach
                                </div>
                            </label>

                        </div>
                        @error('parameter')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                @endif
            </div>

            {{-- ─── Upload Foto ──────────────────────────────────────── --}}
            <div class="form-section">
                <div class="form-section-title">📸 Foto 3×4</div>

                <div style="display: flex; gap: 1.5rem; align-items: flex-start; flex-wrap: wrap;">
                    <div>
                        <div class="foto-preview" id="foto-preview">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                viewBox="0 0 24 24" fill="none" stroke="#C0C0C0" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M15 8h.01" />
                                <path
                                    d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z" />
                                <path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5" />
                                <path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3" />
                            </svg>
                        </div>
                        <div style="font-size: 11px; color: #999; text-align: center; margin-top: 4px;">Preview Foto
                        </div>
                    </div>
                    <div style="flex: 1;">
                        <div class="form-group">
                            <label class="form-label" for="foto">
                                Upload Foto <span style="color:#E8303A">*</span>
                            </label>
                            <input type="file" id="foto" name="foto"
                                class="form-control {{ $errors->has('foto') ? 'is-invalid' : '' }}"
                                accept="image/jpeg,image/jpg,image/png" onchange="previewFoto(this)"
                                {{ isset($lastPendaftaran) && $lastPendaftaran->foto ? '' : 'required' }}>
                            @error('foto')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div
                            style="background: #FFF3E8; border-radius: 8px; padding: 10px 12px; font-size: 12px; color: #7A3500; line-height: 1.6;">
                            <strong>Ketentuan foto:</strong><br>
                            • Ukuran 3×4 cm, latar belakang <strong>merah</strong><br>
                            • Format JPG, JPEG, atau PNG<br>
                            • Ukuran file maksimal <strong>2 MB</strong><br>
                            • Foto harus jelas dan tampak wajah
                        </div>
                    </div>
                </div>
            </div>

            {{-- ─── Tombol Submit ─────────────────────────────────────── --}}
            <div style="display: flex; gap: 12px; justify-content: flex-end;">
                <a href="{{ route('home') }}" class="btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn-primary" id="btn-submit"
                    style="min-width: 180px; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l5 5l10 -10" />
                    </svg>
                    Kirim Pendaftaran
                </button>
            </div>

        </form>
    </div>

    {{-- Footer --}}
    <footer
        style="background: #1A1A1A; color: #666; text-align: center; padding: 1rem; font-size: 12px; margin-top: 2rem;">
        © {{ date('Y') }} SIMKES — UPT RSUD Andi Makkasau Kota Parepare
    </footer>

    <script>
        function previewFoto(input) {
            const preview = document.getElementById('foto-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview foto">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Disable tombol submit saat form disubmit untuk mencegah double submit
        document.getElementById('form-pendaftaran').addEventListener('submit', function() {
            const btn = document.getElementById('btn-submit');
            btn.disabled = true;
            btn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="animation: spin 1s linear infinite;">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 3a9 9 0 1 0 9 9" />
            </svg>
            Mengirim...
        `;
        });

        // ── Dropdown Wilayah (API emsifa) ─────────────────────────────────
        const SULSEL_ID = '73';
        const API_BASE = 'https://www.emsifa.com/api-wilayah-indonesia/api';

        const selKab = document.getElementById('kabupaten_kota');
        const selKec = document.getElementById('kecamatan');
        const selKel = document.getElementById('kelurahan');

        // Nilai lama (dari old() atau $lastPendaftaran) untuk pre-fill
        const savedKab = selKab.value;
        const savedKec = selKec.value;
        const savedKel = selKel.value;

        function setLoading(sel, label) {
            sel.innerHTML = `<option>Memuat ${label}...</option>`;
            sel.disabled = true;
        }

        function resetSelect(sel, label) {
            sel.innerHTML = `<option value="">— Pilih ${label} —</option>`;
            sel.disabled = true;
        }

        // Load kabupaten/kota saat halaman siap
        async function loadKabupaten() {
            setLoading(selKab, 'Kabupaten/Kota');
            try {
                const res = await fetch(`${API_BASE}/regencies/${SULSEL_ID}.json`);
                const data = await res.json();
                selKab.innerHTML = '<option value="">— Pilih Kabupaten/Kota —</option>';
                data.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.name;
                    opt.textContent = item.name;
                    opt.dataset.id = item.id;
                    if (item.name === savedKab) opt.selected = true;
                    selKab.appendChild(opt);
                });
                selKab.disabled = false;

                // Jika ada nilai lama, load kecamatan langsung
                if (savedKab) {
                    const selected = [...selKab.options].find(o => o.value === savedKab);
                    if (selected && selected.dataset.id) {
                        await loadKecamatan(selected.dataset.id, true);
                    }
                }
            } catch (e) {
                selKab.innerHTML = '<option value="">Gagal memuat data</option>';
            }
        }

        // Load kecamatan berdasarkan kabupaten
        async function loadKecamatan(kabId, isPreFill = false) {
            setLoading(selKec, 'Kecamatan');
            resetSelect(selKel, 'Kelurahan');
            try {
                const res = await fetch(`${API_BASE}/districts/${kabId}.json`);
                const data = await res.json();
                selKec.innerHTML = '<option value="">— Pilih Kecamatan —</option>';
                data.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.name;
                    opt.textContent = item.name;
                    opt.dataset.id = item.id;
                    if (isPreFill && item.name === savedKec) opt.selected = true;
                    selKec.appendChild(opt);
                });
                selKec.disabled = false;

                // Jika pre-fill dan ada kecamatan tersimpan, load kelurahan
                if (isPreFill && savedKec) {
                    const selected = [...selKec.options].find(o => o.value === savedKec);
                    if (selected && selected.dataset.id) {
                        await loadKelurahan(selected.dataset.id, true);
                    }
                }
            } catch (e) {
                selKec.innerHTML = '<option value="">Gagal memuat data</option>';
            }
        }

        // Load kelurahan berdasarkan kecamatan
        async function loadKelurahan(kecId, isPreFill = false) {
            setLoading(selKel, 'Kelurahan');
            try {
                const res = await fetch(`${API_BASE}/villages/${kecId}.json`);
                const data = await res.json();
                selKel.innerHTML = '<option value="">— Pilih Kelurahan —</option>';
                data.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.name;
                    opt.textContent = item.name;
                    if (isPreFill && item.name === savedKel) opt.selected = true;
                    selKel.appendChild(opt);
                });
                selKel.disabled = false;
            } catch (e) {
                selKel.innerHTML = '<option value="">Gagal memuat data</option>';
            }
        }

        // Event: pilih kabupaten → load kecamatan
        selKab.addEventListener('change', function() {
            const selectedOpt = this.options[this.selectedIndex];
            resetSelect(selKec, 'Kecamatan');
            resetSelect(selKel, 'Kelurahan');
            if (selectedOpt.dataset.id) {
                loadKecamatan(selectedOpt.dataset.id);
            }
        });

        // Event: pilih kecamatan → load kelurahan
        selKec.addEventListener('change', function() {
            const selectedOpt = this.options[this.selectedIndex];
            resetSelect(selKel, 'Kelurahan');
            if (selectedOpt.dataset.id) {
                loadKelurahan(selectedOpt.dataset.id);
            }
        });

        // Mulai load kabupaten saat halaman ready
        loadKabupaten();
    </script>

    <style>
        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }
    </style>

</body>

</html>
