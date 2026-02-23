<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sekolah = \App\Models\Sekolah::all();
        $search = $request->input('search');
        $id_sekolah = $request->input('id_sekolah');
        $paginate = $request->input('paginate');
        if (auth()->user()->id_role != 1) {
            $id_sekolah = auth()->user()->id_sekolah; // pastikan hanya bisa lihat supplier di sekolahnya sendiri
            $suppliers = Supplier::where('id_sekolah', $id_sekolah)
                ->when($search, function ($query) use ($search) {
                    return $query->where('nama', 'like', '%'.$search.'%')
                        ->orWhere('no_telepon', 'like', '%'.$search.'%')
                        ->orWhere('alamat_supplier', 'like', '%'.$search.'%');
                })
                ->orderBy('created_at', 'desc')
                ->paginate($paginate ?? 10);
        } else {
            $suppliers = Supplier::when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->where('id_sekolah', $id_sekolah);
            })
                ->when($search, function ($query) use ($search) {
                    return $query->where('nama', 'like', '%'.$search.'%')
                        ->orWhere('no_telepon', 'like', '%'.$search.'%')
                        ->orWhere('alamat_supplier', 'like', '%'.$search.'%');
                })
                ->orderBy('created_at', 'desc')
                ->paginate($paginate ?? 10);
        }

        return view('super.supplier.index', compact('suppliers', 'sekolah'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sekolah = \App\Models\Sekolah::all();

        return view('super.supplier.create', compact('sekolah'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'alamat_supplier' => 'nullable|string',
            'id_sekolah' => 'required|exists:tb_sekolah,id_sekolah',
        ]);

        Supplier::create([
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
            'alamat_supplier' => $request->alamat_supplier,
            'id_sekolah' => $request->id_sekolah,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan');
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
        $supplier = Supplier::findOrFail($id);
        $sekolah = \App\Models\Sekolah::all();

        return view('super.supplier.edit', compact('supplier', 'sekolah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'alamat_supplier' => 'nullable|string',
            'id_sekolah' => 'required|exists:tb_sekolah,id_sekolah',
        ]);

        $supplier->update([
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
            'alamat_supplier' => $request->alamat_supplier,
            'id_sekolah' => $request->id_sekolah,
        ]);

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus');
    }
}
