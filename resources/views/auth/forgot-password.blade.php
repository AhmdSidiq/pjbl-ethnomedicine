<x-guest-layout>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-green-50 via-white to-blue-50 px-4 py-12 sm:px-6 lg:px-8">

        <div class="w-full max-w-md">

            {{-- Logo & Heading --}}
            <div class="mb-8 text-center">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-center">
                    <img
                        src="{{ asset('images/logo-unja.png') }}"
                        alt="Logo Universitas Jambi"
                        class="mb-4 h-20 w-20 object-contain"
                    >

                    <h1 class="text-2xl font-bold text-gray-900">
                        PJBL-Ethnomedicine
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Project Based Learning Berbasis Etnomedisin
                    </p>
                </a>
            </div>

            {{-- Forgot Password Card --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-xl sm:p-8">

                <div class="mb-6">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-green-50">
                        <i class='bx bx-lock-open-alt text-2xl text-green-600'></i>
                    </div>

                    <h2 class="text-xl font-bold text-gray-900">
                        Lupa Password?
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-500">
                        Masukkan alamat email yang kamu gunakan saat mendaftar.
                        Kami akan mengirimkan tautan untuk mengatur ulang password.
                    </p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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
                            placeholder="Masukkan email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-3 font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                    >
                        <i class='bx bx-send text-lg'></i>
                        Kirim Link Reset Password
                    </button>
                </form>

                {{-- Back to Login --}}
                <div class="mt-6 border-t border-gray-100 pt-6 text-center">
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center gap-1 text-sm font-semibold text-green-600 transition hover:text-green-700"
                    >
                        <i class='bx bx-left-arrow-alt'></i>
                        Kembali ke Login
                    </a>
                </div>

            </div>

            {{-- Back Home --}}
            <div class="mt-6 text-center">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-1 text-sm text-gray-500 transition hover:text-green-600"
                >
                    <i class='bx bx-home-alt'></i>
                    Kembali ke beranda
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>