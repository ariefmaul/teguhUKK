@extends('layouts.super')

@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-6">
            <div
                class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center shadow-lg">
                <span class="text-2xl">📦</span>
            </div>
            <div>
                <h1 class="text-4xl font-bold text-gray-900">Manajemen Barang</h1>
                <p class="text-sm text-gray-600 mt-1">Kelola data stok dan inventori</p>
            </div>
        </div>
    </div>

    {{-- Filters & Search Card --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- Search Field --}}
            <div class="lg:col-span-1">
                <form action="{{ route('barang.index') }}" method="GET" class="space-y-2">
                    <label class="text-sm font-semibold text-gray-700">Cari Barang</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau kode..."
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <button type="submit"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Supplier Filter --}}
            <div>
                <label class="text-sm font-semibold text-gray-700 block mb-2">Supplier</label>
                <select name="supplier" id="supplier"
                    onchange="window.location.href='{{ route('barang.index') }}?id_supplier=' + this.value + '&search={{ request('search') }}&paginate={{ request('paginate') }}&id_sekolah={{ request('id_sekolah') }}'"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    <option value="">📋 Semua Supplier</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id_supplier }}"
                            {{ request('id_supplier') == $supplier->id_supplier ? 'selected' : '' }}>
                            {{ $supplier->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- School Filter (Admin Only) --}}
            @if ($user->id_role == 1)
                <div>
                    <label class="text-sm font-semibold text-gray-700 block mb-2">Unit Sekolah</label>
                    <select name="id_sekolah" id="id_sekolah_barang" class="select2-input w-full" style="width: 100%;">
                        <option value="">🏫 Semua Sekolah</option>
                        @foreach ($sekolah as $item)
                            <option value="{{ route('barang.index', ['id_sekolah' => $item->id_sekolah]) }}"
                                {{ request('id_sekolah') == $item->id_sekolah ? 'selected' : '' }}>
                                {{ $item->nama_sekolah }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            {{-- Items Per Page --}}
            <div class="flex flex-col justify-between">
                <label class="text-sm font-semibold text-gray-700">Tampilkan Per Halaman</label>
                <select name="paginate" id="paginate"
                    onchange="window.location.href='{{ route('barang.index') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
                    class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10 items</option>
                    <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25 items</option>
                    <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50 items</option>
                    <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100 items</option>
                </select>
            </div>
        </div>

        {{-- Add Button --}}
        @if (auth()->user()->id_role !== 1)
            <div class="mt-4 flex gap-3">
                <a href="{{ route('barang.create') }}"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold rounded-lg shadow-lg transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Barang
                </a>
            </div>
        @endif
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
                    <tr class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b-2 border-gray-200">
                        <th class="px-6 py-4 font-bold text-gray-900">No</th>
                        @if (auth()->user()->id_role == 1)
                            <th class="px-6 py-4 font-bold text-gray-900">Sekolah</th>
                        @endif
                        <th class="px-6 py-4 font-bold text-gray-900">Kategori</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Supplier</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Kode Produk</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Nama Barang</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Stok</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Harga Beli</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Harga Jual</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Diskon</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Satuan</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Status</th>
                        @if (auth()->user()->id_role !== 1)
                            <th class="px-6 py-4 font-bold text-gray-900">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php $no = 1; @endphp
                    @if ($barang->count() == 0)
                        <tr>
                            <td colspan="13" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <div class="w-16 h-16 bg-gray-100 rounded-3xl flex items-center justify-center">
                                        <span class="text-3xl">📭</span>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900">Tidak Ada Data</h3>
                                    <p class="text-sm text-gray-500">Belum ada barang yang tersedia</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach ($barang as $item)
                            <tr class="hover:bg-blue-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $no++ }}</td>
                                @if (auth()->user()->id_role == 1)
                                    <td class="px-6 py-4 text-gray-700">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                            {{ $item->sekolah ? $item->sekolah->nama_sekolah : '—' }}
                                        </span>
                                    </td>
                                @endif
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $item->kategori ? $item->kategori->nama_kategori : '—' }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $item->supplier->nama }}</td>
                                <td class="px-6 py-4 font-mono text-sm text-gray-600">{{ $item->barcode }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $item->nama_barang }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-bold">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-700">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-gray-700">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $item->diskon ? $item->diskon . '%' : '—' }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $item->satuan }}</td>
                                <td class="px-6 py-4">
                                    <label class="relative inline-flex items-center cursor-pointer toggle-label"
                                        data-id="{{ $item->id_barang }}">
                                        <input type="checkbox" class="sr-only toggle-active-barang"
                                            data-id="{{ $item->id_barang }}" {{ $item->is_active ? 'checked' : '' }}>
                                        <div
                                            class="toggle-bg w-12 h-6 rounded-full transition-colors {{ $item->is_active == 1 ? 'bg-green-500' : 'bg-red-500' }}">
                                        </div>
                                        <span
                                            class="toggle-circle absolute left-1 top-0.5 w-5 h-5 bg-white rounded-full shadow-md transform transition-transform {{ $item->is_active ? 'translate-x-6' : '' }}"></span>
                                    </label>
                                </td>
                                @if (auth()->user()->id_role !== 1)
                                    <td class="px-6 py-4 flex gap-2">
                                        <a href="{{ route('barang.edit', $item->id_barang) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-xs font-semibold rounded-lg transition-all">
                                            ✏️ Edit
                                        </a>
                                        <button type="button" onclick="confirmDeleteBarang({{ $item->id_barang }})"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white text-xs font-semibold rounded-lg transition-all">
                                            🗑️ Hapus
                                        </button>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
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
