@extends('layouts.super')
@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-6">
            <div
                class="w-14 h-14 bg-gradient-to-br from-orange-500 to-red-600 rounded-3xl flex items-center justify-center shadow-lg">
                <span class="text-2xl">🚚</span>
            </div>
            <div>
                <h1 class="text-4xl font-bold text-gray-900">Manajemen Supplier</h1>
                <p class="text-sm text-gray-600 mt-1">Kelola data mitra supplier</p>
            </div>
        </div>
    </div>

    {{-- Filters & Search Card --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

            {{-- Search Field --}}
            <div class="md:col-span-2">
                <form action="{{ route('supplier.index') }}" method="GET" class="space-y-2">
                    <label class="text-sm font-semibold text-gray-700">Cari Supplier</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Nama atau nomor telepon..."
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                        <button type="submit"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-orange-600">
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
                    onchange="window.location.href='{{ route('supplier.index') }}?paginate=' + this.value + '&search={{ request('search') }}&id_sekolah={{ request('id_sekolah') }}'"
                    class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                    <option value="10" {{ request('paginate') == 10 ? 'selected' : '' }}>10 items</option>
                    <option value="25" {{ request('paginate') == 25 ? 'selected' : '' }}>25 items</option>
                    <option value="50" {{ request('paginate') == 50 ? 'selected' : '' }}>50 items</option>
                    <option value="100" {{ request('paginate') == 100 ? 'selected' : '' }}>100 items</option>
                </select>
            </div>
        </div>

        {{-- School Filter (Admin Only) --}}
        @if (auth()->user()->id_role == 1)
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700 block mb-2">Unit Sekolah</label>
                <select name="id_sekolah" id="id_sekolah_supplier" class="select2-input w-full" style="width: 100%;">
                    <option value="">🏫 Semua Sekolah</option>
                    @foreach ($sekolah as $item)
                        <option value="{{ route('supplier.index', ['id_sekolah' => $item->id_sekolah]) }}"
                            {{ request('id_sekolah') == $item->id_sekolah ? 'selected' : '' }}>
                            {{ $item->nama_sekolah }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        {{-- Add Button --}}
        @if (auth()->user()->id_role !== 1)
            <div class="mt-4">
                <a href="{{ route('supplier.create') }}"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-semibold rounded-lg shadow-lg transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Supplier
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
                    <tr class="bg-gradient-to-r from-orange-50 to-red-50 border-b-2 border-gray-200">
                        <th class="px-6 py-4 font-bold text-gray-900">No</th>
                        @if (auth()->user()->id_role == 1)
                            <th class="px-6 py-4 font-bold text-gray-900">Sekolah</th>
                        @endif
                        <th class="px-6 py-4 font-bold text-gray-900">Nama Supplier</th>
                        <th class="px-6 py-4 font-bold text-gray-900">No Telepon</th>
                        <th class="px-6 py-4 font-bold text-gray-900">Alamat</th>
                        @if (auth()->user()->id_role !== 1)
                            <th class="px-6 py-4 font-bold text-gray-900 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @php $no = 1; @endphp
                    @if ($suppliers->count() == 0)
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <div class="w-16 h-16 bg-gray-100 rounded-3xl flex items-center justify-center">
                                        <span class="text-3xl">🚚</span>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900">Tidak Ada Supplier</h3>
                                    <p class="text-sm text-gray-500">Mulai tambahkan supplier baru</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach ($suppliers as $item)
                            <tr class="hover:bg-orange-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $no++ }}</td>
                                @if (auth()->user()->id_role == 1)
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-medium">
                                            {{ $item->sekolah ? $item->sekolah->nama_sekolah : '—' }}
                                        </span>
                                    </td>
                                @endif
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $item->nama }}</td>
                                <td class="px-6 py-4 text-gray-700 font-mono">{{ $item->no_telepon }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ Str::limit($item->alamat_supplier, 50) }}</td>
                                @if (auth()->user()->id_role !== 1)
                                    <td class="px-6 py-4 flex gap-2 justify-center">
                                        <a href="{{ route('supplier.edit', $item->id_supplier) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-xs font-semibold rounded-lg transition-all">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('supplier.destroy', $item->id_supplier) }}" method="POST"
                                            class="inline-block" id="delete-form-{{ $item->id_supplier }}"
                                            onclick="event.preventDefault(); confirmDeleteSupplier('{{ $item->id_supplier }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white text-xs font-semibold rounded-lg transition-all">
                                                🗑️ Hapus
                                            </button>
                                        </form>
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
            {{ $suppliers->withQueryString()->links() }}
        </div>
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
