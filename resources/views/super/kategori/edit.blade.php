@extends('layouts.super')
@section('content')
    <div class="py-12">
        <div class="max-w-2xl dark:bg-slate-900 dark:border dark:border-slate-700 rounded-2xl shadow p-6 mx-auto">
            <h2 class="text-lg font-semibold dark:text-white mb-6">
                Edit Kategori
            </h2>
            <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="id_kelompok_kategori" class="block text-sm font-medium dark:text-slate-400">Kelompok
                        Kategori</label>
                    <select name="id_kelompok_kategori" id="id_kelompok_kategori" class="select2-input" style="width: 100%;"
                        required>
                        <option value=""></option>
                        @foreach ($kelompokKategori as $item)
                            <option value="{{ $item->id_kelompok_kategori }}"
                                {{ old('id_kelompok_kategori', $kategori->id_kelompok_kategori) == $item->id_kelompok_kategori ? 'selected' : '' }}>
                                {{ $item->nama }} ({{ $item->sekolah ? $item->sekolah->nama_sekolah : 'Semua Sekolah' }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_kelompok_kategori')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_kategori" class="block text-sm font-medium dark:text-slate-400">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                        required
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Nama Kategori">
                    @error('nama_kategori')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="keterangan" class="block text-sm font-medium dark:text-slate-400">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="3"
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Keterangan tambahan (opsional)">{{ old('keterangan', $kategori->keterangan) }}</textarea>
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
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('#id_kelompok_kategori').select2({
                placeholder: 'Pilih Kelompok Kategori',
                allowClear: true
            });
        });
    </script>
@endsection
