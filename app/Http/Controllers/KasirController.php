<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $id_sekolah = auth()->user()->id_sekolah;
        $barangs = Barang::where('id_sekolah', $id_sekolah)
            ->where('is_delete', 0)
            ->get();
        $pelanggans = Pelanggan::whereHas('kelompokPelanggan', function ($query) use ($id_sekolah) {
            $query->where('id_sekolah', $id_sekolah)
                ->where('is_delete', 0);
        })->where('is_delete', 0)
            ->get();

        return view('kasir.index', compact('id_sekolah', 'barangs', 'pelanggans'));
    }

    public function invoice($id)
    {
        $penjualan = \App\Models\Penjualan::with(['detailPenjualans.barang', 'pelanggan', 'user'])
            ->where('id_penjualan', $id)
            ->where('id_sekolah', auth()->user()->id_sekolah)
            ->first();

        return view('kasir.invoice', compact('penjualan'));
    }

    public function report(Request $request)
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

        return view('kasir.report', compact('penjualans', 'totalPendapatan'));
    }

    public function download(Request $request)
    {
        $query = Penjualan::with('pelanggan');

        // FILTER SAMA PERSIS DENGAN INDEX
        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [
                $request->from.' 00:00:00',
                $request->to.' 23:59:59',
            ]);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('id_penjualan', 'like', "%{$request->search}%")
                    ->orWhereHas('pelanggan', function ($p) use ($request) {
                        $p->where('nama_pelanggan', 'like', "%{$request->search}%");
                    });
            });
        }

        $penjualans = $query->orderBy('created_at', 'desc')->get();
        $totalPendapatan = $penjualans->sum('total_faktur');

        $pdf = Pdf::loadView('kasir.laporan', [
            'penjualans' => $penjualans,
            'totalPendapatan' => $totalPendapatan,
            'request' => $request,
        ]);

        return $pdf->download('laporan-transaksi.pdf');
    }

    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $barang = \App\Models\Barang::where('id_sekolah', auth()->user()->id_sekolah)
            ->where(function ($q) use ($keyword) {
                $q->where('nama_barang', 'like', "%$keyword%")
                    ->orWhere('barcode', $keyword);
            })
            ->where('is_delete', 0)
            ->where('id_sekolah', auth()->user()->id_sekolah)
            ->first();

        if (! $barang) {
            return response()->json(null);
        }

        return response()->json($barang);
    }

    public function store(Request $request)
    {

        $request->validate([
            'items' => 'required|array',
            'total' => 'required|numeric',
            'bayar' => 'required|numeric',
            'id_pelanggan' => 'nullable|exists:tb_pelanggan,id_pelanggan',
            'jenis_transaksi' => 'required|in:tunai,kredit',
            'cara_bayar' => 'required|in:cash,transfer,qris',

        ]);

        if ($request->bayar < $request->total) {
            return response()->json([
                'status' => false,
                'message' => 'Uang tidak cukup',
            ]);
        }

        DB::beginTransaction();

        try {

            // 1️⃣ Insert ke tb_penjualan
            $idPenjualan = DB::table('tb_penjualan')->insertGetId([
                'id_sekolah' => auth()->user()->id_sekolah,
                'id_user' => auth()->id(),
                'id_pelanggan' => $request->id_pelanggan ?: null,
                'total_faktur' => $request->total,
                'total_bayar' => $request->bayar,
                'kembalian' => $request->bayar - $request->total,
                'status_pembayaran' => 'selesai',
                'jenis_transaksi' => $request->jenis_transaksi,
                'cara_bayar' => $request->cara_bayar,
                'tanggal_penjualan' => now(),
                'created_by' => auth()->id(),
                'is_delete' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2️⃣ Loop Detail
            foreach ($request->items as $item) {

                // Lock stok supaya tidak minus
                $barang = DB::table('tb_barang')
                    ->where('id_barang', $item['id'])
                    ->lockForUpdate()
                    ->first();

                if (! $barang) {
                    throw new \Exception('Barang tidak ditemukan');
                }

                if ($barang->stok < $item['qty']) {
                    throw new \Exception('Stok tidak cukup untuk '.$barang->nama_barang);
                }

                // determine discount percent from master barang
                $hargaJual = $barang->harga_jual;
                $diskon = 0;
                if (!empty($barang->diskon)) {
                    $diskon = floatval(str_replace('%', '', $barang->diskon));
                }
                // price after discount
                $hargaSetelah = $hargaJual;
                if ($diskon > 0) {
                    $hargaSetelah = round($hargaJual * (1 - $diskon / 100), 2);
                }

                $subtotal = $item['qty'] * $hargaSetelah;

                // Insert detail
                DB::table('tb_detail_penjualan')->insert([
                    'id_penjualan' => $idPenjualan,
                    'id_barang' => $item['id'],
                    'jumlah_barang' => $item['qty'],
                    'harga_beli' => 0,
                    'harga_jual' => $hargaSetelah,
                    'diskon_tipe' => $diskon > 0 ? 'persen' : 'nominal',
                    'diskon_nilai' => $diskon,
                    'diskon_nominal' => $diskon > 0 ? round($hargaJual * ($diskon / 100) * $item['qty'], 2) : 0,
                    'subtotal' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Kurangi stok
                DB::table('tb_barang')
                    ->where('id_barang', $item['id'])
                    ->decrement('stok', $item['qty']);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Transaksi berhasil',
                'kembalian' => $request->bayar - $request->total,
                'id_penjualan' => $idPenjualan,
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
