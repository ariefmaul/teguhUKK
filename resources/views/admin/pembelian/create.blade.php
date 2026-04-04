@extends('layouts.super')

@section('title', 'Tambah Pembelian')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-3xl p-8 mb-6 text-white shadow-lg">
        <div class="flex items-center gap-4">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v12m-3-3h6m-6 0a3 3 0 103 3m3-3a3 3 0 11-3-3m-3 3V9a3 3 0 006 0v3" />
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold mb-2">🧾 Tambah Pembelian</h1>
                <p class="text-blue-100">Input data pembelian barang dari supplier</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto">
        <form action="{{ route('pembelian.store') }}" method="POST">
            @csrf

            {{-- ERROR GLOBAL --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-red-700">⚠️ Terjadi kesalahan:</h3>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1 ml-11">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- HEADER PEMBELIAN --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
                <h2 class="text-lg font-semibold mb-6 text-gray-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Header Pembelian
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">🏢 Supplier</label>
                        <select name="id_supplier" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($supplier as $s)
                                <option value="{{ $s->id_supplier }}"
                                    {{ old('id_supplier') == $s->id_supplier ? 'selected' : '' }}>
                                    {{ $s->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_supplier')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">📅 Tanggal Pembelian</label>
                        <input type="date" name="tanggal_pembelian" required value="{{ old('tanggal_pembelian') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                        @error('tanggal_pembelian')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">💳 Jenis Transaksi</label>
                        <select name="jenis_transaksi" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                            <option value="tunai" {{ old('jenis_transaksi') == 'tunai' ? 'selected' : '' }}>💵 Tunai
                            </option>
                            <option value="kredit" {{ old('jenis_transaksi') == 'kredit' ? 'selected' : '' }}>💳 Kredit
                            </option>
                        </select>
                        @error('jenis_transaksi')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">💰 Cara Bayar</label>
                        <input type="text" name="cara_bayar" value="{{ old('cara_bayar') }}"
                            placeholder="Cash / Transfer"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                        @error('cara_bayar')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2 space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">📝 Catatan</label>
                        <textarea name="note" rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white resize-none"
                            placeholder="Tambahkan catatan jika diperlukan...">{{ old('note') }}</textarea>
                        @error('note')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- DETAIL PEMBELIAN --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
                <h2 class="text-lg font-semibold mb-6 text-gray-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Detail Barang
                </h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border-collapse" id="tabel-barang">
                        <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                            <tr>
                                <th class="px-4 py-4 text-left font-semibold text-gray-700">📦 Barang</th>
                                <th class="px-4 py-4 text-center font-semibold text-gray-700 w-28">🔢 Jumlah</th>
                                <th class="px-4 py-4 text-center font-semibold text-gray-700 w-32">📏 Satuan</th>
                                <th class="px-4 py-4 text-right font-semibold text-gray-700 w-40">💰 Harga Beli</th>
                                <th class="px-4 py-4 text-right font-semibold text-gray-700 w-40">🧮 Subtotal</th>
                                <th class="px-4 py-4 text-center font-semibold text-gray-700 w-16">⚙️ Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $oldNamaBarang = old('nama_barang', []);
                                $rowCount = count($oldNamaBarang) > 0 ? count($oldNamaBarang) : 1;
                            @endphp

                            @for ($i = 0; $i < $rowCount; $i++)
                                <tr class="border-t border-gray-100 hover:bg-blue-50 transition-colors barang-row">
                                    <td class="px-4 py-4">
                                        <input type="text" name="nama_barang[]" value="{{ old('nama_barang.' . $i) }}"
                                            class="barang-name w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors mb-2"
                                            list="barang-list" placeholder="Nama Barang">

                                        <input type="hidden" name="id_barang[]" value="{{ old('id_barang.' . $i) }}"
                                            class="id-barang">

                                        <div
                                            class="new-barang-fields space-y-2 {{ old('id_barang.' . $i) ? 'hidden' : '' }}">
                                            <select name="id_kategori_new[]"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                                                <option value="">-- Pilih Kategori --</option>
                                                @foreach ($kategori as $k)
                                                    <option value="{{ $k->id_kategori }}"
                                                        {{ old('id_kategori_new.' . $i) == $k->id_kategori ? 'selected' : '' }}>
                                                        {{ $k->nama_kategori }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input type="text" name="barcode_new[]" placeholder="Barcode"
                                                value="{{ old('barcode_new.' . $i) }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">

                                            @error('barcode_new.' . $i)
                                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                            @enderror

                                            <input type="number" step="0.01" name="harga_jual_new[]"
                                                placeholder="Harga jual" value="{{ old('harga_jual_new.' . $i) }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">

                                            @error('harga_jual_new.' . $i)
                                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </td>

                                    <td class="px-4 py-4">
                                        <input type="number" name="jumlah[]" value="{{ old('jumlah.' . $i, 1) }}"
                                            min="1"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-center jumlah">
                                    </td>

                                    <td class="px-4 py-4">
                                        <input type="text" name="satuan[]" value="{{ old('satuan.' . $i, 'pcs') }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-center">
                                    </td>

                                    <td class="px-4 py-4">
                                        <input type="number" name="harga_beli[]"
                                            value="{{ old('harga_beli.' . $i, 0) }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-right harga">
                                    </td>

                                    <td class="px-4 py-4">
                                        <input type="number" readonly
                                            value="{{ old('jumlah.' . $i, 1) * old('harga_beli.' . $i, 0) }}"
                                            class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-right subtotal">
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <button type="button"
                                            class="inline-flex items-center justify-center w-8 h-8 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-colors remove">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>

                <button type="button" id="add-row"
                    class="mt-6 inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl hover:shadow-lg transition-all duration-200 font-medium shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    ➕ Tambah Barang
                </button>

                <datalist id="barang-list">
                    @foreach ($barang as $b)
                        <option data-id="{{ $b->id_barang }}" value="{{ $b->nama_barang }}"></option>
                    @endforeach
                </datalist>
            </div>

            {{-- ACTION --}}
            <div class="flex justify-end gap-4 mt-8">
                <a href="{{ route('pembelian.index') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-xl font-medium transition-all duration-200 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    ← Kembali
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:shadow-lg transition-all duration-200 font-medium shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    ✓ Simpan Pembelian
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        // helper to show/hide new fields based on whether barang already exists
        function toggleNewFields(row) {
            const nameInput = row.querySelector('.barang-name');
            const idInput = row.querySelector('.id-barang');
            const container = row.querySelector('.new-barang-fields');
            if (nameInput && container && idInput) {
                const value = nameInput.value.trim();
                if (value === '') {
                    idInput.value = '';
                    container.classList.add('hidden');
                    return;
                }
                // check against datalist map
                if (existingMap[value]) {
                    idInput.value = existingMap[value];
                    container.classList.add('hidden');
                } else {
                    idInput.value = '';
                    container.classList.remove('hidden');
                }
            }
        }

        // build map of existing barang name -> id
        const existingMap = {};
        document.querySelectorAll('#barang-list option').forEach(opt => {
            existingMap[opt.value] = opt.dataset.id;
        });

        // tambah baris
        document.getElementById('add-row').addEventListener('click', function() {
            let table = document.querySelector('#tabel-barang tbody');
            let row = table.rows[0].cloneNode(true);

            // reset inputs
            row.querySelectorAll('input').forEach(input => input.value = '');
            row.querySelectorAll('select').forEach(sel => sel.selectedIndex = 0);
            row.querySelector('.jumlah').value = 1;
            row.querySelector('.harga').value = 0;
            row.querySelector('.subtotal').value = 0;

            // hide new-field container by default
            const container = row.querySelector('.new-barang-fields');
            if (container) container.classList.add('hidden');

            table.appendChild(row);
        });

        // hapus baris
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove')) {
                let rows = document.querySelectorAll('#tabel-barang tbody tr');
                if (rows.length > 1) {
                    e.target.closest('tr').remove();
                }
            }
        });

        // toggle new fields when user types or changes barang name
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('barang-name')) {
                toggleNewFields(e.target.closest('tr'));
            }
        });

        // hitung subtotal
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('jumlah') || e.target.classList.contains('harga')) {
                let row = e.target.closest('tr');
                let jumlah = row.querySelector('.jumlah').value || 0;
                let harga = row.querySelector('.harga').value || 0;
                row.querySelector('.subtotal').value = jumlah * harga;
            }
        });
    </script>
@endsection
