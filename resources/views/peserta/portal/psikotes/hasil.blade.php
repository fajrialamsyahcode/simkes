<x-app-layout title="Hasil Psikotes Kepribadian - SIMKES">
    <div style="background: #F8FAFC; min-height: 100vh; padding: 2rem 1rem;">
        <div class="container" style="max-width: 800px; margin: 0 auto;">

            <div style="margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between;">
                <a href="{{ route('peserta.dashboard') }}"
                    style="color: #64748B; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M9 14l-4 -4l4 -4" />
                        <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>

            <div
                style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden;">
                <div
                    style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); padding: 2rem; color: white;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                            <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                            <path d="M9 14l2 2l4 -4" />
                        </svg>
                        <h1 style="font-size: 24px; font-weight: 800; margin: 0; letter-spacing: -0.5px;">Hasil Psikotes
                            Kepribadian</h1>
                    </div>
                    <p style="color: rgba(255,255,255,0.9); margin: 0; font-size: 14px;">Berikut adalah ringkasan hasil
                        psikotes kepribadian Big Five Anda.</p>
                </div>

                <div style="padding: 2rem;">
                    <div style="background: #F1F5F9; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                            <div>
                                <p
                                    style="font-size: 12px; color: #64748B; margin: 0 0 4px; font-weight: 600; text-transform: uppercase;">
                                    Nama Peserta</p>
                                <p style="font-size: 15px; color: #1E293B; margin: 0; font-weight: 700;">
                                    {{ $pendaftaran->nama_lengkap }}</p>
                            </div>
                            <div>
                                <p
                                    style="font-size: 12px; color: #64748B; margin: 0 0 4px; font-weight: 600; text-transform: uppercase;">
                                    Nomor RM</p>
                                <p style="font-size: 15px; color: #1E293B; margin: 0; font-weight: 700;">
                                    {{ $pendaftaran->no_rm ?? '-' }}</p>
                            </div>
                            <div>
                                <p
                                    style="font-size: 12px; color: #64748B; margin: 0 0 4px; font-weight: 600; text-transform: uppercase;">
                                    Tanggal Tes</p>
                                <p style="font-size: 15px; color: #1E293B; margin: 0; font-weight: 700;">
                                    {{ $result->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <h3
                        style="font-size: 18px; font-weight: 700; color: #1E293B; margin: 0 0 1.5rem; border-bottom: 2px solid #E2E8F0; padding-bottom: 0.5rem;">
                        Profil Big Five Anda</h3>

                    <div style="display: grid; gap: 1.5rem;">
                        @php
                            $dimensions = [
                                [
                                    'label' => 'Extraversion (Ekstraversi)',
                                    'score' => $result->extraversion_score,
                                    'avg' => $result->extraversion_avg,
                                    'level' => $result->extraversion_level,
                                    'desc' =>
                                        'Menunjukkan tingkat keaktifan sosial, energi, antusiasme, dan kenyamanan saat berinteraksi dengan orang lain.',
                                ],
                                [
                                    'label' => 'Agreeableness (Kesetujuan)',
                                    'score' => $result->agreeableness_score,
                                    'avg' => $result->agreeableness_avg,
                                    'level' => $result->agreeableness_level,
                                    'desc' =>
                                        'Menunjukkan tingkat empati, kepercayaan, kerjasama, dan kebaikan hati terhadap orang lain.',
                                ],
                                [
                                    'label' => 'Conscientiousness (Ketelitian)',
                                    'score' => $result->conscientiousness_score,
                                    'avg' => $result->conscientiousness_avg,
                                    'level' => $result->conscientiousness_level,
                                    'desc' =>
                                        'Menunjukkan tingkat kedisiplinan, keteraturan, keandalan, dan fokus pada pencapaian tujuan.',
                                ],
                                [
                                    'label' => 'Neuroticism (Neurotisisme)',
                                    'score' => $result->neuroticism_score,
                                    'avg' => $result->neuroticism_avg,
                                    'level' => $result->neuroticism_level,
                                    'desc' =>
                                        'Menunjukkan tingkat stabilitas emosi dan kecenderungan untuk merasakan emosi negatif seperti kecemasan atau stres.',
                                ],
                                [
                                    'label' => 'Openness (Keterbukaan)',
                                    'score' => $result->openness_score,
                                    'avg' => $result->openness_avg,
                                    'level' => $result->openness_level,
                                    'desc' =>
                                        'Menunjukkan tingkat kreativitas, rasa ingin tahu, apresiasi terhadap seni, dan keterbukaan pada pengalaman baru.',
                                ],
                            ];
                        @endphp

                        @foreach ($dimensions as $dim)
                            <div
                                style="border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                                <div
                                    style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
                                    <div>
                                        <h4 style="font-size: 16px; font-weight: 700; color: #334155; margin: 0 0 4px;">
                                            {{ $dim['label'] }}</h4>
                                        <p
                                            style="font-size: 13px; color: #64748B; margin: 0; max-width: 500px; line-height: 1.5;">
                                            {{ $dim['desc'] }}</p>
                                    </div>
                                    <div style="text-align: right; min-width: 120px;">
                                        <div style="font-size: 24px; font-weight: 800; color: #4F46E5; line-height: 1;">
                                            {{ $dim['avg'] }}</div>
                                        <div style="font-size: 12px; color: #94A3B8; margin-top: 4px;">Rata-rata</div>
                                    </div>
                                </div>

                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    @php
                                        $bgLevel = match ($dim['level']) {
                                            'Tinggi' => '#D1FAE5',
                                            'Sedang' => '#FEF3C7',
                                            'Rendah' => '#FEE2E2',
                                            default => '#E2E8F0',
                                        };
                                        $colorLevel = match ($dim['level']) {
                                            'Tinggi' => '#047857',
                                            'Sedang' => '#D97706',
                                            'Rendah' => '#B91C1C',
                                            default => '#475569',
                                        };
                                        $percent = ($dim['avg'] / 5) * 100;
                                    @endphp
                                    <div
                                        style="flex: 1; height: 8px; background: #E2E8F0; border-radius: 4px; overflow: hidden;">
                                        <div
                                            style="width: {{ $percent }}%; height: 100%; background: {{ $colorLevel }}; border-radius: 4px;">
                                        </div>
                                    </div>
                                    <div
                                        style="background: {{ $bgLevel }}; color: {{ $colorLevel }}; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; min-width: 80px; text-align: center;">
                                        {{ $dim['level'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div
                        style="margin-top: 2rem; padding: 1.5rem; background: #FFFBEB; border-left: 4px solid #F59E0B; border-radius: 8px;">
                        <p style="margin: 0; font-size: 14px; color: #92400E; line-height: 1.5;">
                            <strong>Catatan:</strong>
                            Hasil ini merupakan profil kepribadian Anda berdasarkan tes yang telah Anda ikuti. Surat
                            Keterangan Kesehatan Jiwa telah diterbitkan secara otomatis dan dapat Anda unduh di bawah
                            ini.
                        </p>
                    </div>

                    <div style="margin-top: 2rem; text-align: center;">
                        <a href="{{ route('peserta.download-hasil', ['pendaftaran_id' => $pendaftaran->id]) }}"
                            style="display: inline-block; background: #4F46E5; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                style="display: inline-block; vertical-align: middle; margin-right: 8px; margin-top: -2px;">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                <path d="M7 11l5 5l5 -5" />
                                <path d="M12 4l0 12" />
                            </svg>
                            Download Surat Keterangan PDF
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
