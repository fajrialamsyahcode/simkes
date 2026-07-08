<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class HasilPsikotesController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::where('jenis_layanan', 'sehat_rohani')
            ->where('status_bayar', true);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_rm', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        $pendaftarans = $query->latest()->paginate(15);

        return view('admin.psikotest.index', compact('pendaftarans'));
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['bigFiveResult', 'bigFiveAnswers.question'])
            ->where('jenis_layanan', 'sehat_rohani')
            ->findOrFail($id);

        return view('admin.psikotest.show', compact('pendaftaran'));
    }
}
