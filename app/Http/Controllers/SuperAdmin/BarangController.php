<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sekolah = \App\Models\Sekolah::all();
        $kategori = \App\Models\Kategori::all();
        $supplier = \App\Models\Supplier::all();

        $barang = Barang::with(['sekolah', 'kategori', 'supplier'])
            ->when(request('id_sekolah'), function ($query) {
                return $query->where('id_sekolah', request('id_sekolah'));
            })
            ->when(request('id_kategori'), function ($query) {
                return $query->where('id_kategori', request('id_kategori'));
            })
            ->when(request('id_supplier'), function ($query) {
                return $query->where('id_supplier', request('id_supplier'));
            })
            ->when(request('search'), function ($query) {
                return $query->where('nama_barang', 'like', '%'.request('search').'%')
                    ->orWhere('barcode', 'like', '%'.request('search').'%');
            })
            ->paginate(10);

        return view('super.barang.index', compact('barang', 'sekolah', 'kategori', 'supplier'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sekolah = \App\Models\Sekolah::all();
        $kategori = \App\Models\Kategori::all();
        $supplier = \App\Models\Supplier::all();

        return view('super.barang.create', compact('sekolah', 'kategori', 'supplier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'barcode' => 'required|string|unique:tb_barang,barcode',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'nullable|string|max:50',
            'id_sekolah' => 'required|exists:tb_sekolah,id_sekolah',
            'id_kategori' => 'required|exists:tb_kategori,id_kategori',
            'id_supplier' => 'required|exists:tb_supplier,id_supplier',
        ]);

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'barcode' => $request->barcode,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'id_sekolah' => $request->id_sekolah,
            'id_kategori' => $request->id_kategori,
            'id_supplier' => $request->id_supplier,
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        $sekolah = \App\Models\Sekolah::all();
        $kategori = \App\Models\Kategori::all();
        $supplier = \App\Models\Supplier::all();

        return view('super.barang.edit', compact('barang', 'sekolah', 'kategori', 'supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'barcode' => 'required|string|unique:tb_barang,barcode,'.$barang->id_barang.',id_barang',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'nullable|string|max:50',
            'id_sekolah' => 'required|exists:tb_sekolah,id_sekolah',
            'id_kategori' => 'required|exists:tb_kategori,id_kategori',
            'id_supplier' => 'required|exists:tb_supplier,id_supplier',
        ]);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'barcode' => $request->barcode,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'id_sekolah' => $request->id_sekolah,
            'id_kategori' => $request->id_kategori,
            'id_supplier' => $request->id_supplier,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}
