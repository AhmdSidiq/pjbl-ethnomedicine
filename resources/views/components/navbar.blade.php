<header class="bg-white">

    {{-- Top Header --}}
    <div class="border-b border-gray-100">
        <div class="mx-auto flex max-w-[1400px] items-center justify-between gap-6 px-6 py-3">

            {{-- University Logo --}}
            <a href="/" class="flex min-w-0 items-center gap-3">

                <div class="flex h-16 w-16 shrink-0 items-center justify-center">
                    <img
                        src="{{ asset('images/logo-unja.png') }}"
                        alt="Logo Universitas Jambi"
                        class="h-16 w-16 object-contain"
                    >
                </div>

                <div class="leading-tight">
                    <h1 class="text-xl font-extrabold tracking-tight text-slate-900 md:text-2xl">
                        UNIVERSITAS JAMBI
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-600">
                        <span class="text-orange-500">Telanai</span>
                        <span class="mx-1">•</span>
                        Jambi
                        <span class="mx-1">•</span>
                        Indonesia
                    </p>
                </div>

            </a>


            {{-- Search --}}
           <div class="hidden flex-1 justify-center lg:flex">
                <form
                    action="{{ route('search') }}"
                    method="GET"
                    class="relative w-full max-w-md"
                >
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari materi, video, atau dokumen..."
                        class="w-full rounded-full border border-gray-200 bg-white py-3 pl-5 pr-14 text-sm text-gray-700 shadow-sm outline-none transition focus:border-green-700 focus:ring-2 focus:ring-green-100"
                    >

                    <button
                        type="submit"
                        class="absolute right-1.5 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-[#00483b] text-white transition hover:bg-[#00382f]"
                        aria-label="Cari"
                    >
                        <i class='bx bx-search text-xl'></i>
                    </button>
                </form>
            </div>


            {{-- User --}}
            <div class="hidden items-center gap-3 pl-6 md:flex">

                @guest

                    <a
                        href="{{ route('login') }}"
                        class="rounded-lg px-4 py-2 text-sm font-semibold text-[#00483b] transition hover:bg-green-50"
                    >
                        Login
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="rounded-lg bg-[#00483b] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#00382f]"
                    >
                        Register
                    </a>

                @else

                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-green-50 text-xl">
                        🎓
                    </div>

                    <div class="leading-tight">
                        <p class="text-xs text-gray-500">Selamat datang</p>
                        <p class="font-bold text-gray-800">
                            {{ Auth::user()->name }}
                        </p>
                    </div>

                    {{-- Dropdown --}}
                    <div x-data="{ open: false }" class="relative">

                        <button
                            type="button"
                            @click="open = !open"
                            class="flex items-center justify-center rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700"
                        >
                            <i class='bx bx-chevron-down text-xl'></i>
                        </button>

                        <div
                            x-show="open"
                            x-cloak
                            @click.outside="open = false"
                            x-transition
                            class="absolute right-0 top-full z-[100] mt-2 w-44 rounded-xl border border-gray-100 bg-white p-2 shadow-lg"
                        >
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button
                                    type="submit"
                                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-red-50 hover:text-red-600"
                                >
                                    <i class='bx bx-log-out text-lg'></i>
                                    Logout
                                </button>
                            </form>
                        </div>

                    </div>

                @endguest

            </div>

            </div>
        </div>
    </div>


{{-- Main Navigation --}}
<div class="px-1 pb-1">

    <nav class="mx-auto max-w-[1400px] overflow-hidden rounded-b-[28px] bg-[#00483b] shadow-sm">

        <div class="flex items-center overflow-x-auto">

            {{-- Beranda --}}
            <a
                href="{{ route('home') }}"
                class="{{ request()->routeIs('home')
                    ? 'bg-[#a8d34f] text-[#073d32]'
                    : 'text-white hover:bg-[#07584b]' }}
                    flex shrink-0 items-center justify-center gap-2 px-5 py-4 text-sm font-semibold transition lg:flex-1"
            >
                <i class='bx bx-home'></i>
                Beranda
            </a>


            {{-- RPS --}}
            <a
                href="{{ route('rps') }}"
                class="{{ request()->routeIs('rps')
                    ? 'bg-[#a8d34f] text-[#073d32]'
                    : 'text-white hover:bg-[#07584b]' }}
                    flex shrink-0 items-center justify-center gap-2 px-5 py-4 text-sm font-semibold transition lg:flex-1"
            >
                <i class='bx bx-book-open'></i>
                RPS
            </a>


            {{-- Sintaks Model --}}
            <a
                href="{{ route('syntax') }}"
                class="{{ request()->routeIs('syntax')
                    ? 'bg-[#a8d34f] text-[#073d32]'
                    : 'text-white hover:bg-[#07584b]' }}
                    flex shrink-0 items-center justify-center gap-2 px-5 py-4 text-sm font-semibold transition lg:flex-1"
            >
                <i class='bx bx-git-branch'></i>
                Sintaks Model
            </a>


            {{-- Bahan Ajar --}}
            <a
                href="{{ route('materials') }}"
                class="{{ request()->routeIs('materials')
                    ? 'bg-[#a8d34f] text-[#073d32]'
                    : 'text-white hover:bg-[#07584b]' }}
                    flex shrink-0 items-center justify-center gap-2 px-5 py-4 text-sm font-semibold transition lg:flex-1"
            >
                <i class='bx bx-book-content'></i>
                Bahan Ajar
            </a>


            {{-- Video --}}
            <a
                href="{{ route('videos') }}"
                class="{{ request()->routeIs('videos')
                    ? 'bg-[#a8d34f] text-[#073d32]'
                    : 'text-white hover:bg-[#07584b]' }}
                    flex shrink-0 items-center justify-center gap-2 px-5 py-4 text-sm font-semibold transition lg:flex-1"
            >
                <i class='bx bx-play-circle'></i>
                Video
            </a>


            {{-- LKM --}}
            <a
                href="{{ route('lkm') }}"
                class="{{ request()->routeIs('lkm')
                    ? 'bg-[#a8d34f] text-[#073d32]'
                    : 'text-white hover:bg-[#07584b]' }}
                    flex shrink-0 items-center justify-center gap-2 px-5 py-4 text-sm font-semibold transition lg:flex-1"
            >
                <i class='bx bx-notepad'></i>
                LKM
            </a>


            {{-- Soal-Soal --}}
            <a
                href="{{ route('evaluation') }}"
                class="{{ request()->routeIs('evaluation')
                    ? 'bg-[#a8d34f] text-[#073d32]'
                    : 'text-white hover:bg-[#07584b]' }}
                    flex shrink-0 items-center justify-center gap-2 px-5 py-4 text-sm font-semibold transition lg:flex-1"
            >
                <i class='bx bx-task'></i>
                Soal-Soal
            </a>


            {{-- Biografi Peneliti --}}
            <a
                href="{{ route('researchers') }}"
                class="{{ request()->routeIs('researchers')
                    ? 'bg-[#a8d34f] text-[#073d32]'
                    : 'text-white hover:bg-[#07584b]' }}
                    flex shrink-0 items-center justify-center gap-2 px-5 py-4 text-sm font-semibold transition lg:flex-1"
            >
                <i class='bx bx-user'></i>
                Biografi Peneliti
            </a>

        </div>

    </nav>

</div>

</header>