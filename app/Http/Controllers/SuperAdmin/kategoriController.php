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
        $search = $request->input('search');
        $id_sekolah = $request->input('id_sekolah');
        $paginate = $request->input('paginate');
        $sekolah = \App\Models\Sekolah::all();
        if (auth()->user()->id_role !== 1) {
            $id_sekolah = auth()->user()->id_sekolah;
        }
        $kategori = \App\Models\Kategori::with('kelompokKategori.sekolah')
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->whereHas('kelompokKategori', function ($q) use ($id_sekolah) {
                    $q->where('id_sekolah', $id_sekolah);
                });
            })
            ->when($search, function ($query) use ($search) {
                return $query->where('nama_kategori', 'like', '%'.$search.'%');
            })
            ->paginate($paginate ?? 10);

        return view('super.kategori.index', compact('kategori', 'sekolah'));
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
