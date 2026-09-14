<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-green-50 via-white to-blue-50">
        <div class="flex min-h-screen items-center justify-center px-4 py-12 sm:px-6 lg:px-8">

            <div class="w-full max-w-md">

                {{-- Logo & Heading --}}
                <div class="mb-8 text-center">
                    <a href="{{ route('home') }}" class="inline-flex flex-col items-center">
                        <img
                            src="{{ asset('images/logo-unja.png') }}"
                            alt="Universitas Jambi"
                            class="mb-4 h-20 w-auto"
                        >

                        <h1 class="text-2xl font-bold text-gray-900">
                            PJBL-Ethnomedicine
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Project Based Learning Berbasis Etnomedisin
                        </p>
                    </a>
                </div>

                {{-- Login Card --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-xl sm:p-8">

                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-900">
                            Selamat Datang Kembali
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Silakan masuk untuk melanjutkan pembelajaran.
                        </p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status
                        class="mb-4"
                        :status="session('status')"
                    />

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <x-input-label
                                for="email"
                                :value="__('Email')"
                                class="mb-2"
                            />

                            <x-text-input
                                id="email"
                                class="block w-full rounded-xl border-gray-200 px-4 py-3 focus:border-green-500 focus:ring-green-500"
                                type="email"
                                name="email"
                                :value="old('email')"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Masukkan email"
                            />

                            <x-input-error
                                :messages="$errors->get('email')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Password --}}
                        <div>
                            <x-input-label
                                for="password"
                                :value="__('Password')"
                                class="mb-2"
                            />

                            <x-text-input
                                id="password"
                                class="block w-full rounded-xl border-gray-200 px-4 py-3 focus:border-green-500 focus:ring-green-500"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                            />

                            <x-input-error
                                :messages="$errors->get('password')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Remember --}}
                        <div class="flex items-center justify-between">
                            <label for="remember_me" class="inline-flex items-center">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500"
                                    name="remember"
                                >

                                <span class="ms-2 text-sm text-gray-600">
                                    Ingat saya
                                </span>
                            </label>

                            <!-- @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-sm font-medium text-green-600 hover:text-green-700"
                                >
                                    Lupa password?
                                </a>
                            @endif -->
                        </div>

                        {{-- Submit --}}
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-3 font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                        >
                            <i class='bx bx-log-in text-lg'></i>
                            Masuk
                        </button>
                    </form>

                    {{-- Register --}}
                    <div class="mt-6 border-t border-gray-100 pt-6 text-center">
                        <p class="text-sm text-gray-500">
                            Belum memiliki akun?
                            <a
                                href="{{ route('register') }}"
                                class="font-semibold text-green-600 hover:text-green-700"
                            >
                                Daftar sekarang
                            </a>
                        </p>
                    </div>
                </div>

                {{-- Back Home --}}
                <div class="mt-6 text-center">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-1 text-sm text-gray-500 transition hover:text-green-600"
                    >
                        <i class='bx bx-left-arrow-alt'></i>
                        Kembali ke beranda
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>