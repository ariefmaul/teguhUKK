@extends('layouts.super')
@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center">
                    <span class="text-2xl">➕</span>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Tambah Pelanggan</h1>
                    <p class="text-sm text-gray-600">Tambahkan data pelanggan baru</p>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('pelanggan.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Kelompok Pelanggan --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📊 Kelompok Pelanggan <span class="text-red-500">*</span>
                        </label>
                        <select name="id_kelompok_pelanggan" id="id_kelompok_pelanggan" class="select2-input w-full"
                            style="width: 100%;" required>
                            <option value="">-- Pilih Kelompok --</option>
                            @foreach ($kelompokPelanggan as $item)
                                <option value="{{ $item->id_kelompok_pelanggan }}"
                                    {{ old('id_kelompok_pelanggan') == $item->id_kelompok_pelanggan ? 'selected' : '' }}>
                                    @if (auth()->user()->role->id_role == 1)
                                        {{ $item->nama }}
                                        ({{ $item->sekolah ? $item->sekolah->nama_sekolah : 'Semua Sekolah' }})
                                    @else
                                        {{ $item->nama }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('id_kelompok_pelanggan')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Pelanggan --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            👤 Nama Pelanggan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('nama_pelanggan') border-red-500 @enderror"
                            placeholder="Contoh: PT Maju Jaya">
                        @error('nama_pelanggan')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- No. Telepon --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📱 No. Telepon
                        </label>
                        <input type="text" name="no_telepon" id="no_telepon" value="{{ old('no_telepon') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('no_telepon') border-red-500 @enderror"
                            placeholder="Contoh: 08123456789">
                        @error('no_telepon')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Alamat Pelanggan --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📍 Alamat Pelanggan
                        </label>
                        <textarea name="alamat_pelanggan" id="alamat_pelanggan" rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('alamat_pelanggan') border-red-500 @enderror"
                            placeholder="Masukkan alamat pelanggan...">{{ old('alamat_pelanggan') }}</textarea>
                        @error('alamat_pelanggan')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-6 flex gap-3 border-t border-gray-200">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-bold rounded-lg shadow-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Pelanggan
                    </button>

                    <a href="{{ route('pelanggan.index') }}"
                        class="inline-flex items-center gap-2 px-8 py-3 bg-gray-400 hover:bg-gray-500 text-white font-bold rounded-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#id_kelompok_pelanggan').select2({
                placeholder: '🔍 Pilih Kelompok Pelanggan...',
                allowClear: true
            });
        });
    </script>
@endsection
