@extends('layouts.super')

@section('content')

<div class="mb-4">
    <a href="{{ route('users.create') }}"
       class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700
       text-white text-sm font-medium rounded-lg shadow
       focus:outline-none focus:ring-2 focus:ring-blue-500
       transition">
        Tambah User
    </a>
    <form action="{{ route('users.index') }}" method="GET" class="inline-flex items-center ml-4">
        <input type="text" name="search" placeholder="Cari pengguna..." value="{{ request('search') }}"
               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
        <button type="submit"
                class="ms-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-gray-500 transition">
            Cari
        </button>
    </form>
    <div class="    inline-flex items-center ml-4 ">
        <select name="paginate" id="paginate" onchange="window.location.href='{{ route('users.index') }}?paginate=' + this.value + '&search={{ request('search') }}'"
                class="ms-4 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10</option>
            <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100</option>
        </select>
    </div>
</div>
    {{-- alert --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-600 text-white">
            {{ session('success') }}
        </div>
    @endif
<div class="overflow-x-auto rounded-xl dark:border border-slate-700 dark:bg-slate-900 shadow">
    <table class="min-w-full text-sm text-left dark:text-slate-300">

        <thead class="dark:bg-slate-800 text-xs uppercase tracking-wider dark:text-slate-400">
            <tr>
                <th class="px-6 py-3">No</th>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">Email</th>
                <th class="px-6 py-3">Role</th>
                <th class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y dark:divide-slate-700">
            @php
                $no = 1;
            @endphp
            @foreach($user as $item)
            <tr class="dark:hover:bg-slate-800 transition">
                <td class="px-6 py-4 font-medium dark:text-white">
                    {{ $no++ }}
                </td>

                <td class="px-6 py-4">
                    {{ $item->name }}
                </td>

                <td class="px-6 py-4">
                    {{ $item->email }}
                </td>

                <td class="px-6 py-4">
                    {{-- {{ $item->role ? $item->role->nama_role : 'N/A' }} --}}
                    @if($item->role->nama_role == 'super_admin')
                        <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full ml-2">Super Admin</span>
                    @elseif($item->role->nama_role == 'admin_sekolah')
                        <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full ml-2">Admin Sekolah - {{ $item->sekolah->nama_sekolah }}</span>
                    @elseif($item->role->nama_role == 'kasir')
                        <span class="bg-blue-500 text-blue-900 text-xs px-2 py-1 rounded-full ml-2">Kasir Sekolah - {{ $item->sekolah->nama_sekolah }}</span>
                    @else
                        <span class="bg-gray-500 text-gray-900 text-xs px-2 py-1 rounded-full ml-2">Unknown</span>
                    @endif
                </td>

                <td class="px-6 py-4 text-center space-x-3">
                    <a href="{{ route('users.edit', $item->id) }}"
                       class="inline-flex items-center px-3 py-1 bg-yellow-500 hover:bg-yellow-600
                       text-white text-xs font-medium rounded-lg transition">
                        Edit
                    </a>

                 <button type="button"
    onclick="confirmDelete({{ $item->id }})"
    class="inline-flex items-center px-3 py-1 bg-red-600 hover:bg-red-700
                                text-white text-xs font-medium rounded-lg transition">
    Hapus
</button>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
    <form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

</div>

@endsection
@section('scripts')
<script>
    function confirmDelete(id) {
        if (confirm('Yakin ingin menghapus user ini?')) {
            const form = document.getElementById('delete-form');
            form.action = `/users/${id}`;
            form.submit();
        }
    }

function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin?',
        text: "User yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        background: '#0f172a',
        color: '#e2e8f0',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#475569',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('delete-form');
            form.action = `/users/${id}`;
            form.submit();
        }
    })
}
</script>
@endsection
