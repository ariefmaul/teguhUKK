@extends('layouts.super')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-green-500 to-teal-600 rounded-2xl flex items-center justify-center">
                    <span class="text-2xl">✏️</span>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Kelompok Pelanggan</h1>
                    <p class="text-sm text-gray-600">Perbarui informasi kelompok pelanggan</p>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('kelompok-pelanggan.update', $kelompokPelanggan->id_kelompok_pelanggan) }}" method="POST"
                class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- School Selection (Super Admin Only) --}}
                    @if (auth()->user()->id_role == 1)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                🏫 Sekolah <span class="text-red-500">*</span>
                            </label>
                            <select name="id_sekolah" id="id_sekolah_kelompok_kategori"
                                class="select2-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('id_sekolah') border-red-500 @enderror">
                                <option value=""></option>
                                <option value="" {{ !request('id_sekolah') ? 'selected' : '' }}>
                                    Semua Sekolah
                                </option>
                                @foreach ($sekolah as $item)
                                    <option value="{{ $item->id_sekolah }}"
                                        {{ old('id_sekolah', $kelompokPelanggan->id_sekolah) == $item->id_sekolah ? 'selected' : '' }}>
                                        {{ $item->nama_sekolah }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_sekolah')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <input type="hidden" name="id_sekolah" value="{{ auth()->user()->id_sekolah }}">
                    @endif

                    {{-- Group Name --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            👥 Nama Kelompok Pelanggan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama" id="nama"
                            value="{{ old('nama', $kelompokPelanggan->nama) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('nama') border-red-500 @enderror"
                            placeholder="Contoh: Pelanggan VIP, Pelanggan Biasa, dll." required>
                        @error('nama')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-6 flex gap-3 border-t border-gray-200">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white font-bold rounded-lg shadow-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Kelompok
                    </button>

                    <a href="{{ route('kelompok-pelanggan.index') }}"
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
            $('#id_sekolah_kelompok_kategori').select2({
                placeholder: '🔍 Pilih Sekolah',
                allowClear: true,
                containerCssClass: "custom-select2-container"
            });
        });
    </script>
@endsection
