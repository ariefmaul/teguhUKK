@extends('layouts.super')

@section('title', 'Tambah Pembelian')

@section('content')
    <div class="max-w-7xl mx-auto p-6">

        {{-- HEADER --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">🧾 Tambah Pembelian</h1>
            <p class="text-sm text-gray-500 dark:text-gray-300">Input data pembelian barang</p>
        </div>

        <form action="{{ route('pembelian.store') }}" method="POST">
            @csrf

            {{-- ERROR GLOBAL --}}
            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4">
                    <div class="text-sm font-semibold text-red-700 mb-2">
                        Terjadi kesalahan:
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- HEADER PEMBELIAN --}}
            <div class="bg-white rounded-xl shadow p-6 mb-6 dark:text-gray-300 dark:bg-slate-800">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div>
                        <label class="block text-sm font-semibold mb-1">Supplier</label>
                        <select name="id_supplier" required
                            class="w-full rounded-lg {{ $errors->has('id_supplier') ? 'border-red-500' : 'border-gray-300 dark:bg-slate-900 dark:border-slate-700 ' }} focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-900 dark:border-gray-700">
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

                    <div>
                        <label class="block text-sm font-semibold mb-1">Tanggal Pembelian</label>
                        <input type="date" name="tanggal_pembelian" required value="{{ old('tanggal_pembelian') }}"
                            class="w-full rounded-lg {{ $errors->has('tanggal_pembelian') ? 'border-red-500' : 'border-gray-300 dark:bg-slate-900 dark:border-slate-700 ' }} focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-900 dark:border-slate-700 ">
                        @error('tanggal_pembelian')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Jenis Transaksi</label>
                        <select name="jenis_transaksi" required
                            class="w-full rounded-lg {{ $errors->has('jenis_transaksi') ? 'border-red-500' : 'border-gray-300 dark:bg-slate-900 dark:border-slate-700 ' }} focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-900 dark:border-slate-700 ">
                            <option value="tunai" {{ old('jenis_transaksi') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="kredit" {{ old('jenis_transaksi') == 'kredit' ? 'selected' : '' }}>Kredit
                            </option>
                        </select>
                        @error('jenis_transaksi')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Cara Bayar</label>
                        <input type="text" name="cara_bayar" value="{{ old('cara_bayar') }}"
                            placeholder="Cash / Transfer"
                            class="w-full rounded-lg {{ $errors->has('cara_bayar') ? 'border-red-500' : 'border-gray-300 dark:bg-slate-900 dark:border-slate-700 ' }} focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-900 dark:border-slate-700 ">
                        @error('cara_bayar')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold mb-1">Catatan</label>
                        <textarea name="note" rows="2"
                            class="w-full rounded-lg {{ $errors->has('note') ? 'border-red-500' : 'border-gray-300 dark:bg-slate-900 dark:border-slate-700 ' }} focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-900 dark:border-slate-700 ">{{ old('note') }}</textarea>
                        @error('note')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- DETAIL PEMBELIAN --}}
            <div class="bg-white rounded-xl shadow p-6 dark:bg-slate-800 dark:text-gray-200">
                <h2 class="text-lg font-semibold mb-4 dark:bg-slate-800">📦 Detail Barang</h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border dark:border-slate-700 " id="tabel-barang">
                        <thead class="bg-gray-100 dark:bg-slate-800">
                            <tr>
                                <th class="px-3 py-2 text-left">Barang</th>
                                <th class="px-3 py-2 text-center w-28">Jumlah</th>
                                <th class="px-3 py-2 text-center w-32">Satuan</th>
                                <th class="px-3 py-2 text-right w-40">Harga Beli</th>
                                <th class="px-3 py-2 text-right w-40">Subtotal</th>
                                <th class="px-3 py-2 text-center w-16">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $oldNamaBarang = old('nama_barang', []);
                                $rowCount = count($oldNamaBarang) > 0 ? count($oldNamaBarang) : 1;
                            @endphp

                            @for ($i = 0; $i < $rowCount; $i++)
                                <tr class="border-t dark:border-slate-700  barang-row">
                                    <td class="px-3 py-2">
                                        <input type="text" name="nama_barang[]" value="{{ old('nama_barang.' . $i) }}"
                                            class="barang-name w-full rounded-lg border-gray-300 dark:bg-slate-900 dark:border-slate-700 "
                                            list="barang-list" placeholder="Nama Barang">

                                        <input type="hidden" name="id_barang[]" value="{{ old('id_barang.' . $i) }}"
                                            class="id-barang">

                                        <div
                                            class="new-barang-fields mt-2
            {{ old('id_barang.' . $i) ? 'hidden' : '' }}">

                                            <select name="id_kategori_new[]"
                                                class="w-full rounded-lg border-gray-300 dark:bg-slate-900 dark:border-slate-700  mb-1">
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
                                                class="w-full rounded-lg border-gray-300 dark:bg-slate-900 dark:border-slate-700 dark:text-white mb-1">

                                            @error('barcode_new.' . $i)
                                                <p class="text-xs text-red-500 mb-1">{{ $message }}</p>
                                            @enderror

                                            <input type="number" step="0.01" name="harga_jual_new[]"
                                                placeholder="Harga jual" value="{{ old('harga_jual_new.' . $i) }}"
                                                class="w-full rounded-lg border-gray-300 dark:bg-slate-900 dark:border-slate-700 ">

                                            @error('harga_jual_new.' . $i)
                                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                            @enderror

                                        </div>
                                    </td>

                                    <td class="px-3 py-2">
                                        <input type="number" name="jumlah[]" value="{{ old('jumlah.' . $i, 1) }}"
                                            min="1"
                                            class="w-full rounded-lg border-gray-300 dark:bg-slate-900 dark:border-slate-700  jumlah">
                                    </td>

                                    <td class="px-3 py-2">
                                        <input type="text" name="satuan[]" value="{{ old('satuan.' . $i, 'pcs') }}"
                                            class="w-full rounded-lg border-gray-300 dark:bg-slate-900 dark:border-slate-700 ">
                                    </td>

                                    <td class="px-3 py-2">
                                        <input type="number" name="harga_beli[]" value="{{ old('harga_beli.' . $i, 0) }}"
                                            class="w-full rounded-lg border-gray-300 dark:bg-slate-900 dark:border-slate-700  harga">
                                    </td>

                                    <td class="px-3 py-2">
                                        <input type="number" readonly
                                            value="{{ old('jumlah.' . $i, 1) * old('harga_beli.' . $i, 0) }}"
                                            class="w-full rounded-lg bg-gray-100 border-gray-300 dark:bg-slate-900 dark:border-slate-700  subtotal">
                                    </td>

                                    <td class="px-3 py-2 text-center">
                                        <button type="button"
                                            class="remove px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                            ✕
                                        </button>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>

                <button type="button" id="add-row"
                    class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 dark:bg-indigo-600 dark:hover:bg-slate-700">
                    ➕ Tambah Barang
                </button>

                <datalist id="barang-list">
                    @foreach ($barang as $b)
                        <option data-id="{{ $b->id_barang }}" value="{{ $b->nama_barang }}"></option>
                    @endforeach
                </datalist>
            </div>

            {{-- ACTION --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('pembelian.index') }}" class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
                    Kembali
                </a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                    Simpan Pembelian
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
