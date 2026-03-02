<x-guest-layout>

    <div class="min-h-screen flex">

        {{-- Left Branding --}}
        <div
            class="hidden lg:flex w-1/2 bg-gradient-to-br from-slate-900 to-slate-700 text-white items-center justify-center p-12">
            <div class="max-w-md">
                <h1 class="text-4xl font-bold mb-6">
                    POS SEKOLAH
                </h1>

                <p class="text-slate-300 text-lg leading-relaxed">
                    Sistem manajemen penjualan & inventaris sekolah yang modern,
                    aman, dan terintegrasi untuk Super Admin dan Admin Sekolah.
                </p>

                <div class="mt-10 space-y-4 text-slate-300">
                    <div>✔ Multi Role Access</div>
                    <div>✔ Manajemen Barang & User</div>
                    <div>✔ Soft Delete & Restore</div>
                    <div>✔ Monitoring Terpusat</div>
                </div>
            </div>
        </div>

        {{-- Right Login Form --}}
        <div class="flex w-full lg:w-1/2 items-center justify-center bg-slate-100 dark:bg-slate-950 px-6">

            <div
                class="w-full max-w-md bg-white dark:bg-slate-900 p-8 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800">

                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                        Login Akun
                    </h2>
                    <p class="text-slate-500 text-sm mt-2">
                        Silakan masuk untuk mengakses dashboard
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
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

                    {{-- Password --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-slate-300">
                            Password
                        </label>

                        <input type="password" name="password" required
                            class="dark:text-white mt-2 w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:ring-2 focus:ring-slate-900 focus:outline-none transition">

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Remember --}}
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                            <input type="checkbox" name="remember"
                                class="rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                            Remember me
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    {{-- Button --}}
                    <button type="submit"
                        class="w-full py-3 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-700 transition shadow-lg">
                        Masuk
                    </button>

                </form>

            </div>
        </div>

    </div>

</x-guest-layout>
