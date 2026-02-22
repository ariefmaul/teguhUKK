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
    public function index(Request $request)
    {
        $kelompokPelanggan = \App\Models\KelompokPelanggan::all();

        $pelanggan = Pelanggan::with('kelompokPelanggan')
            ->when(request('id_kelompok_pelanggan'), function ($query) {
                return $query->where('id_kelompok_pelanggan', request('id_kelompok_pelanggan'));
            })
            ->when(request('search'), function ($query) {
                return $query->where('nama_pelanggan', 'like', '%'.request('search').'%')
                    ->orWhere('no_telepon', 'like', '%'.request('search').'%');
            })
            ->paginate(10);

        return view('super.pelanggan.index', compact('pelanggan', 'kelompokPelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelompokPelanggan = \App\Models\KelompokPelanggan::all();

        return view('super.pelanggan.create', compact('kelompokPelanggan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'alamat_pelanggan' => 'nullable|string',
            'id_kelompok_pelanggan' => 'required|exists:tb_kelompok_pelanggan,id_kelompok_pelanggan',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_telepon' => $request->no_telepon,
            'alamat_pelanggan' => $request->alamat_pelanggan,
            'id_kelompok_pelanggan' => $request->id_kelompok_pelanggan,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan');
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
        $pelanggan = Pelanggan::findOrFail($id);
        $kelompokPelanggan = \App\Models\KelompokPelanggan::all();

        return view('super.pelanggan.edit', compact('pelanggan', 'kelompokPelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'alamat_pelanggan' => 'nullable|string',
            'id_kelompok_pelanggan' => 'required|exists:tb_kelompok_pelanggan,id_kelompok_pelanggan',
        ]);

        $pelanggan->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_telepon' => $request->no_telepon,
            'alamat_pelanggan' => $request->alamat_pelanggan,
            'id_kelompok_pelanggan' => $request->id_kelompok_pelanggan,
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus');
    }
}
