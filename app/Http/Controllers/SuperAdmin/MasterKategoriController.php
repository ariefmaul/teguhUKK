<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\KelompokKategori;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class MasterKategoriController extends Controller
{
    /**
     * Display combined listing of kelompok kategori and kategori.
     */
    public function index(Request $request)
    {
        $id_sekolah = $request->input('id_sekolah');
        $search = $request->input('search');
        $perPage = $request->input('paginate', 10);

        // Scope sekolah untuk non super admin
        if (auth()->user()->id_role !== 1) {
            $id_sekolah = auth()->user()->id_sekolah;
        }

        $sekolah = Sekolah::all();

        /*
        |--------------------------------------------------------------------------
        | Kelompok Kategori
        |--------------------------------------------------------------------------
        */
        $kelompokKategori = KelompokKategori::with('sekolah')
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                $query->where('id_sekolah', $id_sekolah);
            })
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%");
            })
            ->paginate($perPage)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Kategori
        |--------------------------------------------------------------------------
        */
        $kategori = Kategori::with('kelompokKategori.sekolah')
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                $query->whereHas('kelompokKategori', function ($q) use ($id_sekolah) {
                    $q->where('id_sekolah', $id_sekolah);
                });
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_kategori', 'like', "%{$search}%")
                        ->orWhereHas('kelompokKategori', function ($qq) use ($search) {
                            $qq->where('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->paginate($perPage)
            ->withQueryString();

        return view('super.kategori.master', compact(
            'kelompokKategori',
            'kategori',
            'sekolah',
            'id_sekolah',
            'search',
            'perPage'
        ));
    }
}
