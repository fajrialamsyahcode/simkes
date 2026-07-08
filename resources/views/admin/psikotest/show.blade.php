<x-admin-layout title="Detail Hasil Psikotes"
    subtitle="Hasil tes kepribadian Big Five atas nama {{ $pendaftaran->nama_lengkap }}">

    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('admin.psikotest.index') }}"
            style="display: inline-flex; align-items: center; gap: 0.5rem; color: #4F46E5; text-decoration: none; font-size: 14px; font-weight: 600;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M5 12l14 0" />
                <path d="M5 12l6 6" />
                <path d="M5 12l6 -6" />
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    @php $result = $pendaftaran->bigFiveResult; @endphp

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; align-items: start;">

        {{-- Info Peserta --}}
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1.5rem;">
            <h3
                style="font-size: 16px; font-weight: 700; color: #1A1A1A; margin: 0 0 1.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid #F0F0F0;">
                Informasi Peserta</h3>

            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <div style="font-size: 12px; color: #5C5C5C; margin-bottom: 4px;">Nama Lengkap</div>
                    <div style="font-weight: 600; color: #1A1A1A;">{{ $pendaftaran->nama_lengkap }}</div>
                </div>
                <div>
                    <div style="font-size: 12px; color: #5C5C5C; margin-bottom: 4px;">No. RM</div>
                    <div style="font-weight: 600; color: #1A1A1A;">{{ $pendaftaran->no_rm ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size: 12px; color: #5C5C5C; margin-bottom: 4px;">Tanggal Pengerjaan</div>
                    <div style="font-weight: 600; color: #1A1A1A;">{{ $result->created_at->format('d F Y, H:i') }}</div>
                </div>
            </div>
        </div>

        {{-- Hasil Psikotes --}}
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1.5rem;">
            <h3
                style="font-size: 16px; font-weight: 700; color: #1A1A1A; margin: 0 0 1.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid #F0F0F0;">
                Ringkasan Skor Dimensi</h3>

            <div style="display: grid; gap: 1.25rem;">
                @php
                    $dimensions = [
                        [
                            'label' => 'Extraversion',
                            'score' => $result->extraversion_score,
                            'avg' => $result->extraversion_avg,
                            'level' => $result->extraversion_level,
                        ],
                        [
                            'label' => 'Agreeableness',
                            'score' => $result->agreeableness_score,
                            'avg' => $result->agreeableness_avg,
                            'level' => $result->agreeableness_level,
                        ],
                        [
                            'label' => 'Conscientiousness',
                            'score' => $result->conscientiousness_score,
                            'avg' => $result->conscientiousness_avg,
                            'level' => $result->conscientiousness_level,
                        ],
                        [
                            'label' => 'Neuroticism',
                            'score' => $result->neuroticism_score,
                            'avg' => $result->neuroticism_avg,
                            'level' => $result->neuroticism_level,
                        ],
                        [
                            'label' => 'Openness',
                            'score' => $result->openness_score,
                            'avg' => $result->openness_avg,
                            'level' => $result->openness_level,
                        ],
                    ];
                @endphp

                @foreach ($dimensions as $dim)
                    <div
                        style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px dashed #E5E7EB; padding-bottom: 1rem;">
                        <div style="width: 150px;">
                            <div style="font-weight: 600; color: #374151; font-size: 14px;">{{ $dim['label'] }}</div>
                        </div>

                        <div style="flex: 1; margin: 0 1.5rem;">
                            @php
                                $percent = ($dim['avg'] / 5) * 100;
                                $colorLevel = match ($dim['level']) {
                                    'Tinggi' => '#10B981',
                                    'Sedang' => '#F59E0B',
                                    'Rendah' => '#EF4444',
                                    default => '#6B7280',
                                };
                            @endphp
                            <div
                                style="display: flex; justify-content: space-between; font-size: 12px; color: #6B7280; margin-bottom: 4px;">
                                <span>1</span>
                                <span>Rata-rata: {{ $dim['avg'] }}</span>
                                <span>5</span>
                            </div>
                            <div style="height: 8px; background: #F3F4F6; border-radius: 4px; overflow: hidden;">
                                <div
                                    style="height: 100%; width: {{ $percent }}%; background: {{ $colorLevel }}; border-radius: 4px;">
                                </div>
                            </div>
                        </div>

                        <div style="width: 80px; text-align: right;">
                            <span
                                style="font-size: 12px; font-weight: 700; color: {{ $colorLevel }};">{{ $dim['level'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                <a href="{{ route('admin.rohani.create', $pendaftaran->id) }}" class="btn-primary">Kembali ke Input
                    Rohani</a>
            </div>
        </div>

    </div>

</x-admin-layout>
