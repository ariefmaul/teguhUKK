@extends('layouts.super')

@section('title', 'Tambah Pembelian')

@section('content')
    <div class="max-w-7xl mx-auto p-6">

        {{-- HEADER --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">🧾 Tambah Pembelian</h1>
            <p class="text-sm text-gray-500">Input data pembelian barang</p>
        </div>

        <form action="{{ route('pembelian.store') }}" method="POST">
            @csrf

            {{-- HEADER PEMBELIAN --}}
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div>
                        <label class="block text-sm font-semibold mb-1">Supplier</label>
                        <select name="id_supplier" required
                            class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($supplier as $s)
                                <option value="{{ $s->id_supplier }}">{{ $s->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Tanggal Pembelian</label>
                        <input type="date" name="tanggal_pembelian" required
                            class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Jenis Transaksi</label>
                        <select name="jenis_transaksi" required
                            class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="tunai">Tunai</option>
                            <option value="kredit">Kredit</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Cara Bayar</label>
                        <input type="text" name="cara_bayar" placeholder="Cash / Transfer"
                            class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold mb-1">Catatan</label>
                        <textarea name="note" rows="2"
                            class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    </div>

                </div>
            </div>

            {{-- DETAIL PEMBELIAN --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold mb-4">📦 Detail Barang</h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border" id="tabel-barang">
                        <thead class="bg-gray-100">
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
                            <tr class="border-t">
                                <td class="px-3 py-2">
                                    <select name="barang[]" required class="w-full rounded-lg border-gray-300">
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach ($barang as $b)
                                            <option value="{{ $b->id_barang }}">{{ $b->nama_barang }}</option>
                                        @endforeach
                                    </select>
                                </td>

                                <td class="px-3 py-2">
                                    <input type="number" name="jumlah[]" value="1" min="1"
                                        class="w-full rounded-lg border-gray-300 jumlah">
                                </td>

                                <td class="px-3 py-2">
                                    <input type="text" name="satuan[]" value="pcs"
                                        class="w-full rounded-lg border-gray-300">
                                </td>

                                <td class="px-3 py-2">
                                    <input type="number" name="harga_beli[]" value="0"
                                        class="w-full rounded-lg border-gray-300 harga">
                                </td>

                                <td class="px-3 py-2">
                                    <input type="number" readonly
                                        class="w-full rounded-lg bg-gray-100 border-gray-300 subtotal">
                                </td>

                                <td class="px-3 py-2 text-center">
                                    <button type="button"
                                        class="remove px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                        ✕
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button type="button" id="add-row"
                    class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                    ➕ Tambah Barang
                </button>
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
        // tambah baris
        document.getElementById('add-row').addEventListener('click', function() {
            let table = document.querySelector('#tabel-barang tbody');
            let row = table.rows[0].cloneNode(true);

            row.querySelectorAll('input').forEach(input => input.value = '');
            row.querySelector('.jumlah').value = 1;
            row.querySelector('.harga').value = 0;
            row.querySelector('.subtotal').value = 0;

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
