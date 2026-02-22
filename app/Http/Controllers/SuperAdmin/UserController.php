<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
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

        $user = User::with(['sekolah', 'role'])

            ->when($id_sekolah, function ($query) use ($id_sekolah) {
                return $query->where('id_sekolah', $id_sekolah);
            })

            ->when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");

                });
            })
            ->paginate($paginate)
            ->withQueryString(); // Penting biar filter nggak hilang pas pindah halaman pagination

        $sekolah = \App\Models\Sekolah::all();

        return view('super.user.index', compact('user', 'sekolah'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = \App\Models\Role::all();
        $sekolahs = \App\Models\Sekolah::all();

        return view('super.user.create', compact('roles', 'sekolahs'));
        // return view('super.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // exit;
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->whereNull('deleted_at')],
            'email' => ['required', 'string', 'lowercase', 'max:255', Rule::unique('users', 'email')->whereNull('deleted_at')],
            'password' => ['required', 'confirmed'],
            'id_role' => ['required', 'exists:roles,id_role'],
            'id_sekolah' => ['nullable', 'exists:tb_sekolah,id_sekolah'],
        ]);
        $existing = User::withTrashed()
            ->where('email', $request->email)
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();

                return redirect()->route('users.index')
                    ->with('success', 'User lama berhasil dipulihkan.');
            } else {
                return back()->withErrors(['email' => 'Email sudah digunakan.'])->withInput();
            }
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

        // dd(user::all());
        // exit;
        return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
        // return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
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
        $roles = \App\Models\Role::all();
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
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->whereNull('deleted_at')->ignore($user->id)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->whereNull('deleted_at')->ignore($user->id)],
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
