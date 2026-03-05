@extends('layouts.super')

@section('title', 'Detail Pembelian')

@section('content')
    <div class="max-w-7xl mx-auto p-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

            {{-- Judul --}}
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">🧾 Detail Pembelian</h1>
                <p class="text-sm text-gray-500 dark:text-gray-300 dark:text-gray-300">Informasi lengkap pembelian</p>
            </div>

            {{-- Aksi --}}
            <div class="flex gap-2">
                <a href="{{ route('pembelian.index') }}"
                    class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-sm font-semibold transition">
                    ← Kembali
                </a>

                <a href="{{ route('pembelian.print', $pembelian->id_pembelian) }}" target="_blank"
                    class="px-4 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm font-semibold transition">
                    🖨️ Print
                </a>
            </div>

        </div>

        {{-- INFO PEMBELIAN --}}
        <div class="bg-white dark:bg-slate-800 dark:text-gray-200 rounded-xl shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">

                <div>
                    <div class="text-gray-500 dark:text-gray-300">No Faktur</div>
                    <div class="font-semibold">{{ $pembelian->nomor_faktur }}</div>
                </div>

                <div>
                    <div class="text-gray-500 dark:text-gray-300">Tanggal</div>
                    <div class="font-semibold">
                        {{ date('d-m-Y', strtotime($pembelian->tanggal_pembelian)) }}
                    </div>
                </div>

                <div>
                    <div class="text-gray-500 dark:text-gray-300">Supplier</div>
                    <div class="font-semibold">{{ $pembelian->supplier->nama ?? '-' }}</div>
                </div>

                <div>
                    <div class="text-gray-500 dark:text-gray-300">Jenis Transaksi</div>
                    <span class="inline-block mt-1 px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-semibold">
                        {{ strtoupper($pembelian->jenis_transaksi) }}
                    </span>
                </div>

                <div>
                    <div class="text-gray-500 dark:text-gray-300">Status</div>
                    @if (($pembelian->status ?? $pembelian->status_pembelian) == 'selesai')
                        <span
                            class="inline-block mt-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                            SELESAI
                        </span>
                    @else
                        <span
                            class="inline-block mt-1 px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                            DRAFT
                        </span>
                    @endif
                </div>

                <div>
                    <div class="text-gray-500 dark:text-gray-300">Cara Bayar</div>
                    <div class="font-semibold">{{ $pembelian->cara_bayar ?? '-' }}</div>
                </div>

                <div>
                    <div class="text-gray-500 dark:text-gray-300">Total</div>
                    <div class="font-bold text-lg text-indigo-600 dark:text-indigo-400">
                        Rp {{ number_format($pembelian->total_pembelian ?? $pembelian->total_bayar, 0, ',', '.') }}
                    </div>
                </div>

                @if ($pembelian->note)
                    <div class="md:col-span-3">
                        <div class="text-gray-500 dark:text-gray-300 mb-1">Catatan</div>
                        <div class="bg-gray-50 border rounded-lg p-3">
                            {{ $pembelian->note }}
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- DETAIL BARANG --}}
        <div class="bg-white dark:bg-slate-800 dark:text-gray-200 rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">📦 Detail Barang</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-gray-700 dark:bg-slate-800 dark:text-gray-200">
                        <tr>
                            <th class="px-3 py-2 text-center w-12">No</th>
                            <th class="px-3 py-2 text-left">Nama Barang</th>
                            <th class="px-3 py-2 text-center w-24">Satuan</th>
                            <th class="px-3 py-2 text-center w-24">Jumlah</th>
                            <th class="px-3 py-2 text-right w-36">Harga Beli</th>
                            <th class="px-3 py-2 text-right w-36">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach ($pembelian->details as $detail)
                            <tr class="border-t dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-600">
                                <td class="px-3 py-2 text-center">{{ $loop->iteration }}</td>
                                <td class="px-3 py-2">{{ $detail->barang->nama_barang ?? '-' }}</td>
                                <td class="px-3 py-2 text-center">{{ $detail->satuan }}</td>
                                <td class="px-3 py-2 text-center">{{ $detail->jumlah }}</td>
                                <td class="px-3 py-2 text-right">
                                    Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}
                                </td>
                                <td class="px-3 py-2 text-right font-semibold">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                            @php $grandTotal += $detail->subtotal; @endphp
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t bg-gray-100 dark:bg-slate-700 dark:border-slate-700">
                            <th colspan="5" class="px-3 py-3 text-right font-bold">TOTAL</th>
                            <th class="px-3 py-3 text-right font-bold text-indigo-600 dark:text-indigo-400">
                                Rp {{ number_format($grandTotal, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
@endsection
