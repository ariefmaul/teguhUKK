@extends('layouts.super')

@section('content')
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm mb-6 border border-slate-200 dark:border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">

            <!-- LEFT SECTION -->
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 w-full">


                <!-- BUTTON TAMBAH -->
                @if (auth()->user()->id_role !== 1)
                    <a href="{{ route('barang.create') }}"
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
                        Tambah barang
                    </a>
                @endif

                <!-- SEARCH -->
                <div class="w-full sm:w-80">
                    <form action="{{ route('barang.index') }}" method="GET" class="space-y-1">
                        <label class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            Cari Barang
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
                {{-- filter supplier --}}
                <div class="flex items-center">

                    <select name="supplier" id="supplier"
                        onchange="window.location.href='{{ route('barang.index') }}?id_supplier=' + this.value + '&search={{ request('search') }}&paginate={{ request('paginate') }}&id_sekolah={{ request('id_sekolah') }}'"
                        class="px-3 py-2 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full transition">
                        <option value="">Semua Supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id_supplier }}"
                                {{ request('id_supplier') == $supplier->id_supplier ? 'selected' : '' }}>
                                {{ $supplier->nama }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- RIGHT SECTION -->
                @if ($user->id_role == 1)
                    <div class="w-full lg:w-80">
                        <form action="{{ route('barang.index') }}" method="GET" id="filterForm">
                            <label for="id_sekolah"
                                class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2 ml-1">
                                Pilih Unit Sekolah (Tenant)
                            </label>
                            <select name="id_sekolah" id="id_sekolah_barang" class="select2-input" style="width: 100%;">
                                <option value=""></option>
                                <option value="{{ route('barang.index') }}"
                                    {{ !request('id_sekolah') ? 'selected' : '' }}>
                                    Semua Sekolah
                                </option>
                                @foreach ($sekolah as $item)
                                    <option value="{{ route('barang.index', ['id_sekolah' => $item->id_sekolah]) }}"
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

                    <div class="relative">
                        <select name="paginate" id="paginate"
                            onchange="window.location.href='{{ route('barang.index') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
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
    </div>

    {{-- alert --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-600 text-white">
            {{ session('success') }}
        </div>
    @endif
    <div class="bg-white overflow-x-auto rounded-xl dark:border border-slate-700  dark:bg-slate-900 shadow">
        <table class="min-w-full text-sm text-left text-slate-300">

            <thead class="dark:bg-slate-800 text-xs uppercase tracking-wider dark:text-slate-400 text-black">
                <tr>
                    <th class="px-6 py-3">No</th>
                    @if (auth()->user()->id_role == 1)
                        <th class="px-6 py-3">Sekolah</th>
                    @endif

                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3">Suplier</th>
                    <th class="px-6 py-3">No Produk</th>
                    <th class="px-6 py-3">Nama Barang</th>
                    <th class="px-6 py-3">Stok</th>
                    <th class="px-6 py-3">Harga Beli</th>
                    <th class="px-6 py-3">Harga Jual</th>
                    <th class="px-6 py-3">Diskon</th>
                    <th class="px-6 py-3">Satuan</th>
                    <th class="px-6 py-3">Status</th>
                    @if (auth()->user()->id_role !== 1)
                        <th class="px-6 py-3">Aksi</th>
                    @endif

                </tr>
            </thead>

            <tbody class="divide-y dark:divide-slate-700">
                @php

                    $no = 1;
                @endphp
                @if ($barang->count() == 0)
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
                    @foreach ($barang as $item)
                        <tr class="dark:hover:bg-slate-800 transition text-black dark:text-slate-400">
                            <td class="px-6 py-4 font-medium dark:text-white">
                                {{ $no++ }}
                            </td>
                            @if (auth()->user()->id_role == 1)
                                <td class="px-6 py-4">
                                    {{ $item->sekolah ? $item->sekolah->nama_sekolah : '-' }}
                                </td>
                            @endif

                            <td class="px-6 py-4">
                                {{ $item->kategori ? $item->kategori->nama_kategori : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->supplier->nama }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->barcode }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->nama_barang }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->stok }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->harga_beli }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->harga_jual }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->diskon ? $item->diskon . '%' : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->satuan }}
                            </td>
                            <td class="px-6 py-4 ">
                                {{-- <span class="text-xs text-gray-500">{{ $item->is_active ? 'Aktif' : 'Tidak Aktif' }}</span><br> --}}
                                <label class="relative inline-flex items-center cursor-pointer toggle-label"
                                    data-id="{{ $item->id_barang }}">
                                    <input type="checkbox" class="sr-only toggle-active-barang "
                                        data-id="{{ $item->id_barang }}" {{ $item->is_active ? 'checked' : '' }}>
                                    <div
                                        class="toggle-bg w-14 h-7 rounded-full transition-colors {{ $item->is_active == 1 ? 'bg-green-500' : 'bg-red-500' }}">
                                    </div>
                                    <span
                                        class="toggle-circle absolute left-1 top-1 w-5 h-5 bg-white rounded-full shadow-md transform transition-transform {{ $item->is_active ? 'translate-x-7' : '' }}"></span>
                                    <span
                                        class="toggle-text-off absolute left-4 top-1 text-white font-bold text-xs pointer-events-none {{ $item->is_active ? 'hidden' : '' }}">OFF</span>
                                    <span
                                        class="toggle-text-on absolute left-4 top-1 text-white font-bold text-xs pointer-events-none {{ $item->is_active ? '' : 'hidden' }}">ON</span>
                                </label>
                            </td>
                            @if (auth()->user()->id_role !== 1)
                                <td class="px-6 py-4 text-center space-x-3">
                                    <a href="{{ route('barang.edit', $item->id_barang) }}"
                                        class="inline-flex items-center px-3 py-1 bg-yellow-500 hover:bg-yellow-600
                       text-white text-xs font-medium rounded-lg transition">
                                        Edit
                                    </a>

                                    <button type="button" onclick="confirmDeleteBarang({{ $item->id_barang }})"
                                        class="inline-flex items-center px-3 py-1 bg-red-600 hover:bg-red-700
                                text-white text-xs font-medium rounded-lg transition">
                                        Hapus
                                    </button>
                                </td>
                            @endif


                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
        {{-- paginate --}}
        <div class="p-4">
            {{ $barang->links() }}
        </div>
    </div>
    <form id="delete-form" action="" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endsection
@section('scripts')
    <script>
        function confirmDeleteBarang(id) {
            Swal.fire({
                title: 'Yakin?',
                text: "Barang yang dihapus tidak bisa dikembalikan!",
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
                    form.action = `/barang/${id}`;
                    form.submit();
                }
            })
        }

        $(document).ready(function() {
            $('#id_sekolah_barang').select2({
                placeholder: "🔍 Cari Nama Sekolah...",
                allowClear: true,
                // Opsional: Tambahkan class CSS tambahan untuk styling Select2 agar senada dengan Tailwind
                containerCssClass: "custom-select2-container"
            });

            // Trigger redirect saat pilihan berubah
            $('#id_sekolah_barang').on('change', function() {
                const url = $(this).val();
                if (url) {
                    window.location.href = url;
                } else {
                    // Jika di-clear (tombol x), balik ke halaman index tanpa filter
                    window.location.href = "{{ route('barang.index') }}";
                }
            });
        });

        document.querySelectorAll('.toggle-active-barang').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const id = this.dataset.id;
                const isActive = this.checked ? 1 : 0;
                const label = this.parentElement;
                const toggleBg = label.querySelector('.toggle-bg');
                const toggleCircle = label.querySelector('.toggle-circle');
                const textOff = label.querySelector('.toggle-text-off');
                const textOn = label.querySelector('.toggle-text-on');
                const originalChecked = this.checked;

                // Disable checkbox during request
                this.disabled = true;
                toggleBg.style.opacity = '0.5';

                // Update UI immediately
                updateToggleUI(this.checked, toggleBg, toggleCircle, textOff, textOn);

                fetch('/barang/' + id + '/toggle-active', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            is_active: isActive
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Success, keep the state
                            // alert('Status berhasil diperbarui!');
                        } else {
                            alert('Gagal update status: ' + (data.message || 'Unknown error'));
                            this.checked = !originalChecked; // rollback
                            updateToggleUI(this.checked, toggleBg, toggleCircle, textOff,
                                textOn); // rollback UI
                        }
                    })
                    .catch(err => {
                        alert('Error update status: ' + err.message);
                        this.checked = !originalChecked; // rollback
                        updateToggleUI(this.checked, toggleBg, toggleCircle, textOff,
                            textOn); // rollback UI
                    })
                    .finally(() => {
                        // Re-enable checkbox
                        this.disabled = false;
                        toggleBg.style.opacity = '1';
                    });
            });
        });

        // Add click event to labels to toggle checkboxes
        document.querySelectorAll('.toggle-label').forEach(label => {
            label.addEventListener('click', function(e) {
                // Prevent default if needed, but since checkbox is sr-only, we toggle it manually
                const checkbox = this.querySelector('.toggle-active-barang');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                    checkbox.dispatchEvent(new Event('change'));
                }
            });
        });

        function updateToggleUI(isChecked, toggleBg, toggleCircle, textOff, textOn) {
            if (isChecked) {
                toggleBg.classList.remove('bg-red-500');
                toggleBg.classList.add('bg-green-500');
                toggleCircle.classList.add('translate-x-7');
                textOff.classList.add('hidden');
                textOn.classList.remove('hidden');
            } else {
                toggleBg.classList.remove('bg-green-500');
                toggleBg.classList.add('bg-red-500');
                toggleCircle.classList.remove('translate-x-7');
                textOff.classList.remove('hidden');
                textOn.classList.add('hidden');
            }
        }
    </script>
@endsection
