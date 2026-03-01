@extends('layouts.super')
@section('content')
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm mb-6 border border-slate-200 dark:border-slate-700">
        <h2 class="text-lg font-semibold dark:text-white mb-4">
            Trash User
        </h2>
        <p class="text-sm text-slate-600 dark:text-slate-300">
            Daftar user yang telah dihapus. Anda dapat mengembalikan atau menghapus secara permanen.
        </p>
        <div class="flex flex-col sm:flex-row sm:items-end gap-4 w-full">



            <!-- SEARCH -->
            <div class="w-full sm:w-80">
                <form action="{{ route('trash.user') }}" method="GET" class="space-y-1">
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

            <div class=" w-24">
                <label for="paginate" class="mr-2 text-sm text-slate-500 font-medium">Tampilkan:</label>
                <select name="paginate" id="paginate"
                    onchange="window.location.href='{{ route('trash.user') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
                    class="px-3 py-2 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full transition">
                    <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>



        </div>
    </div>

    {{-- alert --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-600 text-white">
            {{ session('success') }}
        </div>
    @endif
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm mb-6 border border-slate-200 dark:border-slate-700">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                <thead class="bg-slate-50 dark:bg-slate-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Email
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Role
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Dihapus
                            Oleh</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Dihapus
                            Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Dihapus
                            Sejak</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-slate-800 divide-y divide-slate-200 dark:divide-slate-700">
                    @if ($users->count() == 0)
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
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900 dark:text-white">
                                    {{ $user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-300">
                                    {{ $user->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-300">
                                    @if ($user->role->nama_role == 'super_admin')
                                        Super Admin
                                    @elseif ($user->role->nama_role == 'admin_sekolah')
                                        Admin Sekolah
                                    @elseif ($user->role->nama_role == 'kasir')
                                        Kasir
                                    @elseif ($user->role->nama_role == 'siswa')
                                        Siswa
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-300">
                                    {{ $user->deletedBy ? $user->deletedBy->name : '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-300">
                                    {{ $user->deleted_at ? $user->deleted_at->format('d M Y, H:i') : '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-300">
                                    {{ $user->deleted_at ? $user->deleted_at->diffForHumans() : '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">

                                    {{-- Restore --}}
                                    <form action="{{ route('trash.user_restore', $user->id) }}" method="POST"
                                        class="inline form-restore">
                                        @csrf
                                        <button type="button"
                                            class="btn-restore inline-flex items-center px-3 py-1 bg-green-600 hover:bg-green-700
                       text-white text-xs font-medium rounded-lg transition">
                                            Restore
                                        </button>
                                    </form>

                                    {{-- Delete Permanently --}}
                                    <form action="{{ route('trash.user_delete', $user->id) }}" method="POST"
                                        class="inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="btn-delete inline-flex items-center px-3 py-1 bg-red-600 hover:bg-red-700
                       text-white text-xs font-medium rounded-lg transition">
                                            Delete Permanently
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // RESTORE
            document.querySelectorAll('.btn-restore').forEach(button => {
                button.addEventListener('click', function() {
                    const form = this.closest('form');

                    Swal.fire({
                        title: 'Restore User?',
                        text: "User akan dikembalikan ke sistem.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#16a34a',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Restore',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // DELETE PERMANENT
            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', function() {
                    const form = this.closest('form');

                    Swal.fire({
                        title: 'Hapus Permanen?',
                        text: "Data tidak dapat dikembalikan lagi!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

        });
    </script>
@endsection
