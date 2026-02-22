@extends('layouts.super')
@section('content')
    {{-- tambah kelompok kategori --}}
    <div class="py-12">
        <div class="max-w-2xl dark:bg-slate-900 dark:border dark:border-slate-700 rounded-2xl shadow p-6 mx-auto">
            <h2 class="text-lg font-semibold dark:text-white mb-6">
                Tambah Kelompok Kategori
            </h2>
            <form action="{{ route('kelompokKategori.store') }}" method="POST" class="space-y-4">
                @csrf
                @method('POST')
                <div>
                    <label for="id_sekolah_kelompok_kategori" class="block text-sm font-medium dark:text-slate-400">Nama Sekolah</label>
                    <select name="sekolah" id="id_sekolah_kelompok_kategori" class="select2-input" style="width: 100%;" required>
                    <option value=""></option>
                    <option value="" {{ !request('id_sekolah') ? 'selected' : '' }}>
                        Semua Sekolah
                    </option>
                    @foreach ($sekolah as $item)
                        <option value="{{ $item->id_sekolah }}" {{ old('id_sekolah') == $item->id_sekolah ? 'selected' : '' }}>
                            {{ $item->nama_sekolah }}
                        </option>
                    @endforeach
                </select>
                    @error('sekolah')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="nama" class="block text-sm font-medium dark:text-slate-400">Nama Kelompok
                        Kategori</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Nama Kelompok Kategori">
                    @error('nama')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="keterangan" class="block text-sm font-medium dark:text-slate-400">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="3"
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <div class="flex items-center justify-end">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

    </div>
    {{-- alert --}}
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('#id_sekolah_kelompok_kategori').select2({
                placeholder: 'Pilih Sekolah',
                allowClear: true
            });
        });
    </script>
@endsection
