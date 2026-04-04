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
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold mb-2">🏫 Tambah Sekolah Baru</h1>
                    <p class="text-purple-100">Masukkan informasi lengkap untuk sekolah baru</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                <form action="{{ route('sekolah.store') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('POST')

                    <!-- Kode Sekolah -->
                    <div>
                        <label for="kode_sekolah" class="block text-sm font-semibold text-slate-700 mb-2">
                            🏷️ Kode Sekolah <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="kode_sekolah" id="kode_sekolah" value="{{ old('kode_sekolah') }}"
                            required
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
                        <input type="text" name="nama_sekolah" id="nama_sekolah" value="{{ old('nama_sekolah') }}"
                            required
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
                            placeholder="Masukkan alamat lengkap sekolah">{{ old('alamat_sekolah') }}</textarea>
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
                        <input type="url" name="website" id="website" value="{{ old('website') }}"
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
                            💾 Simpan Sekolah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
