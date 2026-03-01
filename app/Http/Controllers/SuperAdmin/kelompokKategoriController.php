<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\KelompokKategori;
use Illuminate\Http\Request;

class kelompokKategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $id_sekolah = $request->input('id_sekolah');
        $paginate = $request->input('paginate');
        $sekolah = \App\Models\sekolah::all();
        if (auth()->user()->id_role !== 1) {
            $id_sekolah = auth()->user()->id_sekolah;
        }

        $kelompokKategori = \App\Models\KelompokKategori::with('sekolah')
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->where('id_sekolah', $id_sekolah);
            })
            ->when($search, function ($query) use ($search) {
                return $query->where('nama', 'like', '%'.$search.'%');
            })
            ->paginate($paginate ?? 10);

        return view('super.kelompokKategori.index', compact('kelompokKategori', 'sekolah'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sekolah = \App\Models\sekolah::all();

        return view('super.kelompokKategori.create', compact('sekolah'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required ',
            'id_sekolah' => 'required',

        ]);

        KelompokKategori::create([
            'nama' => $request->nama,
            'id_sekolah' => $request->id_sekolah,

            'created_by' => auth()->id(),
        ]);

        return redirect()->route('kelompokKategori.index')->with('success', 'Data berhasil ditambahkan');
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
        $kelompokKategori = \App\Models\kelompokKategori::findOrFail($id);
        $sekolah = \App\Models\sekolah::all();

        return view('super.kelompokKategori.edit', compact('kelompokKategori', 'sekolah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required',
            'id_sekolah' => 'required',

        ]);

        $kelompokKategori = \App\Models\kelompokKategori::findOrFail($id);
        $kelompokKategori->update([
            'nama' => $request->nama,
            'id_sekolah' => $request->id_sekolah,

        ]);

        return redirect()->route('kelompokKategori.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $kelompok = \App\Models\KelompokKategori::findOrFail($id);
            $kelompok->delete();

            return redirect()->back()->with('success', 'Kelompok kategori berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            // SQLSTATE 23000 adalah kode error untuk Integrity Constraint (Foreign Key)
            if ($e->getCode() == '23000') {
                return redirect()->back()->with('error', 'Gagal! Masih ada data Kategori yang menggunakan kelompok ini. Hapus dulu kategorinya ya!');
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan sistem yang tidak terduga.');
        }
    }
}
