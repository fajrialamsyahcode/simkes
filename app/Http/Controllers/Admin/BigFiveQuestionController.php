<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BigFiveQuestion;
use Illuminate\Http\Request;

class BigFiveQuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = BigFiveQuestion::query();

        // Pencarian berdasarkan pernyataan
        if ($request->filled('keyword')) {
            $keyword = '%' . strtolower($request->keyword) . '%';
            $query->whereRaw('LOWER(pernyataan) LIKE ?', [$keyword]);
        }

        // Filter dimensi
        if ($request->filled('dimensi') && $request->dimensi !== 'semua') {
            $query->where('dimensi', $request->dimensi);
        }

        $questions = $query->orderBy('nomor')->paginate(20)->withQueryString();

        return view('admin.psikotes.soal.index', compact('questions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor'      => 'required|integer|unique:big_five_questions,nomor',
            'pernyataan' => 'required|string',
            'dimensi'    => 'required|string|in:Extraversion,Agreeableness,Conscientiousness,Neuroticism,Openness',
            'is_reverse' => 'boolean',
            'is_active'  => 'boolean',
        ]);

        $validated['is_reverse'] = $request->has('is_reverse');
        $validated['is_active']  = $request->has('is_active');

        BigFiveQuestion::create($validated);

        return back()->with('success', 'Soal berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BigFiveQuestion $soal_psikote)
    {
        $validated = $request->validate([
            'nomor'      => 'required|integer|unique:big_five_questions,nomor,' . $soal_psikote->id,
            'pernyataan' => 'required|string',
            'dimensi'    => 'required|string|in:Extraversion,Agreeableness,Conscientiousness,Neuroticism,Openness',
            'is_reverse' => 'boolean',
            'is_active'  => 'boolean',
        ]);

        $validated['is_reverse'] = $request->has('is_reverse');
        $validated['is_active']  = $request->has('is_active');

        $soal_psikote->update($validated);

        return back()->with('success', 'Soal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BigFiveQuestion $soal_psikote)
    {
        $soal_psikote->delete();
        return back()->with('success', 'Soal berhasil dihapus.');
    }
}
