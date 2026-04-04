@extends('layouts.super')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center">
                    <span class="text-2xl">✏️</span>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Kategori</h1>
                    <p class="text-sm text-gray-600">Perbarui informasi kategori</p>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Kelompok Kategori --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📁 Kelompok Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="id_kelompok_kategori" id="id_kelompok_kategori"
                            class="select2-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('id_kelompok_kategori') border-red-500 @enderror"
                            required>
                            <option value=""></option>
                            @foreach ($kelompokKategori as $item)
                                <option value="{{ $item->id_kelompok_kategori }}"
                                    {{ old('id_kelompok_kategori', $kategori->id_kelompok_kategori) == $item->id_kelompok_kategori ? 'selected' : '' }}>
                                    @if (auth()->user()->role->id_role == 1)
                                        {{ $item->nama }}
                                        ({{ $item->sekolah ? $item->sekolah->nama_sekolah : 'Semua Sekolah' }})
                                    @else
                                        {{ $item->nama }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('id_kelompok_kategori')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Kategori --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            🏷️ Nama Kategori <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_kategori" id="nama_kategori"
                            value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('nama_kategori') border-red-500 @enderror"
                            placeholder="Contoh: Buku Tulis, Pensil, dll." required>
                        @error('nama_kategori')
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
                        Update Kategori
                    </button>

                    <a href="{{ route('kategori.index') }}"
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
            $('#id_kelompok_kategori').select2({
                placeholder: '🔍 Pilih Kelompok Kategori',
                allowClear: true,
                containerCssClass: "custom-select2-container"
            });
        });
    </script>
@endsection
