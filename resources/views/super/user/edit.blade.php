@extends('layouts.super')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-2xl flex items-center justify-center">
                    <span class="text-2xl">✏️</span>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit User</h1>
                    <p class="text-sm text-gray-600">Perbarui informasi akun pengguna</p>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nama Lengkap --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            👤 Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_lengkap"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition @error('nama_lengkap') border-red-500 @enderror"
                            placeholder="Contoh: Ahmad Surya" value="{{ old('nama_lengkap', $user->name) }}">
                        @error('nama_lengkap')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Username --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            🔑 Username <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="username"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition @error('username') border-red-500 @enderror"
                            placeholder="Contoh: ahmad_surya" value="{{ old('username', $user->username) }}">
                        @error('username')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            📧 Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                            placeholder="Contoh: ahmad@example.com" value="{{ old('email', $user->email) }}">
                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            🛡️ Role <span class="text-red-500">*</span>
                        </label>
                        <select name="id_role" id="id_role"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition @error('id_role') border-red-500 @enderror">
                            <option value="">-- Pilih Role --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id_role }}" data-role="{{ strtolower($role->nama_role) }}"
                                    {{ old('id_role', $user->id_role) == $role->id_role ? 'selected' : '' }}>
                                    {{ $role->nama_role }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_role')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            🔒 Password <span class="text-gray-500">(Kosongkan jika tidak ingin mengubah)</span>
                        </label>
                        <input type="password" name="password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition @error('password') border-red-500 @enderror"
                            placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            🔒 Konfirmasi Password <span class="text-gray-500">(Kosongkan jika tidak ingin mengubah)</span>
                        </label>
                        <input type="password" name="password_confirmation"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition @error('password_confirmation') border-red-500 @enderror"
                            placeholder="Ulangi password" value="{{ old('password_confirmation') }}">
                        @error('password_confirmation')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Sekolah Field --}}
                <div id="sekolahField">
                    @if (auth()->user()->id_role == 1)
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                🏫 Sekolah <span class="text-red-500">*</span>
                            </label>
                            <select name="id_sekolah"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition @error('id_sekolah') border-red-500 @enderror">
                                <option value="">-- Pilih Sekolah --</option>
                                @foreach ($sekolahs as $sekolah)
                                    <option value="{{ $sekolah->id_sekolah }}"
                                        {{ old('id_sekolah', $user->id_sekolah) == $sekolah->id_sekolah ? 'selected' : '' }}>
                                        {{ $sekolah->nama_sekolah }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_sekolah')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <input type="hidden" name="id_sekolah" value="{{ auth()->user()->id_sekolah }}">
                    @endif
                </div>

                {{-- Action Buttons --}}
                <div class="pt-6 flex gap-3 border-t border-gray-200">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-bold rounded-lg shadow-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update User
                    </button>

                    <a href="{{ route('users.index') }}"
                        class="inline-flex items-center gap-2 px-8 py-3 bg-gray-400 hover:bg-gray-500 text-white font-bold rounded-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('id_role');
            const sekolahField = document.getElementById('sekolahField');

            function toggleSekolahField() {
                const selectedRole = roleSelect.options[roleSelect.selectedIndex].getAttribute('data-role');
                if (selectedRole !== 'super_admin') {
                    sekolahField.classList.remove('hidden');
                } else {
                    sekolahField.classList.add('hidden');
                    const sekolahSelect = sekolahField.querySelector('select[name="id_sekolah"]');
                    if (sekolahSelect) sekolahSelect.value = '';
                }
            }

            roleSelect.addEventListener('change', toggleSekolahField);

            // Initial check on page load
            toggleSekolahField();
        });
    </script>
@endsection
