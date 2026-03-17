@extends('layouts.super')
@section('content')
    <div class="space-y-8">

        {{-- PAGE TITLE --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                Master Kategori
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Kelola Kelompok Kategori dan Kategori Produk
            </p>
        </div>

        {{-- GLOBAL CONTROL BAR --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-md border border-slate-200 dark:border-slate-700 p-5">
            <form action="{{ route('masterKategori.index') }}" method="GET"
                class="flex flex-col xl:flex-row gap-4 xl:items-center xl:justify-between">

                <div class="flex flex-col md:flex-row gap-4 w-full">

                    {{-- SEARCH GLOBAL --}}
                    <div class="flex w-full max-w-md">
                        <input type="text" id="global-search" placeholder="Cari kelompok atau kategori..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:ring-2 focus:ring-emerald-500">
                    </div>

                    {{-- FILTER SEKOLAH --}}
                    @if (auth()->user()->role->id_role == 1)
                        <div class="w-full md:w-72">
                            <select name="id_sekolah"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-sm">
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

                    {{-- PAGINATE --}}
                    <div class="w-32">
                        <select name="paginate" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-sm dark:text-white">
                            <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>

                </div>
                @if (auth()->user()->id_role !== 1)
                    {{-- BUTTON TAMBAH --}}
                    <div class="flex gap-3">
                        <a href="{{ route('kelompokKategori.create') }}"
                            class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow">
                            + Kelompok
                        </a>

                        <a href="{{ route('kategori.create') }}"
                            class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow">
                            + Kategori
                        </a>
                    </div>
                @endif


            </form>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-green-600 text-white">
                {{ session('success') }}
            </div>
        @endif
        {{-- DATA GRID --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

            {{-- KELOMPOK --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-md border border-slate-200 dark:border-slate-700 p-6">
                <h2 class="text-lg font-semibold mb-4 text-slate-700 dark:text-white">
                    Kelompok Kategori
                </h2>

                <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-100 dark:bg-slate-700 text-xs uppercase text-slate-600 dark:text-slate-300 ">
                            <tr>
                                <th class="px-3 py-3 text-left">No</th>
                                <th class="px-5 py-3 text-left">Nama</th>
                                @if (auth()->user()->role->id_role == 1)
                                    <th class="px-3 py-3 text-left">Sekolah</th>
                                @elseif (auth()->user()->id_role !== 1)
                                    <th class="px-8 py-3 text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y dark:divide-slate-700 dark:text-white">
                            @foreach ($kelompokKategori as $index => $item)
                                <tr class="data-row hover:bg-slate-50 dark:hover:bg-slate-700 transition"
                                    data-search="{{ strtolower($item->nama) }}">
                                    <td class="px-3 py-4">{{ $index + 1 }}</td>
                                    <td class="px-5 py-4">{{ $item->nama }}</td>
                                    @if (auth()->user()->role->id_role == 1)
                                        <td class="px-3 py-4">{{ $item->sekolah?->nama_sekolah ?? '-' }}</td>
                                    @elseif(auth()->user()->id_role !== 1)
                                        <td class="px-7 py-4">
                                            <div class="flex justify-center gap-2 flex-nowrap">
                                                <a href="{{ route('kelompokKategori.edit', $item->id_kelompok_kategori) }}"
                                                    class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs rounded-lg whitespace-nowrap">
                                                    Edit
                                                </a>
                                                <button onclick="confirmDeleteKK('{{ $item->id_kelompok_kategori }}')"
                                                    class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs rounded-lg whitespace-nowrap">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    @endif

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $kelompokKategori->links() }}
                </div>
            </div>


            {{-- KATEGORI --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-md border border-slate-200 dark:border-slate-700 p-6">
                <h2 class="text-lg font-semibold mb-4 text-slate-700 dark:text-white">
                    Kategori
                </h2>

                <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-100 dark:bg-slate-700 text-xs uppercase text-slate-600 dark:text-slate-300">
                            <tr>
                                <th class="px-2 py-3 text-left">No</th>
                                <th class="px-5 py-3 text-left">Kelompok</th>
                                <th class="px-5 py-3 text-left">Nama</th>
                                @if (auth()->user()->role->id_role == 1)
                                    <th class="px-5 py-3 text-left">Sekolah</th>
                                @elseif (auth()->user()->id_role !== 1)
                                    <th class="px-6 py-3 text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y dark:divide-slate-700 dark:text-white">
                            @foreach ($kategori as $index => $item)
                                <tr class="data-row hover:bg-slate-50 dark:hover:bg-slate-700 transition"
                                    data-search="{{ strtolower($item->nama_kategori . ' ' . ($item->kelompokKategori?->nama ?? '')) }}">
                                    <td class="px-2 py-4">{{ $index + 1 }}</td>
                                    <td class="px-5 py-4">{{ $item->kelompokKategori?->nama ?? '-' }}</td>
                                    <td class="px-5 py-4">{{ $item->nama_kategori }}</td>
                                    @if (auth()->user()->role->id_role == 1)
                                        <td class="px-5 py-4">{{ $item->kelompokKategori?->sekolah?->nama_sekolah ?? '-' }}
                                        </td>
                                    @elseif (auth()->user()->id_role !== 1)
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center gap-2 flex-nowrap">
                                                <a href="{{ route('kategori.edit', $item->id_kategori) }}"
                                                    class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs rounded-lg whitespace-nowrap">
                                                    Edit
                                                </a>
                                                <button onclick="confirmDeleteK('{{ $item->id_kategori }}')"
                                                    class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs rounded-lg whitespace-nowrap">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    @endif

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $kelompokKategori->links() }}
                </div>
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
            const theme = getSwalTheme();
            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Data yang dihapus nggak bisa balik lagi lho!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: theme.background,
                color: theme.color,
                confirmButtonColor: theme.confirmButtonColor,
                cancelButtonColor: theme.cancelButtonColor,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-kk-' + id).submit();
                }
            });
        }

        function confirmDeleteK(id) {
            const theme = getSwalTheme();
            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Data yang dihapus nggak bisa balik lagi lho!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: theme.background,
                color: theme.color,
                confirmButtonColor: theme.confirmButtonColor,
                cancelButtonColor: theme.cancelButtonColor,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-k-' + id).submit();
                }
            });
        }

        function submitPaginateKK() {
            const val = document.getElementById('paginate_kk').value;
            const params = new URLSearchParams(window.location.search);
            params.set('paginate_kk', val);
            window.location.search = params.toString();
        }

        function submitPaginateK() {
            const val = document.getElementById('paginate_k').value;
            const params = new URLSearchParams(window.location.search);
            params.set('paginate_k', val);
            window.location.search = params.toString();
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
