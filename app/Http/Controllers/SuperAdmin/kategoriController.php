<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Kategori;

class kategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sekolah = \App\Models\Sekolah::all();
        $kategori = \App\Models\Kategori::with('kelompokKategori', 'kelompokKategori.sekolah')
            ->when(request('id_sekolah'), function ($query) {
                return $query->whereHas('kelompokKategori', function ($q) {
                    $q->where('id_sekolah', request('id_sekolah'));
                });
            })
            ->when(request('search'), function ($query) {
                return $query->where('nama_kategori', 'like', '%' . request('search') . '%');
            })
            ->paginate(10);
        return view('super.kategori.index', compact('kategori', 'sekolah'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelompokKategori = \App\Models\KelompokKategori::all();
        return view('super.kategori.create', compact('kelompokKategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'id_kelompok_kategori' => 'required|exists:tb_kelompok_kategori,id_kelompok_kategori',
            'keterangan' => 'nullable|string',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'id_kelompok_kategori' => $request->id_kelompok_kategori,
            'keterangan' => $request->keterangan,
            'created_by' => auth()->id(),
        ]);
        return redirect()->route('kategori.index')->with('success', 'Data berhasil ditambahkan');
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
        $kategori = \App\Models\Kategori::findOrFail($id);
        $kelompokKategori = \App\Models\KelompokKategori::all();
        return view('super.kategori.edit', compact('kategori', 'kelompokKategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'id_kelompok_kategori' => 'required|exists:tb_kelompok_kategori,id_kelompok_kategori',
            'keterangan' => 'nullable|string',
        ]);

        $kategori = \App\Models\Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'id_kelompok_kategori' => $request->id_kelompok_kategori,
            'keterangan' => $request->keterangan,
        ]);
        return redirect()->route('kategori.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori = \App\Models\Kategori::findOrFail($id);
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Data berhasil dihapus');
    }
}
