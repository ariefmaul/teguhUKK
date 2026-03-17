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

        // load kategori for possible new barang entries (kategori table not scoped by sekolah)
        $kategori = \App\Models\Kategori::where('is_delete', 0)
            ->whereHas('kelompokKategori', function ($p0) {
                $p0->where('id_sekolah', auth()->user()->id_sekolah);
            })->get();

        return view('admin.pembelian.create', compact('supplier', 'barang', 'kategori'));
    }

    /**
     * Store pembelian + detail (LOOPING)
     */
    public function store(Request $request)
    {
        // validate basic header and detail arrays
        $rules = [
            'id_supplier' => 'required',
            'tanggal_pembelian' => 'required|date',
            'harga_beli' => 'required|array',
            'jenis_transaksi' => 'required|in:tunai,kredit',
            'cara_bayar' => 'required',
            'id_barang' => 'required|array',
            'nama_barang' => 'required|array',
            'nama_barang.*' => 'required|string',
            'jumlah.*' => 'required|numeric|min:1',
            'harga_beli.*' => 'required|numeric|min:0',
        ];

        $validator = \Validator::make($request->all(), $rules);

        // ensure either existing barang or new name provided per row
        $validator->after(function ($v) use ($request) {
            foreach ($request->id_barang as $i => $id) {
                $namaBarang = $request->nama_barang[$i] ?? null;

                if (empty($namaBarang)) {
                    $v->errors()->add("nama_barang.$i", 'Nama barang harus diisi');
                }

                if (empty($id)) {
                    // user is adding new barang, we require some extra details
                    if (empty($request->id_kategori_new[$i])) {
                        $v->errors()->add("id_kategori_new.$i", 'Kategori wajib diisi untuk barang baru');
                    }
                    if (empty($request->harga_jual_new[$i])) {
                        $v->errors()->add("harga_jual_new.$i", 'Harga jual wajib diisi untuk barang baru');
                    }

                    // barcode cannot already belong to another item in same sekolah
                    $barcode = $request->barcode_new[$i] ?? null;
                    if ($barcode) {
                        $exists = \App\Models\Barang::where('id_sekolah', Auth::user()->id_sekolah)
                            ->where('barcode', $barcode)
                            ->exists();
                        if ($exists) {
                            $v->errors()->add("barcode_new.$i", 'Barcode sudah digunakan oleh barang lain');
                        }
                    }
                }
            }
        });

        $validator->validate();

        DB::transaction(function () use ($request) {

            // =====================
            // 1. SIMPAN HEADER
            // =====================
            $pembelian = Pembelian::create([
                'id_sekolah' => Auth::user()->id_sekolah,
                'id_supplier' => $request->id_supplier,
                'id_user' => Auth::id(),
                'nomor_faktur' => Auth::user()->sekolah->kode_sekolah.'-'.date('YmdHis'),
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
            foreach ($request->id_barang as $i => $id_barang) {

                // if user didn't select an existing barang, maybe the barcode matches an existing record
                if (empty($id_barang)) {
                    $barcode = $request->barcode_new[$i] ?? null;
                    if (! empty($barcode)) {
                        $existing = Barang::where('id_sekolah', Auth::user()->id_sekolah)
                            ->where('barcode', $barcode)
                            ->first();
                        if ($existing) {
                            $id_barang = $existing->id_barang;
                        }
                    }
                }

                if (empty($id_barang)) {
                    $newBarangData = [
                        'id_supplier' => $request->id_supplier,
                        'id_sekolah' => Auth::user()->id_sekolah,
                        'id_kategori' => $request->id_kategori_new[$i] ?? null,
                        'nama_barang' => $request->nama_barang[$i] ?? 'Unknown',
                        'barcode' => $request->barcode_new[$i] ?? null,
                        'harga_jual' => $request->harga_jual_new[$i] ?? 0,
                        'harga_beli' => $request->harga_beli[$i] ?? 0,
                        'stok' => 0,
                        'satuan' => $request->satuan[$i] ?? 'pcs',
                        'is_active' => 1,
                        'created_by' => Auth::id(),
                    ];

                    $barangModel = Barang::create($newBarangData);
                    $id_barang = $barangModel->id_barang;
                }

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
