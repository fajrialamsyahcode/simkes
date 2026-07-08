<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\BigFiveQuestion;
use App\Models\BigFiveAnswer;
use App\Models\BigFiveResult;
use App\Services\BigFiveCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PsikotesController extends Controller
{
    public function index()
    {
        $pesertaId = session('peserta_id');
        if (!$pesertaId) {
            return redirect()->route('peserta.login');
        }

        $pendaftaran = Pendaftaran::findOrFail($pesertaId);

        if ($pendaftaran->jenis_layanan !== 'sehat_rohani') {
            return redirect()->route('peserta.dashboard')->with('error', 'Layanan ini khusus untuk pemeriksaan kesehatan jiwa / psikotes.');
        }

        // Cek jika sudah pernah mengerjakan
        if ($pendaftaran->bigFiveResult) {
            return redirect()->route('peserta.psikotes.hasil');
        }

        $questions = BigFiveQuestion::where('is_active', true)->orderBy('nomor')->get();

        return view('peserta.portal.psikotes.form', compact('pendaftaran', 'questions'));
    }

    public function store(Request $request, BigFiveCalculator $calculator)
    {
        $pesertaId = session('peserta_id');
        if (!$pesertaId) {
            return redirect()->route('peserta.login');
        }

        $pendaftaran = Pendaftaran::findOrFail($pesertaId);

        // Validasi
        $rules = [];
        for ($i = 1; $i <= 44; $i++) {
            $rules['jawaban.' . $i] = 'required|integer|min:1|max:5';
        }
        $request->validate($rules, [
            'jawaban.*.required' => 'Semua 44 pertanyaan wajib dijawab.',
        ]);

        $jawabanInput = $request->input('jawaban'); // format: [question_id => skor]

        // Kita perlu mapping dari ID pertanyaan ke Nomor pertanyaan untuk calculator
        $questions = BigFiveQuestion::whereIn('id', array_keys($jawabanInput))->get();

        $answersForCalculator = [];
        $answersToSave = [];

        foreach ($questions as $q) {
            $skor = (int) $jawabanInput[$q->id];
            $answersForCalculator[$q->nomor] = $skor;

            $answersToSave[] = [
                'pendaftaran_id' => $pendaftaran->id,
                'big_five_question_id' => $q->id,
                'skor' => $skor,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Kalkulasi skor
        $hasil = $calculator->calculate($answersForCalculator);

        DB::transaction(function () use ($pendaftaran, $answersToSave, $hasil) {
            // Hapus jawaban lama jika ada
            BigFiveAnswer::where('pendaftaran_id', $pendaftaran->id)->delete();
            BigFiveResult::where('pendaftaran_id', $pendaftaran->id)->delete();

            // Simpan jawaban baru
            BigFiveAnswer::insert($answersToSave);

            // Simpan hasil
            BigFiveResult::create([
                'pendaftaran_id' => $pendaftaran->id,
                'extraversion_score' => $hasil['E']['score'],
                'extraversion_avg' => $hasil['E']['avg'],
                'extraversion_level' => $hasil['E']['category'],

                'agreeableness_score' => $hasil['A']['score'],
                'agreeableness_avg' => $hasil['A']['avg'],
                'agreeableness_level' => $hasil['A']['category'],

                'conscientiousness_score' => $hasil['C']['score'],
                'conscientiousness_avg' => $hasil['C']['avg'],
                'conscientiousness_level' => $hasil['C']['category'],

                'neuroticism_score' => $hasil['N']['score'],
                'neuroticism_avg' => $hasil['N']['avg'],
                'neuroticism_level' => $hasil['N']['category'],

                'openness_score' => $hasil['O']['score'],
                'openness_avg' => $hasil['O']['avg'],
                'openness_level' => $hasil['O']['category'],
            ]);

            // Ubah status jika belum 'diperiksa' atau 'selesai'
            if (!in_array($pendaftaran->status, ['diperiksa', 'selesai'])) {
                $pendaftaran->update(['status' => 'diperiksa']);
            }
        });

        return redirect()->route('peserta.psikotes.hasil')->with('success', 'Psikotes berhasil diselesaikan.');
    }

    public function hasil()
    {
        $pesertaId = session('peserta_id');
        if (!$pesertaId) {
            return redirect()->route('peserta.login');
        }

        $pendaftaran = Pendaftaran::findOrFail($pesertaId);
        $result = $pendaftaran->bigFiveResult;

        if (!$result) {
            return redirect()->route('peserta.psikotes.form')->with('error', 'Anda belum menyelesaikan psikotes.');
        }

        return view('peserta.portal.psikotes.hasil', compact('pendaftaran', 'result'));
    }
}
