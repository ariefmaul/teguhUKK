@extends('layouts.super')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl flex items-center justify-center">
                    <span class="text-2xl">✏️</span>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Supplier</h1>
                    <p class="text-sm text-gray-600">Perbarui informasi supplier</p>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('supplier.update', $supplier->id_supplier) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nama Supplier --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            🚚 Nama Supplier <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition @error('nama') border-red-500 @enderror"
                            placeholder="Contoh: PT Maju Jaya" value="{{ old('nama', $supplier->nama) }}" required>
                        @error('nama')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Alamat Supplier --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📍 Alamat Supplier <span class="text-red-500">*</span>
                        </label>
                        <textarea name="alamat_suplier" rows="4"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition @error('alamat_suplier') border-red-500 @enderror"
                            placeholder="Masukkan alamat lengkap supplier...">{{ old('alamat_suplier', $supplier->alamat_supplier) }}</textarea>
                        @error('alamat_suplier')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- No. Telepon --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📱 No. Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="no_telepon"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition @error('no_telepon') border-red-500 @enderror"
                            placeholder="Contoh: 08123456789" value="{{ old('no_telepon', $supplier->no_telepon) }}"
                            required>
                        @error('no_telepon')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-6 flex gap-3 border-t border-gray-200">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-bold rounded-lg shadow-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('supplier.index') }}"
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
