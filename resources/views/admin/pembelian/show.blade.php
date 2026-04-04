@extends('layouts.super')

@section('title', 'Detail Pembelian')

@section('content')
    <div class="max-w-7xl mx-auto p-8">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

            {{-- Judul --}}
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">🧾 Detail Pembelian</h1>
                <p class="text-gray-600">Informasi lengkap dan detail transaksi pembelian</p>
            </div>

            {{-- Aksi --}}
            <div class="flex gap-3">
                <a href="{{ route('pembelian.index') }}"
                    class="px-6 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium transition">
                    ← Kembali
                </a>

                <a href="{{ route('pembelian.print', $pembelian->id_pembelian) }}" target="_blank"
                    class="px-6 py-2 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 text-white hover:shadow-lg font-medium transition">
                    🖨️ Print
                </a>
            </div>

        </div>

        {{-- INFO PEMBELIAN --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">

                <div class="space-y-1">
                    <div class="text-gray-500 font-medium">No Faktur</div>
                    <div class="text-lg font-bold text-gray-900">{{ $pembelian->nomor_faktur }}</div>
                </div>

                <div class="space-y-1">
                    <div class="text-gray-500 font-medium">Tanggal</div>
                    <div class="text-lg font-bold text-gray-900">
                        {{ date('d-m-Y', strtotime($pembelian->tanggal_pembelian)) }}
                    </div>
                </div>

                <div class="space-y-1">
                    <div class="text-gray-500 font-medium">Supplier</div>
                    <div class="text-lg font-bold text-gray-900">{{ $pembelian->supplier->nama ?? '-' }}</div>
                </div>

                <div class="space-y-2">
                    <div class="text-gray-500 font-medium">Jenis Transaksi</div>
                    <span class="inline-block px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold">
                        {{ strtoupper($pembelian->jenis_transaksi) }}
                    </span>
                </div>

                <div class="space-y-2">
                    <div class="text-gray-500 font-medium">Status</div>
                    @if (($pembelian->status ?? $pembelian->status_pembelian) == 'selesai')
                        <span class="inline-block px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                            SELESAI
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                            DRAFT
                        </span>
                    @endif
                </div>

                <div class="space-y-1">
                    <div class="text-gray-500 font-medium">Cara Bayar</div>
                    <div class="text-lg font-bold text-gray-900">{{ $pembelian->cara_bayar ?? '-' }}</div>
                </div>

                <div class="space-y-1">
                    <div class="text-gray-500 font-medium">Total</div>
                    <div class="text-2xl font-bold text-blue-600">
                        Rp {{ number_format($pembelian->total_pembelian ?? $pembelian->total_bayar, 0, ',', '.') }}
                    </div>
                </div>

                @if ($pembelian->note)
                    <div class="md:col-span-3 space-y-2">
                        <div class="text-gray-500 font-medium">Catatan</div>
                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 text-gray-700">
                            {{ $pembelian->note }}
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- DETAIL BARANG --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h2 class="text-lg font-semibold mb-4 text-gray-900">📦 Detail Barang</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-center font-semibold text-gray-700 w-12">No</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">Nama Barang</th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-700 w-24">Satuan</th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-700 w-24">Jumlah</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-700 w-36">Harga Beli</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-700 w-36">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php $grandTotal = 0; @endphp
                        @foreach ($pembelian->details as $detail)
                            <tr class="hover:bg-blue-50 transition">
                                <td class="px-6 py-4 text-center font-medium text-gray-900">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-gray-900 font-medium">{{ $detail->barang->nama_barang ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center text-gray-700">{{ $detail->satuan }}</td>
                                <td class="px-6 py-4 text-center text-gray-700">{{ $detail->jumlah }}</td>
                                <td class="px-6 py-4 text-right font-medium text-gray-900">
                                    Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-900">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                            @php $grandTotal += $detail->subtotal; @endphp
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-gradient-to-r from-blue-50 to-indigo-50 border-t-2 border-b border-gray-200">
                            <th colspan="5" class="px-6 py-4 text-right font-bold text-gray-900">TOTAL</th>
                            <th class="px-6 py-4 text-right font-bold text-blue-600">
                                Rp {{ number_format($grandTotal, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
@endsection
