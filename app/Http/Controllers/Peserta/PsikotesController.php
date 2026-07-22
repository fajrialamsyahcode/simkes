<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\BigFiveQuestion;
use App\Models\BigFiveAnswer;
use App\Models\BigFiveResult;
use App\Models\SuketRohani;
use App\Services\BigFiveCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PsikotesController extends Controller
{
    public function index(Pendaftaran $pendaftaran)
    {
        // Pastikan pendaftaran milik user yang login
        if ($pendaftaran->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        if (!in_array($pendaftaran->jenis_layanan, ['sehat_rohani', 'sehat_jiwa'])) {
            return redirect()->route('peserta.dashboard')->with('error', 'Layanan ini khusus untuk pemeriksaan kesehatan jiwa / psikotes.');
        }

        // Auto check migration & seed if tables/data are missing on production
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('big_five_questions') || !\Illuminate\Support\Facades\Schema::hasTable('big_five_results')) {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            }
        } catch (\Throwable $e) {
        }

        // Cek jika tabel sudah ada sebelum menghitung untuk mencegah 500 error
        // (UPDATE TERBARU: Mencegah 500 error jika tabel big_five_questions belum ada di database Hostinger)
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('big_five_questions')) {
                if (BigFiveQuestion::count() === 0) {
                    (new \Database\Seeders\BigFiveQuestionSeeder())->run();
                }
            } else {
                return redirect()->route('peserta.dashboard')->with('error', 'Tabel soal psikotes belum tersedia di database. Hubungi Administrator.');
            }
        } catch (\Throwable $e) {
            // Abaikan jika terjadi error saat mengecek database
        }

        // Cek jika sudah pernah mengerjakan
        if ($pendaftaran->bigFiveResult) {
            return redirect()->route('peserta.psikotes.hasil', $pendaftaran->id);
        }

        $questions = BigFiveQuestion::where('is_active', true)->orderBy('nomor')->get();

        return view('peserta.portal.psikotes.form', compact('pendaftaran', 'questions'));
    }

    public function store(Request $request, BigFiveCalculator $calculator, Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        // Validasi dinamis sesuai ID pertanyaan yang aktif
        $activeQuestions = BigFiveQuestion::where('is_active', true)->get();
        $rules = [];
        foreach ($activeQuestions as $q) {
            $rules['jawaban.' . $q->id] = 'required|integer|min:1|max:5';
        }
        $request->validate($rules, [
            'jawaban.*.required' => 'Semua pertanyaan wajib dijawab.',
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
            // KARENA KITA AUTOMATIS GENERATE PDF, MAKA STATUS LANGSUNG SELESAI
            if ($pendaftaran->status !== 'selesai') {
                $pendaftaran->update(['status' => 'selesai']);
            }

            // AUTO-GENERATE SUKET ROHANI
            $suket = SuketRohani::firstOrNew(['pendaftaran_id' => $pendaftaran->id]);
            if (!$suket->exists) {
                $suket->fill([
                    'no_rm' => $pendaftaran->no_rm,
                    'nama_dokter' => 'dr. Spesialis Kedokteran Jiwa',
                    'psikopatologi' => 'Dalam Batas Normal',
                    'kepribadian' => 'Sesuai hasil profil Big Five',
                    'kecerdasan' => 'Rata-rata',
                    'fungsi_eksekutif' => 'Baik',
                    'status_hasil' => 'sehat_jiwa',
                    'catatan' => 'Diterbitkan otomatis oleh sistem SIMKES berdasarkan hasil Psikotes Kepribadian.',
                ]);
                $suket->token_verifikasi = Str::random(32);
                $suket->save();

                // Generate PDF dan simpan ke Storage
                try {
                    $pdf = Pdf::loadView('pdf.suket-rohani', compact('pendaftaran', 'suket'));
                    
                    // Supaya tidak menumpuk, gunakan nama file yang unik
                    $filename = 'suket_rohani_' . $pendaftaran->id . '_' . time() . '.pdf';
                    Storage::disk('local')->put($filename, $pdf->output());

                    $suket->update(['file_surat' => $filename]);
                } catch (\Throwable $th) {
                    // Jika gagal generate PDF (misal krn permission), abaikan dulu agar tes bisa selesai
                    // Nanti Admin bisa generate ulang
                }
            }
        });

        return redirect()->route('peserta.psikotes.hasil', $pendaftaran->id)->with('success', 'Psikotes berhasil diselesaikan.');
    }

    public function hasil(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        $result = $pendaftaran->bigFiveResult;

        if (!$result) {
            return redirect()->route('peserta.psikotes.form', $pendaftaran->id)->with('error', 'Anda belum menyelesaikan psikotes.');
        }

        return view('peserta.portal.psikotes.hasil', compact('pendaftaran', 'result'));
    }
}
