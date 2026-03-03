<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $paginate = $request->input('paginate', 10);
        $id_sekolah = $request->input('id_sekolah');
        $roles = \App\Models\Role::all();

        $query = User::with(['sekolah', 'role']);

        // 🔥 Jika bukan super admin, paksa hanya lihat sekolahnya sendiri
        if (auth()->user()->id_role != 1) {
            $query->where('id_sekolah', auth()->user()->id_sekolah)->where('id_role', '!=', 1); // pastikan juga tidak bisa lihat super admin
        } else {
            // Jika super admin, boleh filter sekolah
            $query->when($id_sekolah, function ($q) use ($id_sekolah) {
                $q->where('id_sekolah', $id_sekolah);
            });
        }

        // Search
        $query->when($search, function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        });

        $user = $query->paginate($paginate)->withQueryString();
        $users = User::where('id', auth()->id())->first();
        $sekolah = \App\Models\Sekolah::all();

        return view('super.user.index', compact('user', 'sekolah', 'roles', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->id_role !== 1) {
            $roles = Role::whereIn('nama_role', ['admin_sekolah', 'kasir'])->get();

        } else {
            $roles = Role::all();

        }
        $sekolahs = \App\Models\Sekolah::all();

        return view('super.user.create', compact('roles', 'sekolahs'));
        // return view('super.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'max:255', 'unique:users,email,NULL,id,deleted_at,NULL'],
            'password' => ['required', 'confirmed'],
            'id_role' => ['required', 'exists:roles,id_role'],
            'id_sekolah' => ['nullable', 'exists:tb_sekolah,id_sekolah'],
        ]);

        // 🔍 Cek email termasuk yang sudah di-soft delete
        $existing = User::withTrashed()
            ->where('email', $request->email)
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();

                return redirect()->route('users.index')
                    ->with('success', 'User lama berhasil dipulihkan.');
            }

            return back()
                ->withErrors(['email' => 'Email sudah digunakan.'])
                ->withInput();
        }

        User::create([
            'name' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'id_role' => $request->id_role,
            'id_sekolah' => $request->id_sekolah,
            'is_active' => 1,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dibuat.');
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
        $user = User::findOrFail($id);

        if (auth()->user()->id_role !== 1) {
            $roles = Role::whereIn('nama_role', ['admin_sekolah', 'kasir'])->get();

        } else {
            $roles = Role::all();

        }
        $sekolahs = \App\Models\Sekolah::all();

        return view('super.user.edit', compact('user', 'roles', 'sekolahs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)->whereNull('deleted_at')],
            'email' => ['required', 'string', 'lowercase', 'max:255', Rule::unique('users', 'email')->ignore($user->id)->whereNull('deleted_at')],
            'password' => ['nullable', 'confirmed'],
            'id_role' => ['required', 'exists:roles,id_role'],
            'id_sekolah' => ['nullable', 'exists:tb_sekolah,id_sekolah'],
        ]);

        $user->update([
            'name' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $user->password,
            'id_role' => $request->id_role,
            'id_sekolah' => $request->id_sekolah,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->deleted_by = auth()->id();
        $user->is_delete = true;
        $user->save();
        $user->delete(); // soft delete

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
