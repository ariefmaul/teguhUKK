@extends('layouts.super')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div class="bg-gradient-to-br from-purple-500 via-pink-500 to-purple-600 rounded-3xl p-8 text-white shadow-xl">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <span class="text-3xl">📋</span>
                </div>
                <div>
                    <h1 class="text-4xl font-bold">Master Kategori</h1>
                    <p class="text-purple-100 text-lg">Kelola Kelompok Kategori dan Kategori Produk</p>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="text-2xl">📁</span>
                        </div>
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Kelompok Kategori</p>
                            <p class="text-2xl font-bold">{{ $kelompokKategori->total() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="text-2xl">🏷️</span>
                        </div>
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Total Kategori</p>
                            <p class="text-2xl font-bold">{{ $kategori->total() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="text-2xl">🏫</span>
                        </div>
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Unit Sekolah</p>
                            <p class="text-2xl font-bold">{{ $sekolah->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Control Bar --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <form action="{{ route('masterKategori.index') }}" method="GET" id="filterForm"
                class="flex flex-col lg:flex-row gap-6 lg:items-center lg:justify-between">

                <div class="flex flex-col sm:flex-row gap-4 flex-1">
                    {{-- Global Search --}}
                    <div class="flex-1 max-w-md">
                        <label class="block text-sm font-bold text-gray-700 mb-2">🔍 Pencarian Global</label>
                        <input type="text" id="global-search" placeholder="Cari kelompok atau kategori..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                    </div>

                    {{-- School Filter --}}
                    @if (auth()->user()->role->id_role == 1)
                        <div class="flex-1 max-w-sm">
                            <label class="block text-sm font-bold text-gray-700 mb-2">🏫 Filter Sekolah</label>
                            <select name="id_sekolah"
                                class="select2-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                                <option value="">Semua Sekolah</option>
                                @foreach ($sekolah as $item)
                                    <option value="{{ $item->id_sekolah }}"
                                        {{ request('id_sekolah') == $item->id_sekolah ? 'selected' : '' }}>
                                        {{ $item->nama_sekolah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- Pagination --}}
                    <div class="w-32">
                        <label class="block text-sm font-bold text-gray-700 mb-2">📄 Tampilkan</label>
                        <select name="paginate" onchange="this.form.submit()"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                            <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                </div>

                {{-- Action Buttons --}}
                @if (auth()->user()->id_role !== 1)
                    <div class="flex gap-3">
                        <a href="{{ route('kelompokKategori.create') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold rounded-lg shadow-lg transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            + Kelompok
                        </a>

                        <a href="{{ route('kategori.create') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-bold rounded-lg shadow-lg transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            + Kategori
                        </a>
                    </div>
                @endif
            </form>
        </div>

        {{-- Success Alert --}}
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 rounded-2xl p-4 flex items-center gap-3">
                <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center">
                    <span class="text-white text-xl">✅</span>
                </div>
                <div>
                    <h4 class="font-bold text-green-900">Berhasil!</h4>
                    <p class="text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Data Grid --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
            {{-- Kelompok Kategori --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-emerald-50 to-teal-50">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center">
                            <span class="text-white text-xl">📁</span>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">Kelompok Kategori</h2>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gradient-to-r from-emerald-50 to-teal-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-emerald-900 uppercase tracking-wider">
                                    No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-emerald-900 uppercase tracking-wider">
                                    Nama</th>
                                @if (auth()->user()->role->id_role == 1)
                                    <th
                                        class="px-6 py-4 text-left text-xs font-bold text-emerald-900 uppercase tracking-wider">
                                        Sekolah</th>
                                @elseif (auth()->user()->id_role !== 1)
                                    <th
                                        class="px-6 py-4 text-center text-xs font-bold text-emerald-900 uppercase tracking-wider">
                                        Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($kelompokKategori as $index => $item)
                                <tr class="data-row hover:bg-emerald-50/50 transition-colors"
                                    data-search="{{ strtolower($item->nama) }}">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->nama }}</td>
                                    @if (auth()->user()->role->id_role == 1)
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            <span
                                                class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-medium">
                                                🏫 {{ $item->sekolah?->nama_sekolah ?? '-' }}
                                            </span>
                                        </td>
                                    @elseif(auth()->user()->id_role !== 1)
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('kelompokKategori.edit', $item->id_kelompok_kategori) }}"
                                                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-yellow-400 to-orange-500 hover:from-yellow-500 hover:to-orange-600 text-white text-sm font-bold rounded-lg shadow-lg transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                        </path>
                                                    </svg>
                                                    Edit
                                                </a>
                                                <form
                                                    action="{{ route('kelompokKategori.destroy', $item->id_kelompok_kategori) }}"
                                                    method="POST" id="delete-form-kk-{{ $item->id_kelompok_kategori }}"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                        onclick="confirmDeleteKK('{{ $item->id_kelompok_kategori }}')"
                                                        class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white text-sm font-bold rounded-lg shadow-lg transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                            </path>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($kelompokKategori->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $kelompokKategori->links() }}
                    </div>
                @endif
            </div>

            {{-- Kategori --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-pink-50">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center">
                            <span class="text-white text-xl">🏷️</span>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">Kategori</h2>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gradient-to-r from-purple-50 to-pink-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-purple-900 uppercase tracking-wider">
                                    No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-purple-900 uppercase tracking-wider">
                                    Kelompok</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-purple-900 uppercase tracking-wider">
                                    Nama</th>
                                @if (auth()->user()->role->id_role == 1)
                                    <th
                                        class="px-6 py-4 text-left text-xs font-bold text-purple-900 uppercase tracking-wider">
                                        Sekolah</th>
                                @elseif (auth()->user()->id_role !== 1)
                                    <th
                                        class="px-6 py-4 text-center text-xs font-bold text-purple-900 uppercase tracking-wider">
                                        Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($kategori as $index => $item)
                                <tr class="data-row hover:bg-purple-50/50 transition-colors"
                                    data-search="{{ strtolower($item->nama_kategori . ' ' . ($item->kelompokKategori?->nama ?? '')) }}">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <span
                                            class="inline-flex items-center gap-2 px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-medium">
                                            📁 {{ $item->kelompokKategori?->nama ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->nama_kategori }}
                                    </td>
                                    @if (auth()->user()->role->id_role == 1)
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            <span
                                                class="inline-flex items-center gap-2 px-3 py-1 bg-pink-100 text-pink-800 rounded-full text-xs font-medium">
                                                🏫 {{ $item->kelompokKategori?->sekolah?->nama_sekolah ?? '-' }}
                                            </span>
                                        </td>
                                    @elseif (auth()->user()->id_role !== 1)
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('kategori.edit', $item->id_kategori) }}"
                                                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-yellow-400 to-orange-500 hover:from-yellow-500 hover:to-orange-600 text-white text-sm font-bold rounded-lg shadow-lg transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                        </path>
                                                    </svg>
                                                    Edit
                                                </a>
                                                <form action="{{ route('kategori.destroy', $item->id_kategori) }}"
                                                    method="POST" id="delete-form-k-{{ $item->id_kategori }}"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                        onclick="confirmDeleteK('{{ $item->id_kategori }}')"
                                                        class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white text-sm font-bold rounded-lg shadow-lg transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                            </path>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($kategori->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $kategori->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.getElementById('global-search').addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.data-row');

            rows.forEach(row => {
                const text = row.getAttribute('data-search');

                if (text.includes(keyword)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        function confirmDeleteKK(id) {
            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Data yang dihapus nggak bisa balik lagi lho!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-kk-' + id).submit();
                }
            });
        }

        function confirmDeleteK(id) {
            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Data yang dihapus nggak bisa balik lagi lho!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-k-' + id).submit();
                }
            });
        }

        $(document).ready(function() {
            $('#id_sekolah').select2({
                placeholder: "🔍 Cari Nama Sekolah...",
                allowClear: true,
                containerCssClass: "custom-select2-container"
            });

            $('#id_sekolah').on('change', function() {
                $('#filterForm').submit();
            });
        });
    </script>
@endsection
