<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\SuketNarkoba;
use App\Models\SuketRohani;
use App\Models\SuketSehat;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_pendaftaran' => Pendaftaran::where('status', '!=', 'draft')->count(),
            'menunggu' => Pendaftaran::where('status', 'menunggu')->count(),
            'diperiksa' => Pendaftaran::where('status', 'diperiksa')->count(),
            'selesai' => Pendaftaran::where('status', 'selesai')->count(),
            'suket_sehat' => SuketSehat::count(),
            'suket_rohani' => SuketRohani::count(),
            'narkoba_parameter_3' => SuketNarkoba::where('parameter', '3')->count(),
            'narkoba_parameter_6' => SuketNarkoba::where('parameter', '6')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
