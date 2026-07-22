<x-admin-layout title="Input Hasil Pemeriksaan Jiwa (Rohani)"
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

            <a href="{{ route('admin.rohani.index') }}" class="btn-secondary"
                style="width: 100%; justify-content: center;">
                ← Kembali ke Antrean
            </a>
        </div>

        {{-- Sisi Kanan: Form Input --}}
        <div style="flex: 2; min-width: 400px;">
            <form action="{{ route('admin.rohani.store', $pendaftaran->id) }}" method="POST"
                style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                @csrf
                <h3 style="font-size: 15px; font-weight: 700; margin: 0 0 1rem; color: #1A1A1A;">Hasil Pemeriksaan
                    Psikiatrik</h3>

                <div class="form-group"
                    style="margin-bottom: 1.5rem; padding: 12px; background: #F0F9FF; border-radius: 8px; border: 1px solid #BAE6FD;">
                    <label class="form-label" for="nama_dokter" style="font-weight: 600; color: #0369A1;">Dokter
                        Pemeriksa / Penanggung Jawab *</label>
                    <select name="nama_dokter" id="nama_dokter"
                        class="form-control @error('nama_dokter') is-invalid @enderror" required>
                        <option value="">-- Pilih Dokter Jiwa --</option>
                        @foreach (App\Models\User::where('is_active', true)->whereJsonContains('penugasan_dokter', 'sehat_jiwa')->get() as $dokter)
                            <option value="{{ $dokter->name }}"
                                {{ old('nama_dokter', $suket->nama_dokter ?? '') == $dokter->name ? 'selected' : '' }}>
                                {{ $dokter->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('nama_dokter')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="psikopatologi">Psikopatologi</label>
                    <textarea id="psikopatologi" name="psikopatologi" class="form-control @error('psikopatologi') is-invalid @enderror"
                        rows="2" placeholder="Gejala atau kelainan psikologis..." required>{{ old('psikopatologi', $suket->psikopatologi ?? 'Tidak ditemukan gejala psikopatologi yang bermakna.') }}</textarea>
                    @error('psikopatologi')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="kepribadian">Kepribadian</label>
                    <textarea id="kepribadian" name="kepribadian" class="form-control @error('kepribadian') is-invalid @enderror"
                        rows="2" placeholder="Deskripsi kepribadian..." required>{{ old('kepribadian', $suket->kepribadian ?? 'Dalam batas normal.') }}</textarea>
                    @error('kepribadian')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="kecerdasan">Kecerdasan</label>
                    <textarea id="kecerdasan" name="kecerdasan" class="form-control @error('kecerdasan') is-invalid @enderror"
                        rows="2" placeholder="Tingkat kecerdasan..." required>{{ old('kecerdasan', $suket->kecerdasan ?? 'Sesuai dengan tingkat pendidikan.') }}</textarea>
                    @error('kecerdasan')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="fungsi_eksekutif">Fungsi Eksekutif</label>
                    <textarea id="fungsi_eksekutif" name="fungsi_eksekutif"
                        class="form-control @error('fungsi_eksekutif') is-invalid @enderror" rows="2"
                        placeholder="Kemampuan merencanakan, fokus, dll..." required>{{ old('fungsi_eksekutif', $suket->fungsi_eksekutif ?? 'Berfungsi dengan baik.') }}</textarea>
                    @error('fungsi_eksekutif')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="status_hasil">Kesimpulan Pemeriksaan</label>
                    <select id="status_hasil" name="status_hasil"
                        class="form-control @error('status_hasil') is-invalid @enderror" required>
                        <option value="">-- Pilih Kesimpulan --</option>
                        <option value="sehat_jiwa"
                            {{ old('status_hasil', $suket->status_hasil ?? '') == 'sehat_jiwa' ? 'selected' : '' }}>
                            SEHAT JIWA</option>
                        <option value="tidak_sehat_jiwa"
                            {{ old('status_hasil', $suket->status_hasil ?? '') == 'tidak_sehat_jiwa' ? 'selected' : '' }}>
                            TIDAK SEHAT JIWA</option>
                    </select>
                    @error('status_hasil')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 2rem;">
                    <label class="form-label" for="catatan">Catatan Tambahan (Opsional)</label>
                    <textarea id="catatan" name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="2"
                        placeholder="Tambahkan catatan jika diperlukan...">{{ old('catatan', $suket->catatan ?? '') }}</textarea>
                    @error('catatan')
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
