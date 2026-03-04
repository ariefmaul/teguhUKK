@extends('layouts.super')

@section('content')
    <div class="py-12">


        <div class="max-w-2xl dark:bg-slate-900 dark:border border-slate-700 rounded-2xl shadow p-6 mx-auto">

            <h2 class="text-lg font-semibold dark:text-white mb-6">
                Edit Supplier
            </h2>

            <form action="{{ route('supplier.update', $supplier->id_supplier) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                <!-- Nama -->
                <div>
                    <label class="block text-sm font-medium dark:text-slate-300 mb-1">
                        Nama Supplier
                    </label>
                    <input type="text" name="nama"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan nama supplier" value="{{ old('nama', $supplier->nama) }}" required>
                    @error('nama')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="supplier" class="block text-sm font-medium dark:text-slate-300 mb-1">
                        Alamat
                    </label>
                    <textarea name="alamat_suplier" id="supplier" rows="3"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                       dark:text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan alamat supplier" required>{{ old('alamat_suplier', $supplier->alamat_supplier) }}</textarea>
                    @error('alamat_suplier')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="supplier" class="block text-sm font-medium dark:text-slate-300 mb-1">
                        No. Telepon
                    </label>
                    <input type="text" name="no_telepon" id="supplier"
                        class="w-full rounded-lg dark:bg-slate-800 border border-slate-700
                        dark:text-white px-4 py-2
                        focus:outline-none focus:ring-2 focus:ring-blue-500
                        focus:border-blue-500 transition"
                        placeholder="Masukkan no. telepon supplier" value="{{ old('no_telepon', $supplier->no_telepon) }}"
                        required>
                    @error('no_telepon')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror



                    <!-- Button -->
                    <div class="pt-4 flex gap-3">
                        <button type="submit"
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700
                       text-white text-sm font-medium rounded-lg shadow
                       transition">
                            Simpan
                        </button>

                        <a href="{{ route('supplier.index') }}"
                            class="px-5 py-2 bg-slate-700 hover:bg-slate-600
                      text-white text-sm font-medium rounded-lg transition">
                            Batal
                        </a>
                    </div>

            </form>
        </div>
    </div>
@endsection
