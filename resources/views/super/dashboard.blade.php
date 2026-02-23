@extends('layouts.super')

@section('content')
    <div class="space-y-6">

        {{-- 1. Greeting --}}
        <div class="dark:bg-slate-900 border dark:border-slate-700 rounded-2xl p-6 shadow">
            <h1 class="text-2xl font-bold dark:text-white">
                Halo, {{ auth()->user()->nama_lengkap }}
            </h1>
            <p class="dark:text-slate-400 text-sm">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- 2. Statistik --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="dark:bg-slate-800 p-5 rounded-xl border shadow dark:border-slate-700">
                <p class="dark:text-slate-400 text-sm">Total Sekolah</p>
                <h2 class="text-2xl font-bold dark:text-white">{{ $totalSekolah }}</h2>
            </div>

            <div class="dark:bg-slate-800 p-5 rounded-xl border shadow dark:border-slate-700">
                <p class="dark:text-slate-400 text-sm">Total User</p>
                <h2 class="text-2xl font-bold dark:text-white">{{ $totalUser }}</h2>
            </div>

            <div class="dark:bg-slate-800 p-5 rounded-xl border shadow dark:border-slate-700">
                <p class="dark:text-slate-400 text-sm">Total Barang</p>
                <h2 class="text-2xl font-bold dark:text-white">{{ $totalBarang }}</h2>
            </div>

        </div>

        {{-- 3. Grafik User --}}
        {{-- <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <h2 class="text-white font-semibold mb-4">
                Grafik Penambahan User (6 Bulan Terakhir)
            </h2>
            <canvas id="chartUser"></canvas>
        </div> --}}

        {{-- 4. Aktivitas Terbaru --}}
        <div class="grid md:grid-cols-2 gap-6">

            {{-- User Terbaru --}}
            <div class="dark:bg-slate-900 border dark:border-slate-700 rounded-2xl p-6 shadow">
                <h2 class="dark:text-white font-semibold mb-4">User Terbaru</h2>
                @foreach ($userTerbaru as $user)
                    <div
                        class="flex justify-between text-sm dark:text-slate-300 border-b border-blue-100 dark:border-slate-700 pb-2 mb-2">
                        <span>{{ $user->name }}</span>
                        <span>{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Sekolah Terbaru --}}
            <div class="dark:bg-slate-900 dark:border border-slate-700 rounded-2xl p-6 shadow">
                <h2 class="dark:text-white font-semibold mb-4">Sekolah Terbaru</h2>
                @foreach ($sekolahTerbaru as $sekolah)
                    <div
                        class="flex justify-between text-sm dark:text-slate-300 border-b dark:border-slate-700 border-blue-100 pb-2 mb-2">
                        <span>{{ $sekolah->nama_sekolah }}</span>
                        <span>{{ $sekolah->created_at->format('d M Y') }}</span>
                    </div>
                @endforeach
            </div>

        </div>

    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('chartUser');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($grafikUser->pluck('bulan')) !!},
                datasets: [{
                    label: 'User Baru',
                    data: {!! json_encode($grafikUser->pluck('total')) !!},
                    backgroundColor: '#3b82f6'
                }]
            },
            options: {
                plugins: {
                    legend: {
                        labels: {
                            color: 'white'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: 'white'
                        }
                    },
                    y: {
                        ticks: {
                            color: 'white'
                        }
                    }
                }
            }
        });
    </script>
@endsection
