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
            ->whereDate('tanggal_pembelian', $today)
            ->sum('total_pembelian');

        $penjualanHariIni = Penjualan::where('id_sekolah', $idSekolah)
            ->whereDate('tanggal_penjualan', $today)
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
        // RANGE 7 HARI FIX
        // =====================
        $startDate = Carbon::now()->subDays(6)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // =====================
        // AMBIL DATA PENJUALAN
        // =====================
        $penjualanRaw = DB::table('tb_penjualan')
            ->selectRaw('DATE(tanggal_penjualan) as tanggal, SUM(total_faktur) as total')
            ->where('id_sekolah', $idSekolah)
            ->whereBetween('tanggal_penjualan', [$startDate, $endDate])
            ->groupByRaw('DATE(tanggal_penjualan)')
            ->get()
            ->keyBy('tanggal');

        // =====================
        // AMBIL DATA PEMBELIAN
        // =====================
        $pembelianRaw = DB::table('tb_pembelian')
            ->selectRaw('DATE(tanggal_pembelian) as tanggal, SUM(total_pembelian) as total')
            ->where('id_sekolah', $idSekolah)
            ->whereBetween('tanggal_pembelian', [$startDate, $endDate])
            ->groupByRaw('DATE(tanggal_pembelian)')
            ->get()
            ->keyBy('tanggal');

        // =====================
        // GENERATE 7 HARI (PASTI MUNCUL SEMUA)
        // =====================
        $labels = [];
        $dataPenjualan = [];
        $dataPembelian = [];

        for ($i = 0; $i < 7; $i++) {

            $tanggal = Carbon::now()->subDays(6 - $i)->format('Y-m-d');

            $labels[] = $tanggal;

            $dataPenjualan[] = $penjualanRaw[$tanggal]->total ?? 0;
            $dataPembelian[] = $pembelianRaw[$tanggal]->total ?? 0;
        }

        return view('admin.dashboard', compact(
            'totalBarang',
            'stokHabis',
            'pembelianHariIni',
            'penjualanHariIni',
            'pembelianTerbaru',
            'penjualanTerbaru',
            'labels',
            'dataPenjualan',
            'dataPembelian'
        ));
    }
}
