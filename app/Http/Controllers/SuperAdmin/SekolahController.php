<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SekolahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(request $request)
    {
        $search = $request->input('search');

        $paginate = $request->input('paginate');
        $sekolah = \App\Models\Sekolah::when(request('search'), function ($query) {
            return $query->where('nama_sekolah', 'like', '%'.request('search').'%');
        })
            ->paginate($paginate ?? 10);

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
            'nama_sekolah' => Str::upper($request->nama_sekolah),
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
            'kode_sekolah' => 'required|unique:tb_sekolah,kode_sekolah,'.$sekolah->id_sekolah.',id_sekolah',
            'nama_sekolah' => 'required',
            'alamat_sekolah' => 'required',
            'website' => 'nullable|url',
        ]);

        $sekolah->update([
            'kode_sekolah' => $request->kode_sekolah,
            'nama_sekolah' => Str::upper($request->nama_sekolah),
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

        try {
            $sekolah = \App\Models\Sekolah::findOrFail($id);
            $sekolah->delete();

            return redirect()->back()->with('success', 'Sekolah berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            // SQLSTATE 23000 adalah kode error untuk Integrity Constraint (Foreign Key)
            if ($e->getCode() == '23000') {
                return redirect()->back()->with('error', 'Gagal! Masih ada data Kategori yang menggunakan sekolah ini. Hapus dulu kategorinya ya!');
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan sistem yang tidak terduga.');
        }

    }

    public function toggleActive(Request $request, $id)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        try {
            $item = Sekolah::findOrFail($id);
            $item->is_active = $request->is_active;
            $item->save();

            return response()->json(['success' => true, 'message' => 'Status berhasil diperbarui']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui status: '.$e->getMessage()], 500);
        }
    }
}
