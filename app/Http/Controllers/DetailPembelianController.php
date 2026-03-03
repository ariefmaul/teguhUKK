<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPembelian;
use App\Models\Pembelian;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DetailPembelianController extends Controller
{
    /**
     * Display list pembelian
     */
    public function index()
    {
        $pembelian = Pembelian::where('id_sekolah', Auth::user()->id_sekolah)
            ->where('is_delete', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pembelian.index', compact('pembelian'));
    }

    /**
     * Show form create pembelian
     */
    public function create()
    {
        $supplier = Supplier::where('id_sekolah', Auth::user()->id_sekolah)
            ->where('is_delete', 0)
            ->get();

        $barang = Barang::where('id_sekolah', Auth::user()->id_sekolah)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->get();

        return view('admin.pembelian.create', compact('supplier', 'barang'));
    }

    /**
     * Store pembelian + detail (LOOPING)
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_supplier' => 'required',
            'tanggal_pembelian' => 'required|date',
            'harga_beli' => 'required|array',
            'jenis_transaksi' => 'required|in:tunai,kredit',
            'cara_bayar' => 'required',
            'barang' => 'required|array',
            'barang.*' => 'required',
            'jumlah.*' => 'required|numeric|min:1',
            'harga_beli.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {

            // =====================
            // 1. SIMPAN HEADER
            // =====================
            $pembelian = Pembelian::create([
                'id_sekolah' => Auth::user()->id_sekolah,
                'id_supplier' => $request->id_supplier,
                'id_user' => Auth::id(),
                'nomor_faktur' => 'PB-'.date('YmdHis'),
                'tanggal_pembelian' => $request->tanggal_pembelian,
                'jenis_transaksi' => $request->jenis_transaksi,
                'cara_bayar' => $request->cara_bayar,
                'status' => 'selesai',
                'note' => $request->note,
                'total_pembelian' => 0, // akan diupdate setelah simpan detail
                'created_by' => Auth::id(),
            ]);

            $total = 0;

            // =====================
            foreach ($request->barang as $i => $id_barang) {

                $subtotal = $request->jumlah[$i] * $request->harga_beli[$i];

                DetailPembelian::create([
                    'id_pembelian' => $pembelian->id_pembelian,
                    'id_barang' => $id_barang,
                    'satuan' => $request->satuan[$i] ?? 'pcs',
                    'jumlah' => $request->jumlah[$i],
                    'harga_beli' => $request->harga_beli[$i],
                    'subtotal' => $subtotal,
                ]);

                // =====================
                // 3. TAMBAH STOK BARANG
                // =====================
                Barang::where('id_barang', $id_barang)
                    ->where('id_sekolah', Auth::user()->id_sekolah)
                    ->increment('stok', $request->jumlah[$i]);

                $total += $subtotal;
            }

            // =====================
            // 4. UPDATE TOTAL
            // =====================
            $pembelian->update([
                'total_pembelian' => $total,
            ]);
        });

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Pembelian berhasil disimpan');
    }

    /**
     * Show detail pembelian
     */
    public function show(string $id)
    {
        $pembelian = Pembelian::with('details')
            ->where('id_sekolah', Auth::user()->id_sekolah)
            ->where('id_pembelian', $id)
            ->firstOrFail();

        return view('admin.pembelian.show', compact('pembelian'));
    }

    /**
     * Soft delete pembelian
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {

            Pembelian::where('id_pembelian', $id)->update([
                'is_delete' => 1,
                'deleted_at' => now(),
                'deleted_by' => Auth::id(),
            ]);
        });

        return back()->with('success', 'Pembelian berhasil dihapus');
    }

    public function print($id)
    {
        $pembelian = Pembelian::with(['details.barang', 'supplier'])
            ->where('id_sekolah', auth()->user()->id_sekolah)
            ->where('id_pembelian', $id)
            ->firstOrFail();

        return view('admin.pembelian.print', compact('pembelian'));
    }
}
