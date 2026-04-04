@extends('layouts.super')

@section('content')
    <div class="space-y-8">

        {{-- 1. HERO SECTION --}}
        <div
            class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 rounded-3xl shadow-2xl p-8 text-white border border-blue-400 border-opacity-30">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-5xl font-bold mb-2">👋 Halo, {{ auth()->user()->nama_lengkap }}</h1>
                    <p class="text-blue-100 text-lg">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="hidden lg:block text-8xl opacity-20">📊</div>
            </div>
        </div>

        {{-- 2. STATISTIK CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-xl transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                        <span class="text-2xl">🏫</span>
                    </div>
                    <div class="text-blue-600 text-sm font-bold">Total</div>
                </div>
                <p class="text-gray-600 text-sm mb-1">Total Sekolah</p>
                <h2 class="text-4xl font-bold text-gray-900">{{ $totalSekolah }}</h2>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-xl transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center">
                        <span class="text-2xl">👥</span>
                    </div>
                    <div class="text-indigo-600 text-sm font-bold">Total</div>
                </div>
                <p class="text-gray-600 text-sm mb-1">Total User</p>
                <h2 class="text-4xl font-bold text-gray-900">{{ $totalUser }}</h2>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-xl transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center">
                        <span class="text-2xl">📦</span>
                    </div>
                    <div class="text-purple-600 text-sm font-bold">Total</div>
                </div>
                <p class="text-gray-600 text-sm mb-1">Total Barang</p>
                <h2 class="text-4xl font-bold text-gray-900">{{ $totalBarang }}</h2>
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
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center">
                        <span class="text-xl">👤</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">User Terbaru</h2>
                </div>
                <div class="space-y-3">
                    @forelse ($userTerbaru as $user)
                        <div
                            class="flex items-center justify-between p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                            <span class="font-medium text-gray-900">{{ $user->name }}</span>
                            <span class="text-xs text-gray-500">{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Tidak ada data</p>
                    @endforelse
                </div>
            </div>

            {{-- Sekolah Terbaru --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center">
                        <span class="text-xl">🏫</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">Sekolah Terbaru</h2>
                </div>
                <div class="space-y-3">
                    @forelse ($sekolahTerbaru as $sekolah)
                        <div
                            class="flex items-center justify-between p-3 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition">
                            <span class="font-medium text-gray-900">{{ $sekolah->nama_sekolah }}</span>
                            <span class="text-xs text-gray-500">{{ $sekolah->created_at->format('d M Y') }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Tidak ada data</p>
                    @endforelse
                </div>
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
