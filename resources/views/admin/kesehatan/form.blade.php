<x-admin-layout title="Input Hasil Pemeriksaan Jasmani"
    subtitle="Pasien: {{ $pendaftaran->nama_lengkap }} ({{ $pendaftaran->no_rm }})">

    <div style="display: flex; gap: 20px; flex-wrap: wrap;">

        {{-- Sisi Kiri: Biodata --}}
        <div style="flex: 1; min-width: 300px;">
            <div
                style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 20px;">
                <h3 style="font-size: 15px; font-weight: 700; margin: 0 0 1rem; color: #1A1A1A;">Data Peserta</h3>
                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 13px;">
                    <div>
                        <span style="color: #999; display: block; margin-bottom: 2px;">No. RM</span>
                        <strong style="color: #1A1A1A;">{{ $pendaftaran->no_rm }}</strong>
                    </div>
                    <div>
                        <span style="color: #999; display: block; margin-bottom: 2px;">Nama Lengkap</span>
                        <strong style="color: #1A1A1A;">{{ $pendaftaran->nama_lengkap }}</strong>
                    </div>
                    <div>
                        <span style="color: #999; display: block; margin-bottom: 2px;">TTL</span>
                        <strong style="color: #1A1A1A;">{{ $pendaftaran->tempat_lahir }},
                            {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('d M Y') }}</strong>
                    </div>
                    <div>
                        <span style="color: #999; display: block; margin-bottom: 2px;">Jenis Kelamin</span>
                        <strong
                            style="color: #1A1A1A;">{{ $pendaftaran->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</strong>
                    </div>
                    <div>
                        <span style="color: #999; display: block; margin-bottom: 2px;">Keperluan</span>
                        <strong style="color: #1A1A1A;">{{ $pendaftaran->keperluan }}</strong>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.kesehatan.index') }}" class="btn-secondary"
                style="width: 100%; justify-content: center;">
                ← Kembali ke Antrean
            </a>
        </div>

        {{-- Sisi Kanan: Form Input --}}
        <div style="flex: 2; min-width: 400px;">
            <form action="{{ route('admin.kesehatan.store', $pendaftaran->id) }}" method="POST"
                style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                @csrf
                <h3 style="font-size: 15px; font-weight: 700; margin: 0 0 1rem; color: #1A1A1A;">Hasil Pemeriksaan Fisik
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="tekanan_darah">Tekanan Darah (mmHg)</label>
                        <input type="text" id="tekanan_darah" name="tekanan_darah"
                            class="form-control @error('tekanan_darah') is-invalid @enderror"
                            value="{{ old('tekanan_darah', $suket->tekanan_darah ?? '') }}"
                            placeholder="Contoh: 120/80" required inputmode="numeric"
                            oninput="this.value = this.value.replace(/[^0-9\/]/g, '')">
                        @error('tekanan_darah')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="nadi">Denyut Nadi (x/menit)</label>
                        <input type="number" id="nadi" name="nadi"
                            class="form-control @error('nadi') is-invalid @enderror"
                            value="{{ old('nadi', $suket->nadi ?? '') }}" placeholder="Contoh: 80" required>
                        @error('nadi')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="tinggi_badan">Tinggi Badan (cm)</label>
                        <input type="number" step="0.1" id="tinggi_badan" name="tinggi_badan"
                            class="form-control @error('tinggi_badan') is-invalid @enderror"
                            value="{{ old('tinggi_badan', $suket->tinggi_badan ?? '') }}" placeholder="Contoh: 170"
                            required>
                        @error('tinggi_badan')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="berat_badan">Berat Badan (kg)</label>
                        <input type="number" step="0.1" id="berat_badan" name="berat_badan"
                            class="form-control @error('berat_badan') is-invalid @enderror"
                            value="{{ old('berat_badan', $suket->berat_badan ?? '') }}" placeholder="Contoh: 65"
                            required>
                        @error('berat_badan')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="suhu">Suhu (°C)</label>
                        <input type="number" step="0.1" id="suhu" name="suhu"
                            class="form-control @error('suhu') is-invalid @enderror"
                            value="{{ old('suhu', $suket->suhu ?? '') }}" placeholder="Contoh: 36.5" required>
                        @error('suhu')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="status_hasil">Kesimpulan Pemeriksaan</label>
                    <select id="status_hasil" name="status_hasil"
                        class="form-control @error('status_hasil') is-invalid @enderror" required>
                        <option value="">-- Pilih Kesimpulan --</option>
                        <option value="sehat"
                            {{ old('status_hasil', $suket->status_hasil ?? '') == 'sehat' ? 'selected' : '' }}>SEHAT
                        </option>
                        <option value="tidak_sehat"
                            {{ old('status_hasil', $suket->status_hasil ?? '') == 'tidak_sehat' ? 'selected' : '' }}>
                            TIDAK SEHAT</option>
                    </select>
                    @error('status_hasil')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>



                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M5 12l5 5l10 -10" />
                        </svg>
                        Simpan Hasil Pemeriksaan
                    </button>
                </div>
            </form>

            @include('admin.partials.dokumen-hasil', ['pendaftaran' => $pendaftaran, 'suket' => $suket])
        </div>
    </div>

</x-admin-layout>
