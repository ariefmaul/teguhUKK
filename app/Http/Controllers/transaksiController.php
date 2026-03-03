<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class transaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Penjualan::with('pelanggan');

        // FILTER TANGGAL
        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [
                $request->from.' 00:00:00',
                $request->to.' 23:59:59',
            ]);
        }

        // PENCARIAN
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('id_penjualan', 'like', "%{$request->search}%")
                    ->orWhereHas('pelanggan', function ($p) use ($request) {
                        $p->where('nama_pelanggan', 'like', "%{$request->search}%");
                    });
            });
        }

        $penjualans = $query->orderBy('created_at', 'desc')->paginate(10);
        $totalPendapatan = $query->sum('total_faktur');

        return view('super.transaksi.index', compact('penjualans', 'totalPendapatan'));
    }

    public function laporan()
    {
        return view('super.transaksi.laporan');
    }
}
