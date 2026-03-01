<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;

class trashController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function user(request $request)
    {
        $search = $request->input('search');
        $id_sekolah = $request->input('id_sekolah');
        $paginate = $request->input('paginate');
        $users = User::onlyTrashed()
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->where('id_sekolah', $id_sekolah);
            })
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('username', 'like', '%'.$search.'%');
                });
            })->with('deletedBy')
            ->paginate($paginate ?? 10);

        return view('super.trash.user', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function user_restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('trash.user')->with('success', 'User berhasil dipulihkan.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function user_delete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete();

        return redirect()->route('trash.user')->with('success', 'User berhasil dihapus secara permanen.');
    }

    public function barang(request $request)
    {
        $search = $request->input('search');
        $id_sekolah = $request->input('id_sekolah');
        $paginate = $request->input('paginate');
        $barangs = Barang::onlyTrashed()
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->where('id_sekolah', $id_sekolah);
            })
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', '%'.$search.'%')
                        ->orWhere('kode_barang', 'like', '%'.$search.'%');
                });
            })->with('deletedBy')
            ->paginate($paginate ?? 10);

        return view('super.trash.barang', compact('barangs'));

    }

    public function barang_restore($id)
    {
        $barang = Barang::onlyTrashed()->findOrFail($id);
        $barang->restore();

        return redirect()->route('trash.barang')->with('success', 'Barang berhasil dipulihkan.');
    }

    public function barang_delete($id)
    {
        $barang = Barang::onlyTrashed()->findOrFail($id);
        $barang->forceDelete();

        return redirect()->route('trash.barang')->with('success', 'Barang berhasil dihapus secara permanen.');
    }

    public function kategori(request $request)
    {
        $search = $request->input('search');
        $id_sekolah = $request->input('id_sekolah');
        $paginate = $request->input('paginate');
        $kategori = Kategori::onlyTrashed()
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->where('id_sekolah', $id_sekolah);
            })
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('nama_kategori', 'like', '%'.$search.'%')
                        ->orWhere('kode_kategori', 'like', '%'.$search.'%');
                });
            })->with('deletedBy')
            ->paginate($paginate ?? 10);

        return view('super.trash.kategori', compact('kategori'));
    }

    public function kategori_restore($id)
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        $kategori->restore();

        return redirect()->route('trash.kategori')->with('success', 'Barang berhasil dipulihkan.');
    }

    public function kategori_delete($id)
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        $kategori->forceDelete();

        return redirect()->route('trash.kategori')->with('success', 'Barang berhasil dihapus secara permanen.');
    }

    public function pelanggan(request $request)
    {
        $search = $request->input('search');
        $id_sekolah = $request->input('id_sekolah');
        $paginate = $request->input('paginate');
        $pelanggans = Pelanggan::onlyTrashed()
            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->where('id_sekolah', $id_sekolah);
            })
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('nama_pelanggan', 'like', '%'.$search.'%')
                        ->orWhere('no_telepon', 'like', '%'.$search.'%');
                });
            })->with('deletedBy')
            ->paginate($paginate ?? 10);

        return view('super.trash.pelanggan', compact('pelanggans'));

    }

    public function pelanggan_restore($id)
    {
        $pelanggan = Pelanggan::onlyTrashed()->findOrFail($id);
        $pelanggan->restore();

        return redirect()->route('trash.pelanggan')->with('success', 'Barang berhasil dipulihkan.');
    }

    public function pelanggan_delete($id)
    {
        $pelanggan = Pelanggan::onlyTrashed()->findOrFail($id);
        $pelanggan->forceDelete();

        return redirect()->route('trash.pelanggan')->with('success', 'Barang berhasil dihapus secara permanen.');
    }
}
