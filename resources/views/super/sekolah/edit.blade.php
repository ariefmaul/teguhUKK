@extends('layouts.super')

@section('content')
    <div class="p-6">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-purple-500 to-indigo-600 rounded-3xl p-8 mb-6 text-white shadow-lg">
            <div class="flex items-center gap-4">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold mb-2">✏️ Edit Sekolah</h1>
                    <p class="text-purple-100">Perbarui informasi sekolah {{ $sekolah->nama_sekolah }}</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                <form action="{{ route('sekolah.update', $sekolah->id_sekolah) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Kode Sekolah -->
                    <div>
                        <label for="kode_sekolah" class="block text-sm font-semibold text-slate-700 mb-2">
                            🏷️ Kode Sekolah <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="kode_sekolah" id="kode_sekolah"
                            value="{{ old('kode_sekolah', $sekolah->kode_sekolah) }}" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-slate-700 placeholder-slate-400"
                            placeholder="Masukkan kode sekolah">
                        @error('kode_sekolah')
                            <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Nama Sekolah -->
                    <div>
                        <label for="nama_sekolah" class="block text-sm font-semibold text-slate-700 mb-2">
                            🏫 Nama Sekolah <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_sekolah" id="nama_sekolah"
                            value="{{ old('nama_sekolah', $sekolah->nama_sekolah) }}" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-slate-700 placeholder-slate-400"
                            placeholder="Masukkan nama lengkap sekolah">
                        @error('nama_sekolah')
                            <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Alamat Sekolah -->
                    <div>
                        <label for="alamat_sekolah" class="block text-sm font-semibold text-slate-700 mb-2">
                            📍 Alamat Sekolah <span class="text-red-500">*</span>
                        </label>
                        <textarea name="alamat_sekolah" id="alamat_sekolah" rows="3" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-slate-700 placeholder-slate-400 resize-none"
                            placeholder="Masukkan alamat lengkap sekolah">{{ old('alamat_sekolah', $sekolah->alamat_sekolah) }}</textarea>
                        @error('alamat_sekolah')
                            <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Website -->
                    <div>
                        <label for="website" class="block text-sm font-semibold text-slate-700 mb-2">
                            🌐 Website <span class="text-slate-400">(Opsional)</span>
                        </label>
                        <input type="url" name="website" id="website" value="{{ old('website', $sekolah->website) }}"
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-slate-700 placeholder-slate-400"
                            placeholder="https://www.sekolah-example.com">
                        @error('website')
                            <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="text-xs text-slate-500 mt-1">Masukkan URL lengkap dengan http:// atau https://</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-200">
                        <a href="{{ route('sekolah.index') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-slate-500 text-white rounded-xl hover:bg-slate-600 transition-all duration-200 font-medium">
                            ← Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-600 text-white rounded-xl hover:from-purple-600 hover:to-indigo-700 transition-all duration-200 shadow-sm font-medium">
                            💾 Update Sekolah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
