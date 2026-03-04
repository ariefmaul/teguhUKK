<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(request $request)
    {
        // redirect to unified master pelanggan page
        return redirect()->route('masterPelanggan.index', $request->query());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->id_role !== 1) {
            $id_sekolah = auth()->user()->id_sekolah;
            $kelompokPelanggan = \App\Models\KelompokPelanggan::where('id_sekolah', $id_sekolah)->get();
        } else {
            $kelompokPelanggan = \App\Models\KelompokPelanggan::all();
        }

        return view('super.pelanggan.create', compact('kelompokPelanggan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'id_kelompok_pelanggan' => 'required|exists:tb_kelompok_pelanggan,id_kelompok_pelanggan',

        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'id_kelompok_pelanggan' => $request->id_kelompok_pelanggan,

            'created_by' => auth()->id(),
        ]);

        return redirect()->route('masterPelanggan.index')->with('success', 'Data berhasil ditambahkan');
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
        $pelanggan = \App\Models\pelanggan::findOrFail($id);
        if (auth()->user()->id_role !== 1) {
            $id_sekolah = auth()->user()->id_sekolah;
            $kelompokPelanggan = \App\Models\KelompokPelanggan::where('id_sekolah', $id_sekolah)->get();
        } else {
            $kelompokPelanggan = \App\Models\KelompokPelanggan::all();
        }

        return view('super.pelanggan.edit', compact('pelanggan', 'kelompokPelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'id_kelompok_pelanggan' => 'required|exists:tb_kelompok_pelanggan,id_kelompok_pelanggan',

        ]);

        $kategori = \App\Models\Pelanggan::findOrFail($id);
        $kategori->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'id_kelompok_pelanggan' => $request->id_kelompok_pelanggan,

        ]);

        return redirect()->route('masterPelanggan.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = \App\Models\Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('masterPelanggan.index')->with('success', 'Data berhasil dihapus');
    }
}
