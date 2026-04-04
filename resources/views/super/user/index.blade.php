@extends('layouts.super')

@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-6">
            <div
                class="w-14 h-14 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-3xl flex items-center justify-center shadow-lg">
                <span class="text-2xl">👥</span>
            </div>
            <div>
                <h1 class="text-4xl font-bold text-gray-900">Manajemen User</h1>
                <p class="text-sm text-gray-600 mt-1">Kelola pengguna sistem dan akses</p>
            </div>
        </div>
    </div>

    {{-- Filters & Search Card --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

            {{-- Search Field --}}
            <div class="md:col-span-2">
                <form action="{{ route('users.index') }}" method="GET" class="space-y-2">
                    <label class="text-sm font-semibold text-gray-700">Cari User</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Nama, email, atau username..."
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                        <button type="submit"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-teal-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Items Per Page --}}
            <div class="flex flex-col justify-between">
                <label class="text-sm font-semibold text-gray-700">Per Halaman</label>
                <select name="paginate" id="paginate"
                    onchange="window.location.href='{{ route('users.index') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
                    class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                    <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10 items</option>
                    <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25 items</option>
                    <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50 items</option>
                    <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100 items</option>
                </select>
            </div>
        </div>

        {{-- School Filter (Admin Only) --}}
        @if ($users->role->id_role == 1)
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700 block mb-2">Unit Sekolah</label>
                <select name="id_sekolah" id="id_sekolah_users" class="select2-input w-full" style="width: 100%;">
                    <option value="">🏫 Semua Sekolah</option>
                    @foreach ($sekolah as $item)
                        <option value="{{ route('kelompokKategori.index', ['id_sekolah' => $item->id_sekolah]) }}"
                            {{ request('id_sekolah') == $item->id_sekolah ? 'selected' : '' }}>
                            {{ $item->nama_sekolah }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        {{-- Add Button --}}
        <div class="mt-4">
            <a href="{{ route('users.create') }}"
                class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold rounded-lg shadow-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah User
            </a>
        </div>
    </div>

    {{-- alert --}}
    @if (session('success'))
        <div
            class="mb-4 px-4 py-3 rounded-xl bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead>
                    <tr class="bg-gradient-to-r from-teal-50 to-cyan-50 border-b-2 border-gray-200">
                        <th class="px-6 py-4 font-bold text-gray-900">No</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Nama Lengkap</th>

                        <th class="px-6 py-4 font-bold text-gray-900">Email</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Role</th>
                        <th class="px-6 py-4 font-bold text-gray-900 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @php $no = 1; @endphp
                    @if ($user->count() == 0)
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <div class="w-16 h-16 bg-gray-100 rounded-3xl flex items-center justify-center">
                                        <span class="text-3xl">👥</span>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900">Tidak Ada User</h3>
                                    <p class="text-sm text-gray-500">Mulai tambahkan user baru</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach ($user as $item)
                            <tr class="hover:bg-teal-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $no++ }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $item->name }}</td>

                                <td class="px-6 py-4 text-gray-700">{{ $item->email }}</td>
                                <td class="px-6 py-4">
                                    @if ($item->role->nama_role == 'super_admin')
                                        <span
                                            class="px-3 py-1 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs font-bold rounded-full">
                                            👑 Super Admin
                                        </span>
                                    @elseif($item->role->nama_role == 'admin_sekolah')
                                        <span
                                            class="px-3 py-1 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-xs font-bold rounded-full">
                                            🏫 Admin Sekolah
                                        </span>
                                        <div class="text-xs text-gray-500 mt-1">{{ $item->sekolah->nama_sekolah }}</div>
                                    @elseif($item->role->nama_role == 'kasir')
                                        <span
                                            class="px-3 py-1 bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-xs font-bold rounded-full">
                                            💰 Kasir
                                        </span>
                                        <div class="text-xs text-gray-500 mt-1">{{ $item->sekolah->nama_sekolah }}</div>
                                    @else
                                        <span class="px-3 py-1 bg-gray-400 text-white text-xs font-bold rounded-full">
                                            ❓ Unknown
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 flex gap-2 justify-center">
                                    <a href="{{ route('users.edit', $item->id) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-xs font-semibold rounded-lg transition-all">
                                        ✏️ Edit
                                    </a>
                                    <button type="button" onclick="confirmDelete({{ $item->id }})"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white text-xs font-semibold rounded-lg transition-all">
                                        🗑️ Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $user->links() }}
        </div>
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
