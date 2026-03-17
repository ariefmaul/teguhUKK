<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\KelompokPelanggan;
use App\Models\Pelanggan;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class KelompokPelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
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

        $kelompokPelanggan = KelompokPelanggan::with('sekolah')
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

        return view('super.kelompokPelanggan.index', compact(
            'kelompokPelanggan',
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
        $sekolah = \App\Models\sekolah::all();

        return view('super.kelompokPelanggan.create', compact('sekolah'));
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

        KelompokPelanggan::create([
            'nama' => $request->nama,
            'id_sekolah' => $request->id_sekolah,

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
        $kelompokPelanggan = \App\Models\kelompokPelanggan::findOrFail($id);
        $sekolah = \App\Models\sekolah::all();

        return view('super.kelompokPelanggan.edit', compact('kelompokPelanggan', 'sekolah'));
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

        $kelompokPelanggan = \App\Models\KelompokPelanggan::findOrFail($id);
        $kelompokPelanggan->update([
            'nama' => $request->nama,
            'id_sekolah' => $request->id_sekolah,

        ]);

        return redirect()->route('masterPelanggan.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $kelompok = \App\Models\KelompokPelanggan::findOrFail($id);
            $kelompok->delete();

            return redirect()->route('masterPelanggan.index')->with('success', 'Kelompok pelanggan berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            // SQLSTATE 23000 adalah kode error untuk Integrity Constraint (Foreign Key)
            if ($e->getCode() == '23000') {
                return redirect()->back()->with('error', 'Gagal! Masih ada data Pelanggan yang menggunakan kelompok ini. Hapus dulu Pelanggan ya!');
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan sistem yang tidak terduga.');
        }
    }
}
