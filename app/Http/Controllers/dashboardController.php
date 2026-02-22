<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Sekolah;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSekolah = Sekolah::count();
        $totalUser = User::count();
        $totalBarang = Barang::count();

        // Grafik: jumlah user per bulan (6 bulan terakhir)
        $grafikUser = User::select(
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('COUNT(*) as total')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Aktivitas terbaru
        $userTerbaru = User::latest()->take(5)->get();
        $sekolahTerbaru = Sekolah::latest()->take(5)->get();

        return view('super.dashboard', compact(
            'totalSekolah',
            'totalUser',
            'totalBarang',
            'grafikUser',
            'userTerbaru',
            'sekolahTerbaru'
        ));
    }
}
