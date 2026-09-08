@extends('layouts.app')

@section('content')

{{-- =========================================================
     HERO
========================================================= --}}

<section class="relative overflow-hidden bg-gradient-to-r from-[#f4f8ed] via-[#edf5e8] to-[#cfe6bd]">

    {{-- Decorative leaves --}}
    <div class="pointer-events-none absolute -left-10 top-10 text-7xl opacity-30">
        🌿
    </div>

    <div class="pointer-events-none absolute right-5 top-10 text-7xl opacity-30">
        🌿
    </div>


    <div class="relative mx-auto grid max-w-[1400px] items-center gap-8 px-8 py-14 lg:grid-cols-2 lg:px-20">

        {{-- Hero Text --}}
        <div class="z-10">

            <p class="font-serif text-2xl italic text-orange-500">
                Selamat Datang di
            </p>

            <h1 class="mt-2 text-5xl font-black leading-tight tracking-tight text-[#063d32] md:text-6xl">
                PJBL-Ethnomedicine
            </h1>

            <h2 class="mt-2 text-xl font-bold text-[#163f37] md:text-2xl">
                Platform Pembelajaran Etnobotani
            </h2>

            <p class="mt-5 max-w-xl text-sm leading-7 text-gray-700 md:text-base">
                Integrasi Project Based Learning dan Etnobotani untuk
                mengembangkan literasi sains, berpikir kreatif, dan
                kearifan lokal dalam pemanfaatan tumbuhan obat.
            </p>


            <div class="mt-7 flex flex-wrap gap-4">

                <a
                    href="#akses-cepat"
                    class="rounded-lg bg-[#005244] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#003e33]"
                >
                    <i class='bx bx-book-open'></i>
                        &nbsp; Mulai Belajar
                </a>

                <a
                    href="{{ route('guide') }}"
                    class="inline-flex items-center rounded-lg bg-white px-6 py-3 text-sm font-bold text-[#17463c] shadow-md transition hover:bg-gray-50"
                >
                    <i class='bx bx-play-circle'></i>
                    <span class="ml-2">Panduan Penggunaan</span>
                </a>

            </div>

        </div>


        {{-- Hero Visual --}}
        <div class="relative flex min-h-[360px] items-center justify-center">

            <div class="absolute h-80 w-80 rounded-full bg-green-500/10 blur-3xl"></div>

            <div class="relative flex h-[340px] w-[340px] items-center justify-center rounded-full border-[12px] border-green-600/20 bg-gradient-to-br from-green-100 to-white shadow-2xl">

                <div class="text-center">

                    <div class="text-8xl">
                        🌿
                    </div>

                    <p class="mt-4 text-xl font-black text-[#005244]">
                        Ethnomedicine
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Project Based Learning
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- Quote --}}
    <div class="absolute bottom-0 right-10 hidden max-w-xs rounded-t-3xl bg-[#005244]/95 px-8 py-5 text-center text-white shadow-xl lg:block">

        <p class="text-lg font-medium leading-6">
            “Menggali kearifan lokal,
            mengembangkan ilmu,
            menjaga keberlanjutan.”
        </p>

    </div>

</section>


{{-- =========================================================
     QUICK ACCESS
========================================================= --}}

<section id="akses-cepat" class="bg-white py-10">

    <div class="mx-auto max-w-[1200px] px-6">

        <div class="mb-7 flex items-center justify-center gap-4">

            <span class="h-px w-20 bg-gray-200"></span>

            <h2 class="text-xl font-extrabold tracking-wide text-[#17463c]">
                AKSES CEPAT
            </h2>

            <span class="h-px w-20 bg-gray-200"></span>

        </div>


        @php

    $quickMenus = [
        [
            'icon' => '▣',
            'title' => 'RPS',
            'subtitle' => 'Rencana Pembelajaran Semester',
            'color' => 'text-green-600',
            'route' => 'rps',
        ],
        [
            'icon' => '⊞',
            'title' => 'Sintaks Model',
            'subtitle' => 'Tahapan model pembelajaran',
            'color' => 'text-blue-500',
            'route' => 'syntax',
        ],
        [
            'icon' => '🌿',
            'title' => 'Bahan Ajar',
            'subtitle' => 'Materi lengkap etnobotani',
            'color' => 'text-green-600',
            'route' => 'materials',
        ],
        [
            'icon' => '▷',
            'title' => 'Video Pembelajaran',
            'subtitle' => 'Video interaktif etnobotani',
            'color' => 'text-purple-500',
            'route' => 'videos',
        ],
        [
            'icon' => '▤',
            'title' => 'Lembar Kerja Mahasiswa',
            'subtitle' => 'Aktivitas dan eksplorasi',
            'color' => 'text-orange-500',
            'route' => 'lkm',
        ],
        [
            'icon' => '☑',
            'title' => 'Soal-Soal',
            'subtitle' => 'Latihan dan evaluasi',
            'color' => 'text-red-500',
            'route' => 'evaluation',
        ],
        [
            'icon' => '♙',
            'title' => 'Biografi Peneliti',
            'subtitle' => 'Profil peneliti dan pengembang',
            'color' => 'text-cyan-600',
            'route' => 'researchers',
        ],
    ];

@endphp


        <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-7">

            @foreach ($quickMenus as $menu)

                <a
                    href="{{ route($menu['route']) }}"
                    class="group flex min-h-[155px] flex-col items-center rounded-2xl border border-gray-100 bg-white px-4 py-5 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                >

                    <div class="{{ $menu['color'] }} text-4xl">
                        {{ $menu['icon'] }}
                    </div>

                    <h3 class="mt-4 text-sm font-bold leading-tight text-gray-800">
                        {{ $menu['title'] }}
                    </h3>

                    <p class="mt-2 text-xs leading-4 text-gray-500">
                        {{ $menu['subtitle'] }}
                    </p>

                    <div class="mt-auto flex h-6 w-6 items-center justify-center rounded-full border border-green-200 text-xs text-green-600 transition group-hover:bg-green-600 group-hover:text-white">
                        →
                    </div>

                </a>

            @endforeach

        </div>

    </div>

</section>


{{-- =========================================================
     LEARNING VALUES
========================================================= --}}

<section class="bg-[#f3f6ef] py-7">

    <div class="mx-auto grid max-w-[1200px] gap-6 px-6 md:grid-cols-2 lg:grid-cols-4">

        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border-2 border-green-500 text-3xl">
                🌿
            </div>

            <div>
                <h3 class="font-bold text-[#17463c]">
                    Etnobotani
                </h3>

                <p class="mt-1 text-xs leading-5 text-gray-600">
                    Mempelajari hubungan manusia
                    dengan tumbuhan dalam konteks budaya
                    dan pengobatan tradisional.
                </p>
            </div>
        </div>


        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border-2 border-lime-500 text-3xl">
                💡
            </div>

            <div>
                <h3 class="font-bold text-[#17463c]">
                    Berpikir Kreatif
                </h3>

                <p class="mt-1 text-xs leading-5 text-gray-600">
                    Mengembangkan ide dan solusi
                    inovatif melalui proyek nyata.
                </p>
            </div>
        </div>


        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border-2 border-teal-500 text-3xl">
                🧪
            </div>

            <div>
                <h3 class="font-bold text-[#17463c]">
                    Literasi Sains
                </h3>

                <p class="mt-1 text-xs leading-5 text-gray-600">
                    Meningkatkan kemampuan berpikir
                    ilmiah dan pengambilan keputusan.
                </p>
            </div>
        </div>


        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border-2 border-green-500 text-3xl">
                🌎
            </div>

            <div>
                <h3 class="font-bold text-[#17463c]">
                    Kearifan Lokal
                </h3>

                <p class="mt-1 text-xs leading-5 text-gray-600">
                    Melestarikan pengetahuan tradisional
                    untuk masa depan berkelanjutan.
                </p>
            </div>
        </div>

    </div>

</section>

@endsection