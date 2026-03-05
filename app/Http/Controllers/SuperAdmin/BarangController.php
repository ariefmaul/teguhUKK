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
        $search = $request->input('search');
        $id_sekolah = $request->input('id_sekolah');
        $id_kategori = $request->input('id_kategori');
        $id_supplier = $request->input('id_supplier');
        $paginate = $request->input('paginate');

        $sekolah = \App\Models\Sekolah::all();
        $kategori = \App\Models\Kategori::all();

        if (auth()->user()->id_role != 1) {
            $id_sekolah = auth()->user()->id_sekolah; // pastikan hanya bisa lihat barang di sekolahnya sendiri
            $suppliers = \App\Models\Supplier::where('id_sekolah', $id_sekolah)->get(); // pastikan hanya bisa lihat supplier di sekolahnya sendiri
        } else {
            $suppliers = \App\Models\Supplier::all();
        }
        $barang = Barang::with('sekolah', 'kategori', 'supplier')
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->where('id_sekolah', $id_sekolah);
            })
            ->when($id_kategori, function ($query) use ($id_kategori) {
                return $query->where('id_kategori', $id_kategori);
            })
            ->when($id_supplier, function ($query) use ($id_supplier) {
                return $query->where('id_supplier', $id_supplier);
            })
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', '%'.$search.'%')
                        ->orWhere('barcode', 'like', '%'.$search.'%');
                });
            })

            ->orderBy('created_at', 'desc')
            ->paginate($paginate ?? 10);
        $user = \App\Models\User::where('id', auth()->id())->first();

        return view('super.barang.index', compact('barang', 'sekolah', 'kategori', 'suppliers', 'user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sekolah = \App\Models\Sekolah::all();
        $kategoris = \App\Models\Kategori::whereHas('kelompokKategori', function ($q) {
            $q->where('id_sekolah', auth()->user()->id_sekolah);
        })->get(); // pastikan kategori yang dipilih hanya kategori dari sekolah user yang membuat barang
        $suppliers = \App\Models\Supplier::where('id_sekolah', auth()->user()->id_sekolah)->get(); // pastikan supplier yang dipilih hanya supplier dari sekolah user yang membuat barang

        return view('super.barang.create', compact('sekolah', 'kategoris', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'barcode' => 'required|string|unique:tb_barang,barcode,NULL,id_barang,id_sekolah,'.auth()->user()->id_sekolah, // pastikan barcode unik hanya di sekolah user yang membuat barang
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'stok' => 'required|integer|min:0',
            'satuan' => 'nullable|string|max:50',

            'id_kategori' => 'required|exists:tb_kategori,id_kategori',
            'id_supplier' => 'required|exists:tb_supplier,id_supplier',
        ]);
        // dd($request->all());
        // exit;
        $existing = Barang::withTrashed()
            ->where('barcode', $request->barcode)
            ->where('id_sekolah', auth()->user()->id_sekolah) // pastikan pengecekan duplikat hanya di sekolah user yang membuat barang
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();

                return redirect()->route('barang.index')
                    ->with('success', 'Barang lama berhasil dipulihkan.');
            }

            return back()
                ->withErrors(['barcode' => 'Barcode sudah digunakan.'])
                ->withInput();
        }

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'barcode' => $request->barcode,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'diskon' => $request->diskon ?: null,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'id_sekolah' => auth()->user()->id_sekolah, // pastikan barang yang dibuat otomatis terkait dengan sekolah user yang membuat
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
        $kategoris = \App\Models\Kategori::whereHas('kelompokKategori', function ($q) {
            $q->where('id_sekolah', auth()->user()->id_sekolah);
        })->get(); // pastikan kategori yang dipilih hanya kategori dari sekolah user yang mengedit barang
        $suppliers = \App\Models\Supplier::where('id_sekolah', auth()->user()->id_sekolah)->get(); // pastikan supplier yang dipilih hanya supplier dari sekolah user yang mengedit barang

        return view('super.barang.edit', compact('barang', 'sekolah', 'kategoris', 'suppliers'));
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
            'diskon' => 'nullable|numeric|min:0|max:100',
            'stok' => 'required|integer|min:0',
            'satuan' => 'nullable|string|max:50',

            'id_kategori' => 'required|exists:tb_kategori,id_kategori',
            'id_supplier' => 'required|exists:tb_supplier,id_supplier',
        ]);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'barcode' => $request->barcode,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'diskon' => $request->diskon ?: null,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'id_sekolah' => auth()->user()->id_sekolah, // pastikan barang yang diupdate tetap terkait dengan sekolah user yang mengupdate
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
        $barang->deleted_by = auth()->id();
        $barang->is_delete = true;
        $barang->save();
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }

    public function toggleActive(Request $request, $id)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        try {

            $item = Barang::findOrFail($id);
            $item->is_active = $request->is_active;

            $item->save();

            return response()->json(['success' => true, 'message' => 'Status berhasil diperbarui']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui status: '.$e->getMessage()], 500);
        }
    }
}
