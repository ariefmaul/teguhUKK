<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class SekolahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sekolah = \App\Models\Sekolah::all();
        return view('super.sekolah.index', compact('sekolah'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('super.sekolah.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_sekolah' => 'required|unique:tb_sekolah,kode_sekolah',
            'nama_sekolah' => 'required',
            'alamat_sekolah' => 'required',
            'website' => 'nullable|url',
        ]);

        \App\Models\Sekolah::create([
            'kode_sekolah' => $request->kode_sekolah,
            'nama_sekolah' => $request->nama_sekolah,
            'alamat_sekolah' => $request->alamat_sekolah,
            'website' => $request->website,
        ]);

        return redirect()->route('sekolah.index')->with('success', 'Sekolah berhasil ditambahkan.');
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
        $sekolah = \App\Models\Sekolah::findOrFail($id);
        return view('super.sekolah.edit', compact('sekolah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $sekolah = \App\Models\Sekolah::findOrFail($id);

        $request->validate([
            'kode_sekolah' => 'required|unique:tb_sekolah,kode_sekolah,' . $sekolah->id_sekolah . ',id_sekolah',
            'nama_sekolah' => 'required',
            'alamat_sekolah' => 'required',
            'website' => 'nullable|url',
        ]);

        $sekolah->update([
            'kode_sekolah' => $request->kode_sekolah,
            'nama_sekolah' => $request->nama_sekolah,
            'alamat_sekolah' => $request->alamat_sekolah,
            'website' => $request->website,
        ]);

        return redirect()->route('sekolah.index')->with('success', 'Sekolah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sekolah = \App\Models\Sekolah::findOrFail($id);
        $sekolah->delete();

        return redirect()->route('sekolah.index')->with('success', 'Sekolah berhasil dihapus.');
    }
}
