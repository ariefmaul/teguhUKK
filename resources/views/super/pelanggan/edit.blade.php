@extends('layouts.super')
@section('content')
    <div class="py-12">
        <div class="max-w-2xl dark:bg-slate-900 dark:border dark:border-slate-700 rounded-2xl shadow p-6 mx-auto">
            <h2 class="text-lg font-semibold dark:text-white mb-6">
                Edit Pelanggan
            </h2>
            <form action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="id_kelompok_pelanggan" class="block text-sm font-medium dark:text-slate-400">Kelompok
                        Pelanggan</label>
                    <select name="id_kelompok_pelanggan" id="id_kelompok_pelanggan" class="select2-input" style="width: 100%;"
                        required>
                        <option value=""></option>
                        @foreach ($kelompokPelanggan as $item)
                            <option value="{{ $item->id_kelompok_pelanggan }}"
                                {{ old('id_kelompok_pelanggan', $pelanggan->id_kelompok_pelanggan) == $item->id_kelompok_pelanggan ? 'selected' : '' }}>
                                @if (auth()->user()->role->id_role == 1)
                                    {{ $item->nama }}
                                    ({{ $item->sekolah ? $item->sekolah->nama_sekolah : 'Semua Sekolah' }})
                                @else
                                    {{ $item->nama }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('id_kelompok_pelanggan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_pelanggan" class="block text-sm font-medium dark:text-slate-400">Nama Kategori</label>
                    <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                        value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Nama Kategori">
                    @error('nama_pelanggan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_telepon" class="block text-sm font-medium dark:text-slate-400">No. Telepon</label>
                    <input type="text" name="no_telepon" id="no_telepon"
                        value="{{ old('no_telepon', $pelanggan->no_telepon) }}"
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="No. Telepon (opsional)">
                    @error('no_telepon')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="alamat_pelanggan" class="block text-sm font-medium dark:text-slate-400">Alamat
                        Pelanggan</label>
                    <textarea name="alamat_pelanggan" id="alamat_pelanggan" rows="3"
                        class="mt-1 block w-full rounded-md dark:bg-slate-800 border border-slate-700 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Alamat pelanggan (opsional)">{{ old('alamat_pelanggan', $pelanggan->alamat_pelanggan) }}</textarea>
                    @error('alamat_pelanggan')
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
            $('#id_kelompok_pelanggan').select2({
                placeholder: 'Pilih Kelompok Kategori',
                allowClear: true
            });
        });
    </script>
@endsection
