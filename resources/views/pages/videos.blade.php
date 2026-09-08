@extends('layouts.app')

@section('content')

<section class="bg-gray-50 px-6 py-16 md:py-20">
    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-widest text-green-600">
                Video Pembelajaran
            </p>

            <h1 class="mt-3 text-4xl font-black leading-tight text-[#12483c] md:text-5xl">
                Video Pembelajaran
            </h1>

            <p class="mt-5 text-base leading-7 text-gray-600">
                Kumpulan video pembelajaran yang mendukung proses pembelajaran
                PJBL-Ethnomedicine.
            </p>
        </div>

        {{-- Video List --}}
        <div class="mt-12 grid gap-7 md:grid-cols-2 lg:grid-cols-3">

            {{-- Video 1 --}}
            <div class="overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="relative flex aspect-video items-center justify-center bg-[#dfeee1]">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#00483b] text-2xl text-white shadow-lg">
                        ▶
                    </div>

                    <span class="absolute bottom-3 left-3 rounded-lg bg-white/90 px-3 py-1 text-xs font-semibold text-[#12483c]">
                        Video 01
                    </span>
                </div>

                <div class="p-6">
                    <h2 class="text-xl font-black text-[#12483c]">
                        Pengenalan PJBL-Ethnomedicine
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-gray-500">
                        Video pembelajaran mengenai PJBL-Ethnomedicine.
                    </p>

                    <button
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                    >
                        ▶ Tonton Video
                    </button>
                </div>
            </div>


            {{-- Video 2 --}}
            <div class="overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="relative flex aspect-video items-center justify-center bg-[#e1f1ef]">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#16a6a3] text-2xl text-white shadow-lg">
                        ▶
                    </div>

                    <span class="absolute bottom-3 left-3 rounded-lg bg-white/90 px-3 py-1 text-xs font-semibold text-[#12483c]">
                        Video 02
                    </span>
                </div>

                <div class="p-6">
                    <h2 class="text-xl font-black text-[#12483c]">
                        Etnobotani dan Etnomedisin
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-gray-500">
                        Video pembelajaran terkait etnobotani dan etnomedisin.
                    </p>

                    <button
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                    >
                        ▶ Tonton Video
                    </button>
                </div>
            </div>


            {{-- Video 3 --}}
            <div class="overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="relative flex aspect-video items-center justify-center bg-[#e9e3f3]">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#7560a8] text-2xl text-white shadow-lg">
                        ▶
                    </div>

                    <span class="absolute bottom-3 left-3 rounded-lg bg-white/90 px-3 py-1 text-xs font-semibold text-[#12483c]">
                        Video 03
                    </span>
                </div>

                <div class="p-6">
                    <h2 class="text-xl font-black text-[#12483c]">
                        Penelitian Etnobotani
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-gray-500">
                        Video pembelajaran mengenai penelitian etnobotani.
                    </p>

                    <button
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                    >
                        ▶ Tonton Video
                    </button>
                </div>
            </div>


            {{-- Video 4 --}}
            <div class="overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="relative flex aspect-video items-center justify-center bg-[#fdf0dc]">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#f2ad00] text-2xl text-white shadow-lg">
                        ▶
                    </div>

                    <span class="absolute bottom-3 left-3 rounded-lg bg-white/90 px-3 py-1 text-xs font-semibold text-[#12483c]">
                        Video 04
                    </span>
                </div>

                <div class="p-6">
                    <h2 class="text-xl font-black text-[#12483c]">
                        Tumbuhan Obat
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-gray-500">
                        Video pembelajaran mengenai tumbuhan obat.
                    </p>

                    <button
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                    >
                        ▶ Tonton Video
                    </button>
                </div>
            </div>


            {{-- Video 5 --}}
            <div class="overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="relative flex aspect-video items-center justify-center bg-[#e0ebf8]">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#2167c5] text-2xl text-white shadow-lg">
                        ▶
                    </div>

                    <span class="absolute bottom-3 left-3 rounded-lg bg-white/90 px-3 py-1 text-xs font-semibold text-[#12483c]">
                        Video 05
                    </span>
                </div>

                <div class="p-6">
                    <h2 class="text-xl font-black text-[#12483c]">
                        Pengolahan Tumbuhan Obat
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-gray-500">
                        Video pembelajaran mengenai pengolahan tumbuhan obat.
                    </p>

                    <button
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                    >
                        ▶ Tonton Video
                    </button>
                </div>
            </div>


            {{-- Video 6 --}}
            <div class="overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="relative flex aspect-video items-center justify-center bg-[#e4f0dc]">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#6cae32] text-2xl text-white shadow-lg">
                        ▶
                    </div>

                    <span class="absolute bottom-3 left-3 rounded-lg bg-white/90 px-3 py-1 text-xs font-semibold text-[#12483c]">
                        Video 06
                    </span>
                </div>

                <div class="p-6">
                    <h2 class="text-xl font-black text-[#12483c]">
                        PJBL-Ethnomedicine
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-gray-500">
                        Video pendukung proses pembelajaran PJBL-Ethnomedicine.
                    </p>

                    <button
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                    >
                        ▶ Tonton Video
                    </button>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection