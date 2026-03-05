@extends('layouts.super')

@section('content')
    <div class="py-12">


        <div class="max-w-2xl dark:bg-slate-900 dark:border border-slate-700 rounded-2xl shadow p-6 mx-auto">

            <h2 class="text-lg font-semibold dark:text-white mb-6">
                Edit Barang
            </h2>

            <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                <!-- Nama -->
                <div>
                    <label for="kategori" class="block text-sm font-medium dark:text-slate-300 mb-1">
                        Kategori
                    </label>
                    <select name="id_kategori" id="kategori"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition">
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}"
                                {{ old('id_kategori', $barang->id_kategori) == $kategori->id_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="supplier" class="block text-sm font-medium dark:text-slate-300 mb-1">
                        Supplier
                    </label>
                    <select name="id_supplier" id="supplier"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition">
                        <option value="">Pilih Supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id_supplier }}"
                                {{ old('id_supplier', $barang->id_supplier) == $supplier->id_supplier ? 'selected' : '' }}>
                                {{ $supplier->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_supplier')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium dark:text-slate-300 mb-1">
                        Nama Barang
                    </label>
                    <input type="text" name="nama_barang"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan nama barang" value="{{ old('nama_barang', $barang->nama_barang) }}">
                    @error('nama_barang')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="barcode" class="block text-sm font-medium dark:text-slite-300 mb-1">Kode Barang</label>
                    <input type="text" name="barcode" id="barcode"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan kode barang" value="{{ old('barcode', $barang->barcode) }}">
                    @error('barcode')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="harga_beli" class="block text-sm font-medium dark:text-slate-300 mb-1">Harga Beli</label>
                    <input type="text" name="harga_beli" id="harga_beli"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan harga beli" value="{{ old('harga_beli', $barang->harga_beli) }}">
                    @error('harga_beli')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="harga_jual" class="block text-sm font-medium dark:text-slate-300 mb-1">Harga Jual</label>
                    <input type="text" name="harga_jual" id="harga_jual"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan harga jual" value="{{ old('harga_jual', $barang->harga_jual) }}">
                    @error('harga_jual')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="diskon" class="block text-sm font-medium dark:text-slate-300 mb-1">Diskon (%)</label>
                    <input type="number" name="diskon" id="diskon" min="0" max="100"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan diskon (persen)" value="{{ old('diskon', $barang->diskon) }}">
                    @error('diskon')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="satuan" class="block text-sm font-medium dark:text-slate-300 mb-1">Satuan</label>
                    <input type="text" name="satuan" id="satuan"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan satuan" value="{{ old('satuan', $barang->satuan) }}">
                    @error('satuan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="stok" class="block text-sm font-medium dark:text-slate-300 mb-1">Stok</label>
                    <input type="number" name="stok" id="stok"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan stok" value="{{ old('stok', $barang->stok) }}">
                    @error('stok')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- Button -->
                <div class="pt-4 flex gap-3">
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700
                       text-white text-sm font-medium rounded-lg shadow
                       transition">
                        Simpan
                    </button>

                    <a href="{{ route('barang.index') }}"
                        class="px-5 py-2 bg-slate-700 hover:bg-slate-600
                      text-white text-sm font-medium rounded-lg transition">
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
