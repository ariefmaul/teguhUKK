@extends('layouts.super')

@section('content')
    <div class="py-12">


        <div class="max-w-2xl bg-slate-900 border border-slate-700 rounded-2xl shadow p-6 mx-auto">

            <h2 class="text-lg font-semibold text-white mb-6">
                Tambah User
            </h2>


            {{-- @if ($errors->any())
    <div class="mb-4 p-4 rounded-lg bg-red-600 text-white text-sm">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}
            <form action="{{ route('users.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Nama -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Nama
                    </label>
                    <input type="text" name="nama_lengkap"
                        class="w-full rounded-lg bg-slate-800 border border-slate-700
                       text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan nama" value="{{ old('nama_lengkap') }}">
                    @error('nama_lengkap')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- username --}}
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Username
                    </label>
                    <input type="text" name="username"
                        class="w-full rounded-lg bg-slate-800 border border-slate-700
                       text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan username" value="{{ old('username') }}">
                    @error('username')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Email
                    </label>
                    <input type="email" name="email"
                        class="w-full rounded-lg bg-slate-800 border border-slate-700
                       text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan email" value="{{ old('email') }}">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Password
                    </label>
                    <input type="password" name="password"
                        class="w-full rounded-lg bg-slate-800 border border-slate-700
                       text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan password" value="{{ old('password') }}">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Confirm Password
                    </label>
                    <input type="password" name="password_confirmation"
                        class="w-full rounded-lg bg-slate-800 border border-slate-700
                       text-white px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
                        placeholder="Masukkan konfirmasi password" value="{{ old('password_confirmation') }}">
                    @error('password_confirmation')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role -->
                <!-- Role -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Role
                    </label>
                    <select name="id_role" id="roleSelect"
                        class="w-full rounded-lg bg-slate-800 border border-slate-700
               text-white px-4 py-2
               focus:outline-none focus:ring-2 focus:ring-blue-500
               transition">
                        <option value="">-- Pilih Role --</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id_role }}" data-role="{{ strtolower($role->nama_role) }}">
                                {{ $role->nama_role }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_role')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sekolah (Hidden by default) -->
                <div id="sekolahField">
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Sekolah
                    </label>

                    @if (auth()->user()->id_role == 1)
                        {{-- Super Admin bisa pilih --}}
                        <select name="id_sekolah"
                            class="w-full rounded-lg bg-slate-800 border border-slate-700
                   text-white px-4 py-2
                   focus:outline-none focus:ring-2 focus:ring-blue-500
                   transition">

                            <option value="">-- Pilih Sekolah --</option>

                            @foreach ($sekolahs as $sekolah)
                                <option value="{{ $sekolah->id_sekolah }}"
                                    {{ old('id_sekolah') == $sekolah->id_sekolah ? 'selected' : '' }}>
                                    {{ $sekolah->nama_sekolah }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        {{-- Admin Sekolah otomatis --}}
                        <select disabled
                            class="w-full rounded-lg bg-slate-700 border border-slate-600
                   text-slate-300 px-4 py-2 cursor-not-allowed">
                            <option>
                                {{ auth()->user()->sekolah->nama_sekolah ?? '-' }}
                            </option>
                        </select>

                        {{-- Hidden input supaya tetap terkirim --}}
                        <input type="hidden" name="id_sekolah" value="{{ auth()->user()->id_sekolah }}">
                    @endif

                    @error('id_sekolah')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Button -->
                <div class="pt-4 flex gap-3">
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700
                       text-white text-sm font-medium rounded-lg shadow
                       transition">
                        Simpan
                    </button>

                    <a href="{{ route('users.index') }}"
                        class="px-5 py-2 bg-slate-700 hover:bg-slate-600
                      text-white text-sm font-medium rounded-lg transition">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        const roleSelect = document.getElementById('roleSelect');
        const sekolahField = document.getElementById('sekolahField');

        roleSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const roleName = selectedOption.getAttribute('data-role');

            if (roleName !== 'super admin') {
                sekolahField.classList.remove('hidden');
            } else {
                sekolahField.classList.add('hidden');
            }
        });
    </script>
@endsection
