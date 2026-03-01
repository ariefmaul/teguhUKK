@extends('layouts.super')

@section('content')
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm mb-6 border border-slate-200 dark:border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">

            <!-- LEFT SECTION -->
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 w-full">

                <!-- BUTTON TAMBAH -->
                <a href="{{ route('users.create') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5
                       bg-green-600 hover:bg-green-700
                       text-white text-sm font-semibold
                       rounded-lg shadow-sm transition-all
                       focus:outline-none focus:ring-2 focus:ring-green-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                        </path>
                    </svg>
                    Tambah User
                </a>

                <!-- SEARCH -->
                <div class="w-full sm:w-80">
                    <form action="{{ route('users.index') }}" method="GET" class="space-y-1">
                        <label class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            Cari User
                        </label>

                        <div class="relative">
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                placeholder="Ketik keyword..."
                                class="block w-full rounded-md
                                      border border-slate-300 dark:border-slate-700
                                      dark:bg-slate-800 dark:text-white
                                      focus:ring-blue-500 focus:border-blue-500">

                            <button type="submit"
                                class="absolute right-2 top-1/2 -translate-y-1/2
                                   px-3 py-1 bg-slate-700 hover:bg-slate-800
                                   text-white text-sm font-medium rounded-md transition">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>

                <!-- RIGHT SECTION -->
                @if ($users->role->id_role == 1)
                    <div class="w-full lg:w-80">
                        <form action="{{ route('kelompokKategori.index') }}" method="GET" id="filterForm">
                            <label for="id_sekolah"
                                class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2 ml-1">
                                Pilih Unit Sekolah (Tenant)
                            </label>
                            <select name="id_sekolah" id="id_sekolah_users" class="select2-input" style="width: 100%;">
                                <option value=""></option>
                                <option value="{{ route('kelompokKategori.index') }}"
                                    {{ !request('id_sekolah') ? 'selected' : '' }}>
                                    Semua Sekolah
                                </option>
                                @foreach ($sekolah as $item)
                                    <option
                                        value="{{ route('kelompokKategori.index', ['id_sekolah' => $item->id_sekolah]) }}"
                                        {{ request('id_sekolah') == $item->id_sekolah ? 'selected' : '' }}>
                                        {{ $item->nama_sekolah }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                @endif
                <div class=" w-24">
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

        </div>
    </div>

    {{-- alert --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-600 text-white">
            {{ session('success') }}
        </div>
    @endif
    <div class="bg-white overflow-x-auto rounded-xl dark:border border-slate-700 dark:bg-slate-900 shadow">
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
                @if ($user->count() == 0)
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center">
                            <div class="flex flex-col items-center justify-center space-y-3">

                                <!-- Icon -->
                                <div
                                    class="w-16 h-16 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-700">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-8 h-8 text-slate-400 dark:text-slate-300" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <!-- Title -->
                                <h3 class="text-base font-semibold text-slate-700 dark:text-slate-200">
                                    Tidak Ada Data
                                </h3>

                                <!-- Description -->
                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Belum ada data yang tersedia pada halaman ini.
                                </p>

                            </div>
                        </td>
                    </tr>
                @else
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
                                    <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full ml-2">Admin Sekolah
                                        -
                                        {{ $item->sekolah->nama_sekolah }}</span>
                                @elseif($item->role->nama_role == 'kasir')
                                    <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full ml-2">Kasir Sekolah -
                                        {{ $item->sekolah->nama_sekolah }}</span>
                                @else
                                    <span
                                        class="bg-gray-500 text-gray-900 text-xs px-2 py-1 rounded-full ml-2">Unknown</span>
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
                @endif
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
