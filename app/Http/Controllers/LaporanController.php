<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Show revenue report based on selling minus purchase price.
     */
    public function pendapatan(Request $request)
    {
        // build base query filtering by school and date/search
        $query = DetailPenjualan::with(['barang', 'penjualan']);

        if (auth()->user()->role?->nama_role === 'admin_sekolah') {
            $sekolah = auth()->user()->id_sekolah;
            $query->whereHas('penjualan', function ($q) use ($sekolah) {
                $q->where('id_sekolah', $sekolah);
            });
        }

        if ($request->from && $request->to) {
            $query->whereHas('penjualan', function ($q) use ($request) {
                $q->whereBetween('tanggal_penjualan', [$request->from, $request->to]);
            });
        }

        if ($request->search) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('nama_barang', 'like', "%{$request->search}%");
            });
        }

        $details = $query->get();

        // group by tanggal penjualan (per day)
        $grouped = $details->groupBy(function ($item) {
            return optional($item->penjualan->tanggal_penjualan)->format('Y-m-d');
        })->map(function ($items, $date) {
            $revenue = $items->sum(function ($item) {
                $sell = $item->harga_jual ?? 0;
                $cost = $item->barang->harga_beli ?? 0;

                return ($sell - $cost) * ($item->jumlah_barang ?? 0);
            });

            return (object) [
                'date' => $date,
                'revenue' => $revenue,
            ];
        });

        $totalRevenue = $grouped->sum('revenue');

        return view('super.laporan.pendapatan', compact('grouped', 'totalRevenue', 'request'));
    }

    /**
     * Generate PDF for revenue report (daily grouping).
     */
    public function pendapatanPdf(Request $request)
    {
        $query = DetailPenjualan::with(['barang', 'penjualan']);

        if (auth()->user()->role?->nama_role === 'admin_sekolah') {
            $sekolah = auth()->user()->id_sekolah;
            $query->whereHas('penjualan', function ($q) use ($sekolah) {
                $q->where('id_sekolah', $sekolah);
            });
        }

        if ($request->from && $request->to) {
            $query->whereHas('penjualan', function ($q) use ($request) {
                $q->whereBetween('tanggal_penjualan', [$request->from, $request->to]);
            });
        }

        if ($request->search) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('nama_barang', 'like', "%{$request->search}%");
            });
        }

        $details = $query->get();

        $grouped = $details->groupBy(function ($item) {
            return optional($item->penjualan->tanggal_penjualan)->format('Y-m-d');
        })->map(function ($items, $date) {
            $revenue = $items->sum(function ($item) {
                $sell = $item->harga_jual ?? 0;
                $cost = $item->barang->harga_beli ?? 0;

                return ($sell - $cost) * ($item->jumlah_barang ?? 0);
            });

            return (object) [
                'date' => $date,
                'revenue' => $revenue,
            ];
        });

        $totalRevenue = $grouped->sum('revenue');

        $pdf = Pdf::loadView('super.laporan.pendapatan_pdf', [
            'grouped' => $grouped,
            'totalRevenue' => $totalRevenue,
            'request' => $request,
        ]);

        return $pdf->download('laporan-pendapatan.pdf');
    }

    /**
     * Display detail revenue for a specific day.
     */
    public function pendapatanDetail(Request $request)
    {
        $date = $request->date;

        $penjualanQuery = \App\Models\Penjualan::with(['pelanggan', 'detailPenjualans.barang'])
            ->when(auth()->user()->role?->nama_role === 'admin_sekolah', function ($q) {
                $q->where('id_sekolah', auth()->user()->id_sekolah);
            })
            ->whereDate('tanggal_penjualan', $date);

        $penjualans = $penjualanQuery->get();

        // compute gross and net for each penjualan
        $penjualans = $penjualans->map(function ($penjualan) {
            $gross = $penjualan->detailPenjualans->sum(function ($d) {
                return ($d->harga_jual ?? 0) * ($d->jumlah_barang ?? 0);
            });
            $net = $penjualan->detailPenjualans->sum(function ($d) {
                $sell = $d->harga_jual ?? 0;
                $cost = $d->barang->harga_beli ?? 0;

                return ($sell - $cost) * ($d->jumlah_barang ?? 0);
            });
            $penjualan->gross = $gross;
            $penjualan->net = $net;

            return $penjualan;
        });
        $query = DetailPenjualan::with(['barang', 'penjualan']);
        $details = $query->get();
        // group by tanggal penjualan (per day)
        $grouped = $details->groupBy(function ($item) {
            return optional($item->penjualan->tanggal_penjualan)->format('Y-m-d');
        })->map(function ($items, $date) {
            $revenue = $items->sum(function ($item) {
                $sell = $item->harga_jual ?? 0;
                $cost = $item->barang->harga_beli ?? 0;

                return ($sell - $cost) * ($item->jumlah_barang ?? 0);
            });

            return (object) [
                'date' => $date,
                'revenue' => $revenue,
            ];
        });

        $totalRevenue = $grouped->sum('revenue');

        return view('super.laporan.pendapatan_detail', compact('penjualans', 'date', 'totalRevenue'));
    }

    /**
     * PDF for detail revenue of a specific day.
     */
    public function pendapatanDetailPdf(Request $request)
    {
        $date = $request->date;

        $penjualanQuery = \App\Models\Penjualan::with(['pelanggan', 'detailPenjualans.barang'])
            ->when(auth()->user()->role?->nama_role === 'admin_sekolah', function ($q) {
                $q->where('id_sekolah', auth()->user()->id_sekolah);
            })
            ->whereDate('tanggal_penjualan', $date);

        $penjualans = $penjualanQuery->get();

        $penjualans = $penjualans->map(function ($penjualan) {
            $gross = $penjualan->detailPenjualans->sum(function ($d) {
                return ($d->harga_jual ?? 0) * ($d->jumlah_barang ?? 0);
            });
            $net = $penjualan->detailPenjualans->sum(function ($d) {
                $sell = $d->harga_jual ?? 0;
                $cost = $d->barang->harga_beli ?? 0;

                return ($sell - $cost) * ($d->jumlah_barang ?? 0);
            });
            $penjualan->gross = $gross;
            $penjualan->net = $net;

            return $penjualan;
        });

        $pdf = Pdf::loadView('super.laporan.pendapatan_detail_pdf', [
            'penjualans' => $penjualans,
            'date' => $date,
        ]);

        return $pdf->download("laporan-pendapatan-detail-{$date}.pdf");
    }
}
