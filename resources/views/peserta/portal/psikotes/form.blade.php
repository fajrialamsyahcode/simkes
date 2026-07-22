<x-app-layout title="Kuesioner Psikotes Big Five - SIMKES">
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
                    style="background: linear-gradient(135deg, #4F46E5 0%, #3B82F6 100%); padding: 2rem; color: white;">
                    <h1 style="font-size: 24px; font-weight: 800; margin: 0 0 0.5rem; letter-spacing: -0.5px;">Psikotes
                        Kepribadian (Big Five)</h1>
                    <p style="color: rgba(255,255,255,0.8); margin: 0; font-size: 14px;">Silakan jawab pernyataan
                        berikut
                        sesuai dengan diri Anda yang sebenarnya. Tidak ada jawaban benar atau salah.</p>
                </div>

                <div style="padding: 2rem;">
                    @if ($errors->any())
                        <div
                            style="background: #FEF2F2; color: #B91C1C; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #FCA5A5;">
                            <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('peserta.psikotes.store', $pendaftaran->id) }}" method="POST">
                        @csrf

                        <div style="margin-bottom: 2rem;">
                            <p style="font-weight: 600; color: #1E293B; margin-bottom: 1rem;">Keterangan Skala:</p>
                            <ul
                                style="list-style: none; padding: 0; margin: 0; display: flex; flex-wrap: wrap; gap: 1rem; font-size: 14px; color: #475569;">
                                <li><span style="font-weight: bold; color: #3B82F6;">1</span> = Sangat Tidak Setuju</li>
                                <li><span style="font-weight: bold; color: #3B82F6;">2</span> = Tidak Setuju</li>
                                <li><span style="font-weight: bold; color: #3B82F6;">3</span> = Netral</li>
                                <li><span style="font-weight: bold; color: #3B82F6;">4</span> = Setuju</li>
                                <li><span style="font-weight: bold; color: #3B82F6;">5</span> = Sangat Setuju</li>
                            </ul>
                        </div>

                        @foreach ($questions as $index => $q)
                            <div
                                style="border-bottom: 1px solid #E2E8F0; padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
                                <p style="font-weight: 600; color: #1E293B; margin: 0 0 1rem; font-size: 15px;">
                                    <span
                                        style="display: inline-block; width: 24px; height: 24px; background: #EEF2FF; color: #4F46E5; border-radius: 50%; text-align: center; line-height: 24px; font-size: 12px; margin-right: 8px;">{{ $q->nomor }}</span>
                                    {{ $q->pernyataan }}
                                </p>

                                <div
                                    style="display: flex; gap: 1.5rem; flex-wrap: wrap; align-items: center; justify-content: space-between; max-width: 500px; padding-left: 32px;">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <label
                                            style="display: flex; flex-direction: column; align-items: center; gap: 8px; cursor: pointer;">
                                            <input type="radio" name="jawaban[{{ $q->id }}]"
                                                value="{{ $i }}"
                                                {{ old('jawaban.' . $q->id) == $i ? 'checked' : '' }} required
                                                style="width: 20px; height: 20px; accent-color: #4F46E5;">
                                            <span
                                                style="font-size: 14px; font-weight: 600; color: #64748B;">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                        @endforeach

                        <div style="text-align: right; margin-top: 3rem;">
                            <button type="submit" class="btn-primary"
                                style="padding: 12px 32px; font-size: 16px;">Submit
                                Jawaban</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
