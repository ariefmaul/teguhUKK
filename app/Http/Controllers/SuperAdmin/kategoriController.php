<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class kategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(request $request)
    {
        // redirect to unified master kategori page, preserving any querystring
        return redirect()->route('masterKategori.index', $request->query());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->id_role !== 1) {
            $id_sekolah = auth()->user()->id_sekolah;
            $kelompokKategori = \App\Models\KelompokKategori::where('id_sekolah', $id_sekolah)->get();
        } else {
            $kelompokKategori = \App\Models\KelompokKategori::all();
        }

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

        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'id_kelompok_kategori' => $request->id_kelompok_kategori,

            'created_by' => auth()->id(),
        ]);

        return redirect()->route('masterKategori.index')->with('success', 'Data berhasil ditambahkan');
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
        if (auth()->user()->id_role !== 1) {
            $id_sekolah = auth()->user()->id_sekolah;
            $kelompokKategori = \App\Models\KelompokKategori::where('id_sekolah', $id_sekolah)->get();
        } else {
            $kelompokKategori = \App\Models\KelompokKategori::all();
        }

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

        ]);

        $kategori = \App\Models\Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'id_kelompok_kategori' => $request->id_kelompok_kategori,

        ]);

        return redirect()->route('masterKategori.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori = \App\Models\Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('masterKategori.index')->with('success', 'Data berhasil dihapus');
    }
}
