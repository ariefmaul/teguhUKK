<x-guest-layout>

    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-900 dark:to-slate-950 px-6">

        <div
            class="w-full max-w-md bg-white dark:bg-slate-900 p-8 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800">

            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                    Reset Password
                </h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                    Masukkan email Anda. Kami akan mengirimkan link untuk reset password.
                </p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 dark:text-slate-300">
                        Email
                    </label>

                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="dark:text-white mt-2 w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-slate-900 focus:outline-none transition">

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Button --}}
                <button type="submit"
                    class="w-full py-3 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-700 transition shadow-lg">
                    Kirim Link Reset
                </button>

                {{-- Back to login --}}
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}"
                        class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                        Kembali ke Login
                    </a>
                </div>

            </form>

        </div>

    </div>

</x-guest-layout>
