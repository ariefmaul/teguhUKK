@extends('layouts.super')

@section('title', 'Data Pembelian')

@section('content')
    <div class="p-8 max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-4xl font-bold text-gray-900 mb-2">📦 Data Pembelian</h2>
                <p class="text-gray-600">Kelola dan pantau semua transaksi pembelian barang</p>
            </div>
            <a href="{{ route('pembelian.create') }}"
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl shadow-lg hover:shadow-xl transition font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Pembelian
            </a>

        </div>

        {{-- ALERT --}}
        @if (session('success'))
            <div
                class="mb-6 flex items-center gap-3 rounded-xl bg-green-50 border border-green-200 px-6 py-4 text-green-700 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        {{-- TABLE --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200 text-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">No</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">No Faktur</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Tanggal</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Supplier</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Jenis</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Total</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @if ($pembelian->count() == 0)
                            <tr>
                                <td colspan="8" class="px-6 py-16">
                                    <div class="flex flex-col items-center justify-center space-y-4">

                                        <!-- Icon -->
                                        <div
                                            class="w-20 h-20 flex items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-indigo-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-blue-600"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                            </svg>
                                        </div>

                                        <!-- Title -->
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            Tidak Ada Data
                                        </h3>

                                        <!-- Description -->
                                        <p class="text-sm text-gray-500 text-center max-w-sm">
                                            Belum ada data pembelian. Mulai dengan menambahkan transaksi pembelian baru.
                                        </p>

                                    </div>
                                </td>
                            </tr>
                        @else
                            @forelse ($pembelian as $row)
                                <tr class="hover:bg-blue-50 transition">
                                    <td class="px-6 py-4 text-center font-medium text-gray-900">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                                            {{ $row->nomor_faktur }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center text-gray-700">
                                        {{ \Carbon\Carbon::parse($row->tanggal_pembelian)->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-700 font-medium">
                                        {{ $row->supplier->nama ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">
                                            {{ strtoupper($row->jenis_transaksi) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @if (($row->status ?? $row->status_pembelian) === 'selesai')
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                                SELESAI
                                            </span>
                                        @else
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                                DRAFT
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right font-bold text-gray-900">
                                        Rp {{ number_format($row->total_pembelian ?? $row->total_bayar, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('pembelian.show', $row->id_pembelian) }}"
                                                class="inline-block px-3 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition font-medium text-sm">
                                                👁️ Lihat
                                            </a>

                                            <form action="{{ route('pembelian.destroy', $row->id_pembelian) }}"
                                                method="POST" class="inline"
                                                onsubmit="return confirm('Yakin ingin menghapus pembelian ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    class="inline-block px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition font-medium text-sm">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                                        📭 Belum ada data pembelian
                                    </td>
                                </tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
