@extends('layouts.app')

@section('content')

<section class="bg-gray-50 px-6 py-16 md:py-20">
    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-widest text-green-600">
                Bahan Ajar
            </p>

            <h1 class="mt-3 text-4xl font-black leading-tight text-[#12483c] md:text-5xl">
                Bahan Ajar PJBL-Ethnomedicine
            </h1>

            <p class="mt-5 text-base leading-7 text-gray-600">
                Kumpulan bahan ajar yang digunakan dalam pembelajaran
                Project Based Learning berbasis etnomedisin.
            </p>
        </div>

        {{-- Material List --}}
        <div class="mt-12 grid gap-6 md:grid-cols-2">

            {{-- Material 1 --}}
            <div class="group rounded-3xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-start gap-5">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-2xl">
                        📘
                    </div>

                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                            Bahan Ajar 01
                        </p>

                        <h2 class="mt-1 text-xl font-black text-[#12483c]">
                            Konsep Dasar Etnobotani
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Materi pembelajaran mengenai konsep dasar etnobotani.
                        </p>

                        <button
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            <span>📄</span>
                            Buka Materi
                        </button>
                    </div>

                </div>
            </div>


            {{-- Material 2 --}}
            <div class="group rounded-3xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-start gap-5">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-2xl">
                        📗
                    </div>

                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                            Bahan Ajar 02
                        </p>

                        <h2 class="mt-1 text-xl font-black text-[#12483c]">
                            Langkah Penelitian dan Pengolahan Data Etnobotani
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Materi mengenai penelitian dan pengolahan data etnobotani.
                        </p>

                        <button
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            <span>📄</span>
                            Buka Materi
                        </button>
                    </div>

                </div>
            </div>


            {{-- Material 3 --}}
            <div class="group rounded-3xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-start gap-5">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-2xl">
                        🌿
                    </div>

                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                            Bahan Ajar 03
                        </p>

                        <h2 class="mt-1 text-xl font-black text-[#12483c]">
                            Jenis, Bagian yang Digunakan, dan Cara Pengolahan Tumbuhan Obat
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Materi mengenai tumbuhan obat dan pemanfaatannya.
                        </p>

                        <button
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            <span>📄</span>
                            Buka Materi
                        </button>
                    </div>

                </div>
            </div>


            {{-- Material 4 --}}
            <div class="group rounded-3xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-start gap-5">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-2xl">
                        🩺
                    </div>

                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                            Bahan Ajar 04
                        </p>

                        <h2 class="mt-1 text-xl font-black text-[#12483c]">
                            Antidiabetik
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Materi pembelajaran mengenai antidiabetik.
                        </p>

                        <button
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            <span>📄</span>
                            Buka Materi
                        </button>
                    </div>

                </div>
            </div>


            {{-- Material 5 --}}
            <div class="group rounded-3xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-start gap-5">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white text-2xl">
                        🌱
                    </div>

                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                            Bahan Ajar 05
                        </p>

                        <h2 class="mt-1 text-xl font-black text-[#12483c]">
                            Antimalaria
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Materi pembelajaran mengenai antimalaria.
                        </p>

                        <button
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            <span>📄</span>
                            Buka Materi
                        </button>
                    </div>

                </div>
            </div>


            {{-- Material 6 --}}
            <div class="group rounded-3xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-start gap-5">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-2xl">
                        💊
                    </div>

                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                            Bahan Ajar 06
                        </p>

                        <h2 class="mt-1 text-xl font-black text-[#12483c]">
                            Antihipertensi
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Materi pembelajaran mengenai antihipertensi.
                        </p>

                        <button
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            <span>📄</span>
                            Buka Materi
                        </button>
                    </div>

                </div>
            </div>


            {{-- Material 7 --}}
            <div class="group rounded-3xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg md:col-span-2">
                <div class="flex items-start gap-5">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-2xl">
                        🌾
                    </div>

                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                            Bahan Ajar 07
                        </p>

                        <h2 class="mt-1 text-xl font-black text-[#12483c]">
                            Antifertilitas
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Materi pembelajaran mengenai antifertilitas.
                        </p>

                        <button
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            <span>📄</span>
                            Buka Materi
                        </button>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

@endsection