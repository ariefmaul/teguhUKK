@extends('layouts.super')
@section('content')
    {{-- halaman managament sekolah --}}
    <div class="mb-4">
        <a href="{{ route('sekolah.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700
           text-white text-sm font-medium rounded-lg shadow
           focus:outline-none focus:ring-2 focus:ring-blue-500
           transition">
            Tambah Sekolah
        </a>
    </div>
    {{-- alert --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-600 text-white">
            {{ session('success') }}
        </div>
    @endif
    <div class="overflow-x-auto rounded-xl dark:border border-slate-700 dark:bg-slate-900 shadow">
        <table class="min-w-full text-sm text-left text-slate-300">

            <thead class="dark:bg-slate-800 text-xs uppercase tracking-wider dark:text-slate-400 text-black">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Kode Sekolah</th>
                    <th class="px-6 py-3">Nama Sekolah</th>
                    <th class="px-6 py-3">Alamat</th>
                    <th class="px-6 py-3">Website</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-700">
                @php

                $no = 1;
                @endphp
                @foreach ($sekolah as $item)
                    <tr class="dark:hover:bg-slate-800 transition text-black dark:text-slate-400">
                        <td class="px-6 py-4 font-medium dark:text-white">
                            {{ $no++ }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->kode_sekolah }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->nama_sekolah }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->alamat_sekolah }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->website }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('sekolah.edit', $item->id_sekolah) }}"
                                class="inline-flex items-center px-3 py-1 bg-yellow-500 hover:bg-yellow-600
                       text-white text-xs font-medium rounded-lg transition">
                                Edit
                            </a>

                            <form action="{{ route('sekolah.destroy', $item->id_sekolah) }}" method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus sekolah ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-1 bg-red-600 hover:bg-red-700
                                text-white text-xs font-medium rounded-lg transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endsection
