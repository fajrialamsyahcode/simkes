<x-admin-layout>
    <x-slot name="title">Detail Laporan</x-slot>
    <x-slot name="subtitle">Pendaftaran #{{ $pendaftaran->kode_antrean }}</x-slot>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.laporan.index') }}" class="btn-secondary" style="padding: 8px 16px;">
            &larr; Kembali ke Laporan
        </a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">

        {{-- Card Biodata --}}
        <div class="card">
            <h3
                style="font-size: 16px; margin-top: 0; margin-bottom: 15px; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                Data Pasien</h3>
            <div style="display: flex; flex-direction: column; gap: 10px; font-size: 14px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Nama Lengkap</span>
                    <strong style="text-align: right;">{{ $pendaftaran->nama_lengkap }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">No. RM</span>
                    <strong style="text-align: right;">{{ $pendaftaran->no_rm }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Tempat, Tgl Lahir</span>
                    <strong style="text-align: right;">{{ $pendaftaran->tempat_lahir }},
                        {{ $pendaftaran->tanggal_lahir?->format('d M Y') }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Jenis Kelamin</span>
                    <strong style="text-align: right;">{{ $pendaftaran->jenis_kelamin_label }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Nomor HP / WA</span>
                    <strong style="text-align: right;">{{ $pendaftaran->no_hp }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Alamat Lengkap</span>
                    <strong style="text-align: right;">{{ $pendaftaran->alamat }}, {{ $pendaftaran->kelurahan }},
                        {{ $pendaftaran->kecamatan }}, {{ $pendaftaran->kabupaten_kota }}</strong>
                </div>
            </div>
        </div>

        {{-- Card Layanan --}}
        <div class="card">
            <h3
                style="font-size: 16px; margin-top: 0; margin-bottom: 15px; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                Layanan & Administrasi</h3>
            <div style="display: flex; flex-direction: column; gap: 10px; font-size: 14px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Kode Antrean</span>
                    <strong style="text-align: right;">{{ $pendaftaran->kode_antrean }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Jenis Layanan</span>
                    <strong style="text-align: right;">{{ $pendaftaran->label_layanan }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Tgl Pemeriksaan</span>
                    <strong
                        style="text-align: right;">{{ $pendaftaran->tanggal_pemeriksaan?->format('d M Y') }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Keperluan</span>
                    <strong style="text-align: right;">{{ $pendaftaran->keperluan }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Status Pembayaran</span>
                    <strong
                        style="text-align: right; color: {{ $pendaftaran->status_bayar ? '#059669' : '#D97706' }};">{{ $pendaftaran->status_bayar ? 'Terverifikasi' : 'Menunggu / Belum' }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #6B7280;">Alur Proses</span>
                    <strong style="text-align: right;">{{ $pendaftaran->label_status }}</strong>
                </div>
            </div>
        </div>

        {{-- Card Hasil Pemeriksaan --}}
        <div class="card" style="grid-column: 1 / -1;">
            <h3
                style="font-size: 16px; margin-top: 0; margin-bottom: 15px; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                Hasil Pemeriksaan</h3>

            @if (!$suket)
                <div
                    style="padding: 15px; background: #F3F4F6; color: #6B7280; text-align: center; border-radius: 8px;">
                    Belum ada data hasil pemeriksaan (masih menunggu).
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                    {{-- Kondisi Jasmani --}}
                    @if ($pendaftaran->jenis_layanan === 'sehat_jasmani' && $pendaftaran->suketSehat)
                        <div style="background: #F9FAFB; padding: 15px; border-radius: 8px; border: 1px solid #E5E7EB;">
                            <h4 style="margin: 0 0 10px; font-size: 14px;">Vital Sign</h4>
                            <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #374151;">
                                <li><strong>Tensi:</strong> {{ $pendaftaran->suketSehat->tekanan_darah }}</li>
                                <li><strong>Nadi:</strong> {{ $pendaftaran->suketSehat->nadi }}</li>
                                <li><strong>Suhu:</strong> {{ $pendaftaran->suketSehat->suhu }}</li>
                                <li><strong>TB/BB:</strong> {{ $pendaftaran->suketSehat->tinggi_badan }} cm /
                                    {{ $pendaftaran->suketSehat->berat_badan }} kg</li>
                            </ul>
                        </div>
                    @endif

                    {{-- Kondisi Narkoba --}}
                    @if ($pendaftaran->jenis_layanan === 'bebas_napza' && $pendaftaran->suketNarkoba)
                        <div style="background: #F9FAFB; padding: 15px; border-radius: 8px; border: 1px solid #E5E7EB;">
                            <h4 style="margin: 0 0 10px; font-size: 14px;">Uji Narkotika
                                ({{ $pendaftaran->suketNarkoba->parameter }} Parameter)</h4>
                            <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #374151;">
                                <li><strong>AMP/MET:</strong> {{ strtoupper($pendaftaran->suketNarkoba->amp_met) }}
                                </li>
                                <li><strong>THC:</strong> {{ strtoupper($pendaftaran->suketNarkoba->thc) }}</li>
                                <li><strong>MOP/OPI:</strong> {{ strtoupper($pendaftaran->suketNarkoba->mop_opi) }}
                                </li>
                                @if ($pendaftaran->suketNarkoba->parameter === '6')
                                    <li><strong>BZO:</strong> {{ strtoupper($pendaftaran->suketNarkoba->bzo) }}</li>
                                    <li><strong>COC:</strong> {{ strtoupper($pendaftaran->suketNarkoba->coc) }}</li>
                                    <li><strong>BAR/MDMA:</strong>
                                        {{ strtoupper($pendaftaran->suketNarkoba->bar_mdma) }}</li>
                                @endif
                            </ul>
                        </div>
                    @endif

                    {{-- Kondisi Rohani & Big Five --}}
                    @if ($pendaftaran->jenis_layanan === 'sehat_rohani')
                        @if ($pendaftaran->suketRohani)
                            <div
                                style="background: #F9FAFB; padding: 15px; border-radius: 8px; border: 1px solid #E5E7EB;">
                                <h4 style="margin: 0 0 10px; font-size: 14px;">Psikiatrik</h4>
                                <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #374151;">
                                    <li><strong>Psikopatologi:</strong> {{ $pendaftaran->suketRohani->psikopatologi }}
                                    </li>
                                    <li><strong>Kepribadian:</strong> {{ $pendaftaran->suketRohani->kepribadian }}</li>
                                    <li><strong>Kecerdasan:</strong> {{ $pendaftaran->suketRohani->kecerdasan }}</li>
                                    <li><strong>Fungsi Eksekutif:</strong>
                                        {{ $pendaftaran->suketRohani->fungsi_eksekutif }}</li>
                                </ul>
                            </div>
                        @endif

                        @if ($pendaftaran->bigFiveResult)
                            <div
                                style="background: #F9FAFB; padding: 15px; border-radius: 8px; border: 1px solid #E5E7EB;">
                                <h4 style="margin: 0 0 10px; font-size: 14px;">Psikometrik (Big Five BFI-44)</h4>
                                <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #374151;">
                                    <li><strong>Extraversion:</strong>
                                        {{ $pendaftaran->bigFiveResult->extraversion_avg }}
                                        ({{ $pendaftaran->bigFiveResult->extraversion_level }})</li>
                                    <li><strong>Agreeableness:</strong>
                                        {{ $pendaftaran->bigFiveResult->agreeableness_avg }}
                                        ({{ $pendaftaran->bigFiveResult->agreeableness_level }})</li>
                                    <li><strong>Conscientiousness:</strong>
                                        {{ $pendaftaran->bigFiveResult->conscientiousness_avg }}
                                        ({{ $pendaftaran->bigFiveResult->conscientiousness_level }})</li>
                                    <li><strong>Neuroticism:</strong>
                                        {{ $pendaftaran->bigFiveResult->neuroticism_avg }}
                                        ({{ $pendaftaran->bigFiveResult->neuroticism_level }})</li>
                                    <li><strong>Openness:</strong> {{ $pendaftaran->bigFiveResult->openness_avg }}
                                        ({{ $pendaftaran->bigFiveResult->openness_level }})</li>
                                </ul>
                            </div>
                        @endif
                    @endif
                </div>
            @endif
        </div>

        {{-- Card Status Dokumen --}}
        <div class="card" style="grid-column: 1 / -1;">
            <h3
                style="font-size: 16px; margin-top: 0; margin-bottom: 15px; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                Status Dokumen PDF</h3>

            @if ($suket && $suket->file_surat)
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="{{ route('admin.dokumen.download', $pendaftaran->id) }}" class="btn-primary"
                        style="text-decoration: none;">Download Dokumen</a>

                    @if ($suket->token_verifikasi)
                        <a href="{{ route('surat.verifikasi', $suket->token_verifikasi) }}" target="_blank"
                            class="btn-secondary" style="text-decoration: none;">
                            Cek Verifikasi Publik &nearr;
                        </a>
                    @endif
                </div>
            @else
                <div
                    style="padding: 15px; background: #FFFAE0; color: #7A5800; border: 1px solid #F5C800; text-align: center; border-radius: 8px;">
                    Dokumen hasil PDF belum tersedia atau belum di-generate.
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
