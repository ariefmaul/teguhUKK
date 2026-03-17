@extends('layouts.super')
@section('content')
    <div class="py-12">


        <div class="max-w-2xl dark:bg-slate-900 dark:border dark:border-slate-700 rounded-2xl shadow p-6 mx-auto">

            <h2 class="text-lg font-semibold dark:text-white mb-6">
                Tambah Sekolah
            </h2>
            <form action="{{ route('sekolah.store') }}" method="POST" class="space-y-4">
                @csrf
                @method('POST')

                <div>
                    <label for="kode_sekolah" class="block text-sm font-medium dark:text-slate-400">Kode Sekolah</label>
                    <input type="text" name="kode_sekolah" id="kode_sekolah" value="{{ old('kode_sekolah') }}" required
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Kode Sekolah">
                    @error('kode_sekolah')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="nama_sekolah" class="block text-sm font-medium dark:text-slate-400">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" id="nama_sekolah" value="{{ old('nama_sekolah') }}" required
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Nama Sekolah">
                    @error('nama_sekolah')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="alamat_sekolah" class="block text-sm font-medium dark:text-slate-400">Alamat Sekolah</label>
                    <input type="text" name="alamat_sekolah" id="alamat_sekolah" value="{{ old('alamat_sekolah') }}"
                        required
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Alamat Sekolah">
                    @error('alamat_sekolah')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="website" class="block text-sm font-medium dark:text-slate-400">Website</label>
                    <input type="text" name="website" id="website" value="{{ old('website') }}"
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="https://abc.com">
                    @error('website')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center justify-end">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        Simpan
                    </button>
                </div>


            </form>
        </div>
    </div>
@endsection
