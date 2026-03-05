@extends('layouts.super')

@section('title', 'Data Pembelian')

@section('content')
    <div class="p-6 max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">📦 Data Pembelian</h1>
                <p class="text-sm text-gray-500 dark:text-gray-300">Daftar transaksi pembelian</p>
            </div>
            <a href="{{ route('pembelian.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Pembelian
            </a>

        </div>

        {{-- ALERT --}}
        @if (session('success'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-green-100 px-4 py-3 text-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- TABLE --}}
        <div class="bg-white rounded-xl shadow overflow-hidden dark:bg-slate-700">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm dark:text-gray-200">
                    <thead class="bg-gray-100 text-gray-700 dark:bg-slate-800 dark:text-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-center">No</th>
                            <th class="px-4 py-3 text-left">No Faktur</th>
                            <th class="px-4 py-3 text-center">Tanggal</th>
                            <th class="px-4 py-3 text-left">Supplier</th>
                            <th class="px-4 py-3 text-center">Jenis</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @if ($pembelian->count() == 0)
                            <tr>
                                <td colspan="17" class="px-6 py-10 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-3">

                                        <!-- Icon -->
                                        <div
                                            class="w-16 h-16 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-700">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-8 h-8 text-slate-400 dark:text-slate-300" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                            </svg>
                                        </div>

                                        <!-- Title -->
                                        <h3 class="text-base font-semibold text-slate-700 dark:text-slate-200">
                                            Tidak Ada Data
                                        </h3>

                                        <!-- Description -->
                                        <p class="text-sm text-slate-500 dark:text-slate-400">
                                            Belum ada data yang tersedia pada halaman ini.
                                        </p>

                                    </div>
                                </td>
                            </tr>
                        @else
                            @forelse ($pembelian as $row)
                                <tr class="hover:bg-gray-50 transition dark:hover:bg-slate-600">
                                    <td class="px-4 py-3 text-center font-medium">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-4 py-3 font-semibold text-indigo-600 dark:text-indigo-400">
                                        {{ $row->nomor_faktur }}
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        {{ \Carbon\Carbon::parse($row->tanggal_pembelian)->format('d M Y') }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $row->supplier->nama ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            {{ strtoupper($row->jenis_transaksi) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        @if (($row->status ?? $row->status_pembelian) === 'selesai')
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                SELESAI
                                            </span>
                                        @else
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                                DRAFT
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-right font-semibold">
                                        Rp {{ number_format($row->total_pembelian ?? $row->total_bayar, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-center space-x-2">
                                        <a href="{{ route('pembelian.show', $row->id_pembelian) }}"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border text-indigo-600 hover:bg-indigo-50">
                                            👁️
                                        </a>

                                        <form action="{{ route('pembelian.destroy', $row->id_pembelian) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus pembelian ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border text-red-600 hover:bg-red-50">
                                                🗑️
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-10 text-center text-gray-500">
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
