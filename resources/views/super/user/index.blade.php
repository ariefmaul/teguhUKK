@extends('layouts.super')

@section('content')
    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">

        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('users.create') }}"
                class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all focus:ring-2 focus:ring-blue-500">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah User
            </a>

            <div class="flex items-center">
                <label for="paginate" class="mr-2 text-sm text-slate-500 font-medium">Tampilkan:</label>
                <select name="paginate" id="paginate"
                    onchange="window.location.href='{{ route('users.index') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
                    class="px-3 py-2 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full transition">
                    <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-end gap-4 w-full lg:w-auto">

            <div class="w-full sm:w-64">
                <form action="{{ route('users.index') }}" method="GET" id="filterForm">
                    <label for="id_sekolah" class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1.5 ml-1">
                        Unit Sekolah
                    </label>
                    <select name="id_sekolah" id="id_sekolah_users" class="select2-input" style="width: 100%;">
                        <option value=""></option>
                        <option value="{{ route('users.index') }}" {{ !request('id_sekolah') ? 'selected' : '' }}>
                            Semua Sekolah
                        </option>
                        @foreach ($sekolah as $item)
                            <option value="{{ route('users.index', ['id_sekolah' => $item->id_sekolah]) }}"
                                {{ request('id_sekolah') == $item->id_sekolah ? 'selected' : '' }}>
                                {{ $item->nama_sekolah }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="w-full sm:w-64">
                <form action="{{ route('users.index') }}" method="GET" class="relative">
                    @if(request('id_sekolah'))
                        <input type="hidden" name="id_sekolah" value="{{ request('id_sekolah') }}">
                    @endif

                    <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1.5 ml-1">Cari Nama/User</label>
                    <div class="flex shadow-sm rounded-lg overflow-hidden">
                        <input type="text" name="search" placeholder="Ketik keyword..." value="{{ request('search') }}"
                            class="w-full px-3 py-2 border-y border-l border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
                        <button type="submit"
                            class="px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
    {{-- alert --}}
    @if (session('success'))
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
                @foreach ($user as $item)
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
                            @if ($item->role->nama_role == 'super_admin')
                                <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full ml-2">Super
                                    Admin</span>
                            @elseif($item->role->nama_role == 'admin_sekolah')
                                <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full ml-2">Admin Sekolah -
                                    {{ $item->sekolah->nama_sekolah }}</span>
                            @elseif($item->role->nama_role == 'kasir')
                                <span class="bg-blue-500 text-blue-900 text-xs px-2 py-1 rounded-full ml-2">Kasir Sekolah -
                                    {{ $item->sekolah->nama_sekolah }}</span>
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

                            <button type="button" onclick="confirmDelete({{ $item->id }})"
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
                background: 'dark:#0f172a',
                color: 'dark:#e2e8f0',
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

        $(document).ready(function() {
            $('#id_sekolah_users').select2({
                placeholder: "🔍 Cari Nama Sekolah...",
                allowClear: true,
                // Opsional: Tambahkan class CSS tambahan untuk styling Select2 agar senada dengan Tailwind
                containerCssClass: "custom-select2-container"
            });

            // Trigger redirect saat pilihan berubah
            $('#id_sekolah_users').on('change', function() {
                const url = $(this).val();
                if (url) {
                    window.location.href = url;
                } else {
                    // Jika di-clear (tombol x), balik ke halaman index tanpa filter
                    window.location.href = "{{ route('users.index') }}";
                }
            });
        });
    </script>
@endsection
