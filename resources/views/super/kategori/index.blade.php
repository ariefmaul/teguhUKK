@extends('layouts.super')
@section('content')
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm mb-6 border border-slate-200 dark:border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">

            <!-- LEFT SECTION -->
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 w-full">

                <!-- BUTTON TAMBAH -->
                <a href="{{ route('kategori.create') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5
                       bg-green-600 hover:bg-green-700
                       text-white text-sm font-semibold
                       rounded-lg shadow-sm transition-all
                       focus:outline-none focus:ring-2 focus:ring-green-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                        </path>
                    </svg>
                    Tambah Kategori
                </a>

                <!-- SEARCH -->
                <div class="w-full sm:w-80">
                    <form action="{{ route('kategori.index') }}" method="GET" class="space-y-1">
                        <label class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            Cari Kategori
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
                <div class="flex items-center">
                    <label for="paginate" class="mr-2 text-sm text-slate-500 font-medium">Tampilkan:</label>
                    <select name="paginate" id="paginate"
                        onchange="window.location.href='{{ route('kategori.index') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
                        class="px-3 py-2 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full transition">
                        <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

            </div>

            <!-- RIGHT SECTION -->
            <div class="w-full lg:w-80">
                <form action="{{ route('kategori.index') }}" method="GET" id="filterForm" class="space-y-2">
                    <label for="id_sekolah"
                        class="block text-xs font-bold uppercase tracking-wider
                           text-slate-500 dark:text-slate-400">
                        Pilih Unit Sekolah (Tenant)
                    </label>

                    <select name="id_sekolah" id="id_sekolah" class="select2-input w-full">
                        <option value=""></option>

                        <option value="{{ route('kategori.index') }}" {{ !request('id_sekolah') ? 'selected' : '' }}>
                            Semua Sekolah
                        </option>

                        @foreach ($sekolah as $item)
                            <option value="{{ route('kategori.index', ['id_sekolah' => $item->id_sekolah]) }}"
                                {{ request('id_sekolah') == $item->id_sekolah ? 'selected' : '' }}>
                                {{ $item->nama_sekolah }}
                            </option>
                        @endforeach
                    </select>
                </form>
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
        <table class="min-w-full text-sm text-left text-slate-300">

            <thead class="dark:bg-slate-800 text-xs uppercase tracking-wider dark:text-slate-400 text-black">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Kelompok Kategori</th>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3">Sekolah</th>

                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-700">
                @php

                    $no = 1;
                @endphp
                @foreach ($kategori as $item)
                    <tr class="dark:hover:bg-slate-800 transition text-black dark:text-slate-400">
                        <td class="px-6 py-4 font-medium dark:text-white">
                            {{ $no++ }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->kelompokKategori ? $item->kelompokKategori->nama : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->nama_kategori }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->kelompokKategori && $item->kelompokKategori->sekolah ? $item->kelompokKategori->sekolah->nama_sekolah : '-' }}
                        </td>



                        <td class="px-6 py-4 text-center space-x-3">
                            <a href="{{ route('kategori.edit', $item->id_kategori) }}"
                                class="inline-flex items-center px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 transition">
                                Edit
                            </a>
                            <form action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST"
                                id="delete-form-{{ $item->id_kategori }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete1('{{ $item->id_kategori }}')"
                                    class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition-all">

                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{-- paginate --}}
        <div class="p-4">
            {{ $kategori->links() }}
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        function confirmDelete1(id) {
            const theme = getSwalTheme();

            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Data yang dihapus nggak bisa balik lagi lho!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                // Ambil warna dari theme yang sedang aktif
                background: theme.background,
                color: theme.color,
                confirmButtonColor: theme.confirmButtonColor,
                cancelButtonColor: theme.cancelButtonColor,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
        $(document).ready(function() {
            $('#id_sekolah').select2({
                placeholder: "🔍 Cari Nama Sekolah...",
                allowClear: true,
                // Opsional: Tambahkan class CSS tambahan untuk styling Select2 agar senada dengan Tailwind
                containerCssClass: "custom-select2-container"
            });

            // Trigger redirect saat pilihan berubah
            $('#id_sekolah').on('change', function() {
                const url = $(this).val();
                if (url) {
                    window.location.href = url;
                } else {
                    // Jika di-clear (tombol x), balik ke halaman index tanpa filter
                    window.location.href = "{{ route('kategori.index') }}";
                }
            });
        });
    </script>
@endsection
