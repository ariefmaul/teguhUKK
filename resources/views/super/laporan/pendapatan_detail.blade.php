@extends('layouts.super')

@section('content')
    <div class="p-6">
        <div
            class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm mb-6 border border-slate-200 dark:border-slate-700 dark:text-white">
            <div>

                <div class="flex justify-between items-start flex-wrap gap-4">

                    <!-- LEFT SECTION -->
                    <div>
                        <h2 class="text-xl font-semibold mb-2">
                            Detail Pendapatan
                            {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
                        </h2>

                        <div class="mb-3 font-semibold">
                            Total Pendapatan:
                            <span class="text-green-600">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- RIGHT SECTION (BUTTON) -->
                    <div class="flex gap-2">
                        <a href="{{ route('laporan.pendapatan.detail.pdf', ['date' => $date]) }}"
                            class="px-4 py-2 bg-green-600 text-white rounded">
                            Download PDF
                        </a>

                        <a href="{{ route('laporan.pendapatan') }}" class="px-4 py-2 bg-gray-500 text-white rounded">
                            Kembali
                        </a>
                    </div>

                </div>

            </div>
        </div>

        <div class="bg-white overflow-x-auto rounded-xl dark:border border-slate-700 dark:bg-slate-900 shadow">
            <table class="min-w-full text-sm text-left dark:text-slate-300">
                <thead class="bg-gray-100 dark:bg-slate-800">
                    <tr>
                        <th class="p-2 ">No</th>
                        <th class="p-2 ">No. Faktur</th>
                        <th class="p-2 ">Pelanggan</th>
                        <th class="p-2 ">Barang</th>
                        <th class="p-2  text-right">Harga Kotor</th>
                        <th class="p-2  text-right">Pendapatan Bersih</th>
                    </tr>
                </thead>
                <tbody>

                    @if ($penjualans->count() == 0)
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
                        @forelse ($penjualans as $penjualan)
                            <tr class="dark:hover:bg-slate-700">
                                <td class="p-2 ">{{ $loop->iteration }}</td>
                                <td class="p-2 ">{{ $penjualan->id_penjualan }}</td>
                                <td class="p-2 ">{{ $penjualan->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                                <td class="p-2 ">
                                    <ul class="list-disc pl-5">
                                        @foreach ($penjualan->detailPenjualans as $d)
                                            <li>{{ $d->barang->nama_barang ?? '-' }} (x{{ $d->jumlah_barang }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="p-2  text-right">
                                    Rp {{ number_format($penjualan->gross, 0, ',', '.') }}
                                </td>
                                <td class="p-2  text-right">
                                    Rp {{ number_format($penjualan->net, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-4 text-gray-500">
                                    Tidak ada transaksi pada tanggal ini
                                </td>
                            </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
