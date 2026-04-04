@extends('layouts.super')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-slate-500 to-gray-600 rounded-3xl p-8 mb-6 text-white shadow-lg">
        <div class="flex items-center gap-4">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold mb-2">🗑️ Trash User</h1>
                <p class="text-slate-100">Kelola data user yang telah dihapus</p>
            </div>
        </div>
    </div>

    <!-- Filter & Actions Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <!-- Left Section -->
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 w-full">
                <!-- Search -->
                <div class="w-full sm:w-80">
                    <form action="{{ route('trash.user') }}" method="GET" class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700">🔍 Cari User</label>
                        <div class="relative">
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                placeholder="Ketik nama atau email user..."
                                class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-colors pr-20">
                            <button type="submit"
                                class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-1.5 bg-slate-600 hover:bg-slate-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Pagination -->
                <div class="w-32">
                    <label for="paginate" class="block text-sm font-medium text-slate-700 mb-2">📊 Tampilkan</label>
                    <select name="paginate" id="paginate"
                        onchange="window.location.href='{{ route('trash.user') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-colors">
                        <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Alert -->
    @if (session('success'))
        <div class="mb-6 px-6 py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-2xl shadow-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="text-lg font-semibold text-slate-800">👥 Daftar User Terhapus</h3>
            <p class="text-sm text-slate-600 mt-1">Data user yang telah dihapus dapat dikembalikan atau dihapus permanen</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-slate-700">👤 Nama User</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">📧 Email</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">👑 Role</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">👤 Dihapus Oleh</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">📅 Tanggal Hapus</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">⏰ Lama Terhapus</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 text-center">⚙️ Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @if ($users->count() == 0)
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center space-y-4">
                                    <!-- Icon -->
                                    <div class="w-20 h-20 flex items-center justify-center rounded-full bg-slate-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </div>
                                    <!-- Title -->
                                    <h3 class="text-lg font-semibold text-slate-700">Trash Kosong</h3>
                                    <!-- Description -->
                                    <p class="text-sm text-slate-500 max-w-sm">Belum ada user yang dihapus atau semua sudah
                                        dikembalikan/dihapus permanen.</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach ($users as $user)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-slate-700 font-semibold">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-flex items-center gap-2">
                                        📧 {{ $user->email }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-flex items-center gap-2">
                                        @if ($user->role->nama_role == 'super_admin')
                                            👑 Super Admin
                                        @elseif ($user->role->nama_role == 'admin_sekolah')
                                            🏫 Admin Sekolah
                                        @elseif ($user->role->nama_role == 'kasir')
                                            💰 Kasir
                                        @elseif ($user->role->nama_role == 'siswa')
                                            🎓 Siswa
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-flex items-center gap-2">
                                        👤 {{ $user->deletedBy ? $user->deletedBy->name : 'Sistem' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700 text-sm">
                                    {{ $user->deleted_at ? $user->deleted_at->format('d M Y, H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-700 text-sm">
                                    <span class="inline-flex items-center gap-1 text-amber-600">
                                        ⏰ {{ $user->deleted_at ? $user->deleted_at->diffForHumans() : '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- Restore --}}
                                        <form action="{{ route('trash.user_restore', $user->id) }}" method="POST"
                                            class="inline form-restore">
                                            @csrf
                                            <button type="button"
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-200 text-sm font-medium shadow-sm">
                                                ↩️ Restore
                                            </button>
                                        </form>

                                        {{-- Delete Permanently --}}
                                        <form action="{{ route('trash.user_delete', $user->id) }}" method="POST"
                                            class="inline form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-rose-600 text-white rounded-xl hover:from-red-600 hover:to-rose-700 transition-all duration-200 text-sm font-medium shadow-sm">
                                                🗑️ Hapus Permanen
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                {{ $users->withQueryString()->links() }}
            </div>
        @endif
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
