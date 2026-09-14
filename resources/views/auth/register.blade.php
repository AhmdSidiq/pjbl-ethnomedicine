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

                {{-- Register Card --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-xl sm:p-8">

                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-900">
                            Buat Akun
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Daftar untuk mengakses pembelajaran PJBL-Ethnomedicine.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-5">
                        @csrf

                        {{-- Name --}}
                        <div>
                            <x-input-label
                                for="name"
                                :value="__('Nama')"
                                class="mb-2"
                            />

                            <x-text-input
                                id="name"
                                class="block w-full rounded-xl border-gray-200 px-4 py-3 focus:border-green-500 focus:ring-green-500"
                                type="text"
                                name="name"
                                :value="old('name')"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Masukkan nama lengkap"
                            />

                            <x-input-error
                                :messages="$errors->get('name')"
                                class="mt-2"
                            />
                        </div>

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
                                autocomplete="new-password"
                                placeholder="Buat password"
                            />

                            <x-input-error
                                :messages="$errors->get('password')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Confirm Password --}}
                        <div>
                            <x-input-label
                                for="password_confirmation"
                                :value="__('Konfirmasi Password')"
                                class="mb-2"
                            />

                            <x-text-input
                                id="password_confirmation"
                                class="block w-full rounded-xl border-gray-200 px-4 py-3 focus:border-green-500 focus:ring-green-500"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Ulangi password"
                            />

                            <x-input-error
                                :messages="$errors->get('password_confirmation')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Submit --}}
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-3 font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                        >
                            <i class='bx bx-user-plus text-lg'></i>
                            Daftar
                        </button>
                    </form>

                    {{-- Login --}}
                    <div class="mt-6 border-t border-gray-100 pt-6 text-center">
                        <p class="text-sm text-gray-500">
                            Sudah memiliki akun?
                            <a
                                href="{{ route('login') }}"
                                class="font-semibold text-green-600 hover:text-green-700"
                            >
                                Masuk di sini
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