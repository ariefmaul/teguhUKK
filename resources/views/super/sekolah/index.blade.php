@extends('layouts.super')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-purple-500 to-indigo-600 rounded-3xl p-8 mb-6 text-white shadow-lg">
        <div class="flex justify-between items-start flex-wrap gap-6">
            <div>
                <h1 class="text-3xl font-bold mb-2">🏫 Manajemen Sekolah</h1>
                <p class="text-purple-100">Kelola data sekolah dalam sistem POS</p>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <div class="text-2xl font-bold">{{ $sekolah->total() }}</div>
                <div class="text-sm text-purple-100">Total Sekolah</div>
            </div>
        </div>
    </div>

    <!-- Filter & Actions Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <!-- Left Section -->
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 w-full">
                <!-- Add Button -->
                <a href="{{ route('sekolah.create') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-600 text-white rounded-xl hover:from-purple-600 hover:to-indigo-700 transition-all duration-200 shadow-sm font-medium">
                    ➕ Tambah Sekolah
                </a>

                <!-- Search -->
                <div class="w-full sm:w-80">
                    <form action="{{ route('sekolah.index') }}" method="GET" class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700">🔍 Cari Sekolah</label>
                        <div class="relative">
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                placeholder="Ketik nama sekolah..."
                                class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors pr-20">
                            <button type="submit"
                                class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-1.5 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Pagination -->
                <div class="w-32">
                    <label for="paginate" class="block text-sm font-medium text-slate-700 mb-2">📊 Tampilkan</label>
                    <select name="paginate" id="paginate"
                        onchange="window.location.href='{{ route('sekolah.index') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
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
            <h3 class="text-lg font-semibold text-slate-800">📚 Daftar Sekolah</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-slate-700">No</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">🏷️ Kode Sekolah</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">🏫 Nama Sekolah</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">📍 Alamat</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">🌐 Website</th>
                        <th class="px-6 py-4 font-semibold text-slate-700">📊 Status</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 text-center">⚙️ Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @php
                        $no = 1;
                    @endphp
                    @if ($sekolah->count() == 0)
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center space-y-4">
                                    <!-- Icon -->
                                    <div class="w-20 h-20 flex items-center justify-center rounded-full bg-slate-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <!-- Title -->
                                    <h3 class="text-lg font-semibold text-slate-700">Tidak Ada Data</h3>
                                    <!-- Description -->
                                    <p class="text-sm text-slate-500 max-w-sm">Belum ada data sekolah yang tersedia. Tambah
                                        sekolah pertama untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach ($sekolah as $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-slate-700 font-medium">{{ $no++ }}</td>
                                <td class="px-6 py-4 text-slate-700 font-mono">{{ $item->kode_sekolah }}</td>
                                <td class="px-6 py-4 text-slate-700 font-semibold">{{ $item->nama_sekolah }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $item->alamat_sekolah }}</td>
                                <td class="px-6 py-4 text-slate-700">
                                    @if ($item->website)
                                        <a href="{{ $item->website }}" target="_blank"
                                            class="text-purple-600 hover:text-purple-800 underline">
                                            {{ $item->website }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <label class="relative inline-flex items-center cursor-pointer toggle-label"
                                        data-id="{{ $item->id_sekolah }}">
                                        <input type="checkbox" class="sr-only toggle-active"
                                            data-id="{{ $item->id_sekolah }}" {{ $item->is_active ? 'checked' : '' }}>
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
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('sekolah.edit', $item->id_sekolah) }}"
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-yellow-500 to-amber-600 text-white rounded-xl hover:from-yellow-600 hover:to-amber-700 transition-all duration-200 text-sm font-medium shadow-sm">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('sekolah.destroy', $item->id_sekolah) }}" method="POST"
                                            class="inline-block" id="delete-form-{{ $item->id_sekolah }}"
                                            onclick="event.preventDefault(); confirmDelete3('{{ $item->id_sekolah }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-rose-600 text-white rounded-xl hover:from-red-600 hover:to-rose-700 transition-all duration-200 text-sm font-medium shadow-sm">
                                                🗑️ Hapus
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
    </div>
@endsection
@section('scripts')
    <script>
        function confirmDelete3(id) {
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
        document.querySelectorAll('.toggle-active').forEach(checkbox => {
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

                fetch('/sekolah/' + id + '/toggle-active', {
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
