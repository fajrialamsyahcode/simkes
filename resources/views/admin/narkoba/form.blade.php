<x-admin-layout title="Input Hasil Lab Narkoba"
    subtitle="Pasien: {{ $pendaftaran->nama_lengkap }} ({{ $parameter }} Parameter)">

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
                        <span style="color: #999; display: block; margin-bottom: 2px;">Pilihan Parameter</span>
                        <strong style="color: #2EA84F;">{{ $parameter }} Parameter</strong>
                    </div>
                    <div>
                        <span style="color: #999; display: block; margin-bottom: 2px;">Keperluan</span>
                        <strong style="color: #1A1A1A;">{{ $pendaftaran->keperluan }}</strong>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.narkoba.index') }}" class="btn-secondary"
                style="width: 100%; justify-content: center;">
                ← Kembali ke Antrean
            </a>
        </div>

        {{-- Sisi Kanan: Form Input --}}
        <div style="flex: 2; min-width: 400px;">
            <form action="{{ route('admin.narkoba.store', $pendaftaran->id) }}" method="POST"
                style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                @csrf
                <h3 style="font-size: 15px; font-weight: 700; margin: 0 0 1rem; color: #1A1A1A;">Hasil Pemeriksaan Lab
                    (Urine)</h3>

                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
                    {{-- 3 Parameter Wajib --}}
                    <div
                        style="display: grid; grid-template-columns: 2fr 1fr; align-items: center; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #F0F0F0;">
                        <div>
                            <div style="font-weight: 600; font-size: 14px;">AMP / MET</div>
                            <div style="font-size: 12px; color: #5C5C5C;">Amphetamine / Methamphetamine (Sabu/Ekstasi)
                            </div>
                        </div>
                        <select name="amp_met" class="form-control" required>
                            <option value="negatif"
                                {{ old('amp_met', $suket->amp_met ?? '') == 'negatif' ? 'selected' : '' }}>Negatif (-)
                            </option>
                            <option value="positif"
                                {{ old('amp_met', $suket->amp_met ?? '') == 'positif' ? 'selected' : '' }}>Positif (+)
                            </option>
                        </select>
                    </div>

                    <div
                        style="display: grid; grid-template-columns: 2fr 1fr; align-items: center; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #F0F0F0;">
                        <div>
                            <div style="font-weight: 600; font-size: 14px;">THC</div>
                            <div style="font-size: 12px; color: #5C5C5C;">Tetrahydrocannabinol (Ganja/Marijuana)</div>
                        </div>
                        <select name="thc" class="form-control" required>
                            <option value="negatif" {{ old('thc', $suket->thc ?? '') == 'negatif' ? 'selected' : '' }}>
                                Negatif (-)</option>
                            <option value="positif" {{ old('thc', $suket->thc ?? '') == 'positif' ? 'selected' : '' }}>
                                Positif (+)</option>
                        </select>
                    </div>

                    <div
                        style="display: grid; grid-template-columns: 2fr 1fr; align-items: center; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #F0F0F0;">
                        <div>
                            <div style="font-weight: 600; font-size: 14px;">MOP / OPI</div>
                            <div style="font-size: 12px; color: #5C5C5C;">Morphine / Opiate (Heroin/Putaw)</div>
                        </div>
                        <select name="mop_opi" class="form-control" required>
                            <option value="negatif"
                                {{ old('mop_opi', $suket->mop_opi ?? '') == 'negatif' ? 'selected' : '' }}>Negatif (-)
                            </option>
                            <option value="positif"
                                {{ old('mop_opi', $suket->mop_opi ?? '') == 'positif' ? 'selected' : '' }}>Positif (+)
                            </option>
                        </select>
                    </div>

                    {{-- 6 Parameter Tambahan --}}
                    @if ($parameter === '6')
                        <div
                            style="display: grid; grid-template-columns: 2fr 1fr; align-items: center; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #F0F0F0;">
                            <div>
                                <div style="font-weight: 600; font-size: 14px;">BZO</div>
                                <div style="font-size: 12px; color: #5C5C5C;">Benzodiazepine (Obat Penenang)</div>
                            </div>
                            <select name="bzo" class="form-control" required>
                                <option value="negatif"
                                    {{ old('bzo', $suket->bzo ?? '') == 'negatif' ? 'selected' : '' }}>Negatif (-)
                                </option>
                                <option value="positif"
                                    {{ old('bzo', $suket->bzo ?? '') == 'positif' ? 'selected' : '' }}>Positif (+)
                                </option>
                            </select>
                        </div>

                        <div
                            style="display: grid; grid-template-columns: 2fr 1fr; align-items: center; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #F0F0F0;">
                            <div>
                                <div style="font-weight: 600; font-size: 14px;">COC</div>
                                <div style="font-size: 12px; color: #5C5C5C;">Cocaine (Kokain)</div>
                            </div>
                            <select name="coc" class="form-control" required>
                                <option value="negatif"
                                    {{ old('coc', $suket->coc ?? '') == 'negatif' ? 'selected' : '' }}>Negatif (-)
                                </option>
                                <option value="positif"
                                    {{ old('coc', $suket->coc ?? '') == 'positif' ? 'selected' : '' }}>Positif (+)
                                </option>
                            </select>
                        </div>

                        <div
                            style="display: grid; grid-template-columns: 2fr 1fr; align-items: center; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #F0F0F0;">
                            <div>
                                <div style="font-weight: 600; font-size: 14px;">BAR / MDMA</div>
                                <div style="font-size: 12px; color: #5C5C5C;">Barbiturat / Ekstasi</div>
                            </div>
                            <select name="bar_mdma" class="form-control" required>
                                <option value="negatif"
                                    {{ old('bar_mdma', $suket->bar_mdma ?? '') == 'negatif' ? 'selected' : '' }}>
                                    Negatif (-)</option>
                                <option value="positif"
                                    {{ old('bar_mdma', $suket->bar_mdma ?? '') == 'positif' ? 'selected' : '' }}>
                                    Positif (+)</option>
                            </select>
                        </div>
                    @endif
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="status_hasil">Kesimpulan Pemeriksaan</label>
                    <select id="status_hasil" name="status_hasil"
                        class="form-control @error('status_hasil') is-invalid @enderror" required>
                        <option value="">-- Pilih Kesimpulan --</option>
                        <option value="bebas_napza"
                            {{ old('status_hasil', $suket->status_hasil ?? '') == 'bebas_napza' ? 'selected' : '' }}>
                            TIDAK TERDETEKSI (BEBAS NAPZA)</option>
                        <option value="terdeteksi_napza"
                            {{ old('status_hasil', $suket->status_hasil ?? '') == 'terdeteksi_napza' ? 'selected' : '' }}>
                            TERDETEKSI NAPZA</option>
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
                        Simpan Hasil Lab
                    </button>
                </div>
            </form>

            @include('admin.partials.dokumen-hasil', ['pendaftaran' => $pendaftaran, 'suket' => $suket])
        </div>
    </div>

</x-admin-layout>
