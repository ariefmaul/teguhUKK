@extends('layouts.super')

@section('content')
    <div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-fuchsia-600 to-violet-600 rounded-3xl p-8 mb-6 text-white shadow-lg">
            <div class="flex items-center gap-4">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21v-2a4 4 0 014-4h8a4 4 0 014 4v2" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold mb-2">✏️ Edit Pelanggan</h1>
                    <p class="text-fuchsia-100">Perbarui informasi pelanggan dengan tampilan yang lebih bersih dan modern.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
            <h2 class="text-xl font-semibold text-slate-900 mb-6">Detail Pelanggan</h2>

            <form action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        <div class="font-semibold mb-2">⚠️ Mohon perbaiki beberapa field:</div>
                        <ul class="list-disc list-inside space-y-1 text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="id_kelompok_pelanggan" class="block text-sm font-medium text-slate-700">Kelompok
                            Pelanggan</label>
                        <select name="id_kelompok_pelanggan" id="id_kelompok_pelanggan"
                            class="select2-input w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-fuchsia-500 transition"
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
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama_pelanggan" class="block text-sm font-medium text-slate-700">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                            value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required
                            class="mt-1 block w-full rounded-2xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-fuchsia-500 transition"
                            placeholder="Masukkan nama pelanggan">
                        @error('nama_pelanggan')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_telepon" class="block text-sm font-medium text-slate-700">No. Telepon</label>
                        <input type="text" name="no_telepon" id="no_telepon"
                            value="{{ old('no_telepon', $pelanggan->no_telepon) }}"
                            class="mt-1 block w-full rounded-2xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-fuchsia-500 transition"
                            placeholder="No. Telepon (opsional)">
                        @error('no_telepon')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat_pelanggan" class="block text-sm font-medium text-slate-700">Alamat
                            Pelanggan</label>
                        <textarea name="alamat_pelanggan" id="alamat_pelanggan" rows="4"
                            class="mt-1 block w-full rounded-2xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-fuchsia-500 transition"
                            placeholder="Alamat pelanggan (opsional)">{{ old('alamat_pelanggan', $pelanggan->alamat_pelanggan) }}</textarea>
                        @error('alamat_pelanggan')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-fuchsia-600 to-violet-600 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-200 font-medium">
                        <span>Simpan Perubahan</span>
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
                placeholder: 'Pilih Kelompok Pelanggan',
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endsection
