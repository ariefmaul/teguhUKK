@extends('layouts.super')

@section('content')
    <div class="p-6">
        <div
            class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm mb-6 border border-slate-200 dark:border-slate-700 dark:text-white">
            <div class="">

                <!-- LEFT SECTION -->
                <div class="">
                    <h2 class="text-xl font-semibold mb-4">Laporan Pendapatan</h2>

                    <form method="get" class="mb-4 flex flex-wrap gap-3 items-end">
                        <div>
                            <label class="text-sm">Dari</label>
                            <input type="date" name="from" value="{{ request('from') }}"
                                class="border px-2 py-1 rounded dark:bg-slate-900">
                        </div>
                        <div>
                            <label class="text-sm">Sampai</label>
                            <input type="date" name="to" value="{{ request('to') }}"
                                class="border px-2 py-1 rounded dark:bg-slate-900">
                        </div>
                        <div>
                            <label class="text-sm">Cari</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama barang"
                                class="border px-2 py-1 rounded dark:bg-slate-900">
                        </div>

                        <button class="px-4 py-2 bg-slate-900 text-white rounded">Filter</button>

                        <a href="{{ route('laporan.pendapatan.pdf', request()->all()) }}"
                            class="px-4 py-2 bg-green-600 text-white rounded">
                            Download PDF
                        </a>
                    </form>

                    <div class="mb-3 font-semibold">
                        Total Pendapatan:
                        <span class="text-green-600">
                            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>


        <div class="bg-white overflow-x-auto rounded-xl dark:border border-slate-700 dark:bg-slate-900 shadow">
            <table class="min-w-full text-sm text-left dark:text-slate-300 shadow">
                <thead class="bg-gray-100 dark:bg-slate-800 ">
                    <tr>
                        <th class="p-2 ">No</th>
                        <th class="p-2 ">Tanggal</th>
                        <th class="p-2  text-right">Pendapatan Bersih</th>
                        <th class="p-2 ">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($grouped->count() == 0)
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
                        @forelse ($grouped as $item)
                            <tr class="dark:hover:bg-slate-700">
                                <td class="p-2 ">{{ $loop->iteration }}</td>
                                <td class="p-2 ">{{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') }}</td>
                                <td class="p-2  text-right">
                                    Rp {{ number_format($item->revenue, 0, ',', '.') }}
                                </td>
                                <td class="p-2  text-center">
                                    <a href="{{ route('laporan.pendapatan.detail', ['date' => $item->date] + request()->only(['from', 'to', 'search'])) }}"
                                        class="px-2 py-1 bg-blue-600 text-white rounded text-xs">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center p-4 text-gray-500">
                                    Tidak ada data
                                </td>
                            </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
