<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Sekolah;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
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

    public function admin()
    {
        $idSekolah = Auth::user()->id_sekolah;
        $today = Carbon::today();

        // =====================
        // INFO CARD
        // =====================
        $totalBarang = Barang::where('id_sekolah', $idSekolah)
            ->where('is_delete', 0)
            ->count();

        $stokHabis = Barang::where('id_sekolah', $idSekolah)
            ->where('stok', '<=', 5)
            ->where('is_delete', 0)
            ->count();

        $pembelianHariIni = Pembelian::where('id_sekolah', $idSekolah)
            ->whereDate('created_at', $today)
            ->sum('total_pembelian');

        $penjualanHariIni = Penjualan::where('id_sekolah', $idSekolah)
            ->whereDate('created_at', $today)
            ->sum('total_faktur');

        // =====================
        // TRANSAKSI TERBARU
        // =====================
        $pembelianTerbaru = Pembelian::where('id_sekolah', $idSekolah)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $penjualanTerbaru = Penjualan::where('id_sekolah', $idSekolah)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // =====================
        // GRAFIK PENJUALAN 7 HARI
        // =====================
        $grafik = Penjualan::select(
            DB::raw('DATE(created_at) as tanggal'),
            DB::raw('SUM(total_faktur) as total')
        )
            ->where('id_sekolah', $idSekolah)
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();
        $grafikTransaksi = DB::table('tb_penjualan')
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total_faktur) as penjualan')
            )
            ->where('id_sekolah', $idSekolah)
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $grafikPembelian = DB::table('tb_pembelian')
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total_pembelian) as pembelian')
            )
            ->where('id_sekolah', $idSekolah)
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'stokHabis',
            'pembelianHariIni',
            'penjualanHariIni',
            'pembelianTerbaru',
            'penjualanTerbaru',
            'grafik',
            'grafikTransaksi',
            'grafikPembelian'
        ));
    }
}
