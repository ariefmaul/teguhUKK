<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\KelompokPelanggan;
use App\Models\Pelanggan;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(request $request)
    {

        $id_sekolah = $request->input('id_sekolah');
        $searchKK = $request->input('search');
        $searchK = $request->input('search');
        $paginateKK = $request->input('paginate');
        $paginateK = $request->input('paginate');

        if (auth()->user()->id_role !== 1) {
            $id_sekolah = auth()->user()->id_sekolah;
        }

        $sekolah = Sekolah::all();

        $kelompok = KelompokPelanggan::with('sekolah')
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->where('id_sekolah', $id_sekolah);
            })
            ->when($searchKK, function ($query) use ($searchKK) {
                return $query->where('nama', 'like', '%'.$searchKK.'%');
            })
            ->paginate($paginateKK ?? 10, ['*'], 'page');

        $pelanggan = Pelanggan::with('kelompokPelanggan.sekolah')
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->whereHas('kelompokPelanggan', function ($q) use ($id_sekolah) {
                    $q->where('id_sekolah', $id_sekolah);
                });
            })
            ->when($searchK, function ($query) use ($searchK) {
                return $query->where('nama_pelanggan', 'like', '%'.$searchK.'%');
            })
            ->paginate($paginateK ?? 10, ['*'], 'page');

        return view('super.pelanggan.index', compact(
            'kelompok',
            'pelanggan',
            'sekolah',
            'id_sekolah',
            'searchKK',
            'searchK',
            'paginateKK',
            'paginateK'
        ));

        // return redirect()->route('masterPelanggan.index', $request->query());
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
            'no_telepon' => 'nullable|string|max:50',
            'alamat_pelanggan' => 'nullable|string|max:500',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'id_kelompok_pelanggan' => $request->id_kelompok_pelanggan,
            'no_telepon' => $request->no_telepon,
            'alamat_pelanggan' => $request->alamat_pelanggan,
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
            'no_telepon' => 'nullable|string|max:50',
            'alamat_pelanggan' => 'nullable|string|max:500',
        ]);

        $kategori = \App\Models\Pelanggan::findOrFail($id);
        $kategori->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'id_kelompok_pelanggan' => $request->id_kelompok_pelanggan,
            'no_telepon' => $request->no_telepon,
            'alamat_pelanggan' => $request->alamat_pelanggan,
        ]);
        if (auth()->user()->id_role == 3) {
            return redirect()->route('pelanggan.index')->with('success', 'Data berhasil diupdate');
        } else {
            return redirect()->route('masterPelanggan.index', $request->query())->with('success', 'Data berhasil diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = \App\Models\Pelanggan::findOrFail($id);
        $pelanggan->update([
            'is_delete' => 1,
            'deleted_at' => now(),
            'deleted_by' => auth()->id(),
        ]);
        $pelanggan->delete();

        return redirect()->route('masterPelanggan.index')->with('success', 'Data berhasil dihapus');
    }
}
