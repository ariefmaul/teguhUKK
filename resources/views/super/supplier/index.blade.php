@extends('layouts.super')
@section('content')
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm mb-6 border border-slate-200 dark:border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">

            <!-- LEFT SECTION -->
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 w-full">

                @if (auth()->user()->id_role !== 1)
                    <a href="{{ route('supplier.create') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5
                       bg-green-600 hover:bg-green-700
                       text-white text-sm font-semibold
                       rounded-lg shadow-sm transition-all
                       focus:outline-none focus:ring-2 focus:ring-green-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                            </path>
                        </svg>
                        Tambah Supplier
                    </a>
                @endif

                <!-- SEARCH -->
                <div class="w-full sm:w-80">
                    <form action="{{ route('supplier.index') }}" method="GET" class="space-y-1">
                        <label class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            Cari Supplier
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
                @if (auth()->user()->id_role == 1)
                    <div class="w-full lg:w-80">
                        <form action="{{ route('supplier.index') }}" method="GET" id="filterForm">
                            <label for="id_sekolah"
                                class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2 ml-1">
                                Pilih Unit Sekolah (Tenant)
                            </label>
                            <select name="id_sekolah" id="id_sekolah_supplier" class="select2-input" style="width: 100%;">
                                <option value=""></option>
                                <option value="{{ route('supplier.index') }}"
                                    {{ !request('id_sekolah') ? 'selected' : '' }}>
                                    Semua Sekolah
                                </option>
                                @foreach ($sekolah as $item)
                                    <option value="{{ route('supplier.index', ['id_sekolah' => $item->id_sekolah]) }}"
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
                        onchange="window.location.href='{{ route('supplier.index') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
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
                    @if (auth()->user()->id_role == 1)
                        <th class="px-6 py-3">Sekolah</th>
                    @endif
                    {{-- <th class="px-6 py-3">Sekolah</th> --}}
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">No Telepon</th>
                    <th class="px-6 py-3">Alamat</th>
                    @if (auth()->user()->id_role !== 1)
                        <th class="px-6 py-3">Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody class="divide-y dark:divide-slate-700">
                @php
                    $no = 1;
                @endphp
                @if ($suppliers->count() == 0)
                    <tr>
                        <td colspan="17" class="px-6 py-10 text-center">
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
                    @foreach ($suppliers as $item)
                        <tr class="dark:hover:bg-slate-800 transition">
                            <td class="px-6 py-4 font-medium dark:text-white">
                                {{ $no++ }}
                            </td>
                            @if (auth()->user()->id_role == 1)
                                <td class="px-6 py-4">
                                    {{ $item->sekolah ? $item->sekolah->nama_sekolah : '-' }}
                                </td>
                            @endif
                            <td class="px-6 py-4">
                                {{ $item->nama }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $item->no_telepon }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->alamat_supplier }}
                            </td>
                            @if (auth()->user()->id_role !== 1)
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('supplier.edit', $item->id_supplier) }}"
                                        class="inline-flex items-center px-3 py-1 bg-yellow-500 hover:bg-yellow-600
                       text-white text-xs font-medium rounded-lg transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('supplier.destroy', $item->id_supplier) }}" method="POST"
                                        class="inline-block" id="delete-form-{{ $item->id_supplier }}"
                                        onclick="event.preventDefault(); confirmDeleteSupplier('{{ $item->id_supplier }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center px-3 py-1 bg-red-600 hover:bg-red-700
                                text-white text-xs font-medium rounded-lg transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @endif
            </tbody>

        </table>
        <div class="px-6 py-3">
            {{ $suppliers->withQueryString()->links() }}
        </div>
        <form id="delete-form" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>

    </div>
@endsection
@section('scripts')
    <script>
        function confirmDeleteSupplier(id) {
            Swal.fire({
                title: 'Yakin?',
                text: "Supplier yang dihapus tidak bisa dikembalikan!",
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
                    form.action = `/supplier/${id}`;
                    form.submit();
                }
            })
        }
    </script>
@endsection
