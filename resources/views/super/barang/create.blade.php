@extends('layouts.super')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center">
                    <span class="text-2xl">➕</span>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Tambah Barang</h1>
                    <p class="text-sm text-gray-600">Tambahkan produk baru ke inventori</p>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('barang.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Kategori --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📂 Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="id_kategori" id="kategori"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('id_kategori') border-red-500 @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id_kategori }}"
                                    {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategori')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Supplier --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            🚚 Supplier <span class="text-red-500">*</span>
                        </label>
                        <select name="id_supplier" id="supplier"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('id_supplier') border-red-500 @enderror">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id_supplier }}"
                                    {{ old('id_supplier') == $supplier->id_supplier ? 'selected' : '' }}>
                                    {{ $supplier->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_supplier')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Barang --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📦 Nama Barang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_barang"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('nama_barang') border-red-500 @enderror"
                            placeholder="Contoh: Buku Tulis A4" value="{{ old('nama_barang') }}">
                        @error('nama_barang')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kode Barang --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            🏷️ Kode Barang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="barcode" id="barcode"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('barcode') border-red-500 @enderror"
                            placeholder="Contoh: BRG001" value="{{ old('barcode') }}">
                        @error('barcode')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Harga Beli --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            💰 Harga Beli <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="harga_beli" id="harga_beli"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('harga_beli') border-red-500 @enderror"
                            placeholder="0" value="{{ old('harga_beli') }}">
                        @error('harga_beli')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Harga Jual --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            💵 Harga Jual <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="harga_jual" id="harga_jual"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('harga_jual') border-red-500 @enderror"
                            placeholder="0" value="{{ old('harga_jual') }}">
                        @error('harga_jual')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Diskon --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            🎁 Diskon (%)
                        </label>
                        <input type="number" name="diskon" id="diskon" min="0" max="100"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('diskon') border-red-500 @enderror"
                            placeholder="0" value="{{ old('diskon') }}">
                        @error('diskon')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Satuan --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📏 Satuan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="satuan" id="satuan"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('satuan') border-red-500 @enderror"
                            placeholder="Contoh: Pcs, Box, Dus" value="{{ old('satuan') }}">
                        @error('satuan')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📊 Stok Awal <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="stok" id="stok"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('stok') border-red-500 @enderror"
                            placeholder="0" value="{{ old('stok') }}">
                        @error('stok')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-6 flex gap-3 border-t border-gray-200">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold rounded-lg shadow-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Barang
                    </button>

                    <a href="{{ route('barang.index') }}"
                        class="inline-flex items-center gap-2 px-8 py-3 bg-gray-400 hover:bg-gray-500 text-white font-bold rounded-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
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
        const roleSelect = document.getElementById('roleSelect');
        const sekolahField = document.getElementById('sekolahField');

        roleSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const roleName = selectedOption.getAttribute('data-role');

            if (roleName !== 'super admin') {
                sekolahField.classList.remove('hidden');
            } else {
                sekolahField.classList.add('hidden');
            }
        });
    </script>
@endsection
