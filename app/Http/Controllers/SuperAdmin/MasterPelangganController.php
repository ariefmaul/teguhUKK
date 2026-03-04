<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KelompokPelanggan;
use App\Models\Pelanggan;
use App\Models\Sekolah;

class MasterPelangganController extends Controller
{
    /**
     * Display a combined listing of kelompok pelanggan and pelanggan.
     */
    public function index(Request $request)
    {
        $id_sekolah = $request->input('id_sekolah');
        $searchKK = $request->input('search_kk');
        $searchK  = $request->input('search_k');
        $paginateKK = $request->input('paginate_kk');
        $paginateK  = $request->input('paginate_k');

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
            ->paginate($paginateKK ?? 10, ['*'], 'page_kk');

        $pelanggan = Pelanggan::with('kelompokPelanggan.sekolah')
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->whereHas('kelompokPelanggan', function ($q) use ($id_sekolah) {
                    $q->where('id_sekolah', $id_sekolah);
                });
            })
            ->when($searchK, function ($query) use ($searchK) {
                return $query->where('nama_pelanggan', 'like', '%'.$searchK.'%');
            })
            ->paginate($paginateK ?? 10, ['*'], 'page_k');

        return view('super.pelanggan.master', compact(
            'kelompok',
            'pelanggan',
            'sekolah',
            'id_sekolah',
            'searchKK',
            'searchK',
            'paginateKK',
            'paginateK'
        ));
    }
}
