@extends('layouts.super')
@section('content')
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm mb-6 border border-slate-200 dark:border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">

            <!-- LEFT SECTION -->
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 w-full">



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
                <div class="flex items-center">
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
                <!-- RIGHT SECTION -->
                <div class="w-full lg:w-80">
                    <form action="{{ route('supplier.index') }}" method="GET" id="filterForm">
                        <label for="id_sekolah"
                            class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2 ml-1">
                            Pilih Unit Sekolah (Tenant)
                        </label>
                        <select name="id_sekolah" id="id_sekolah_supplier" class="select2-input" style="width: 100%;">
                            <option value=""></option>
                            <option value="{{ route('supplier.index') }}" {{ !request('id_sekolah') ? 'selected' : '' }}>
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
                    <th class="px-6 py-3">Sekolah</th>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">No Telepon</th>
                    <th class="px-6 py-3">Alamat</th>

                </tr>
            </thead>

            <tbody class="divide-y dark:divide-slate-700">
                @php
                    $no = 1;
                @endphp
                @foreach ($suppliers as $item)
                    <tr class="dark:hover:bg-slate-800 transition">
                        <td class="px-6 py-4 font-medium dark:text-white">
                            {{ $no++ }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->sekolah ? $item->sekolah->nama_sekolah : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->nama }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->no_telepon }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->alamat_supplier }}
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
            $('#id_sekolah_supplier').select2({
                placeholder: "🔍 Cari Nama Sekolah...",
                allowClear: true,
                // Opsional: Tambahkan class CSS tambahan untuk styling Select2 agar senada dengan Tailwind
                containerCssClass: "custom-select2-container"
            });

            // Trigger redirect saat pilihan berubah
            $('#id_sekolah_supplier').on('change', function() {
                const url = $(this).val();
                if (url) {
                    window.location.href = url;
                } else {
                    // Jika di-clear (tombol x), balik ke halaman index tanpa filter
                    window.location.href = "{{ route('supplier.index') }}";
                }
            });
        });
    </script>
@endsection
