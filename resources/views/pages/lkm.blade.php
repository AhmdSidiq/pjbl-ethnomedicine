@extends('layouts.app')

@section('content')

<section class="bg-gray-50 px-6 py-16 md:py-20">
    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-widest text-green-600">
                Lembar Kerja Mahasiswa
            </p>

            <h1 class="mt-3 text-4xl font-black leading-tight text-[#12483c] md:text-5xl">
                Lembar Kerja Mahasiswa
            </h1>

            <p class="mt-5 text-base leading-7 text-gray-600">
                Kumpulan Lembar Kerja Mahasiswa (LKM) yang digunakan dalam
                kegiatan pembelajaran PJBL-Ethnomedicine.
            </p>
        </div>


        {{-- LKM List --}}
        <div class="mt-12 space-y-6">

            {{-- LKM 1 --}}
            <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                    <div class="flex items-start gap-5">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-xl font-black text-[#00483b]">
                            01
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                LKM 01
                            </p>

                            <h2 class="mt-1 text-xl font-black text-[#12483c]">
                                Lembar Kerja Mahasiswa 01
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Lembar kerja untuk kegiatan pembelajaran.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 md:shrink-0">
                        <button
                            class="rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50"
                        >
                            Lihat LKM
                        </button>

                        <button
                            class="rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            Upload Jawaban
                        </button>
                    </div>

                </div>
            </div>


            {{-- LKM 2 --}}
            <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                    <div class="flex items-start gap-5">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-xl font-black text-[#00483b]">
                            02
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                LKM 02
                            </p>

                            <h2 class="mt-1 text-xl font-black text-[#12483c]">
                                Lembar Kerja Mahasiswa 02
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Lembar kerja untuk kegiatan pembelajaran.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 md:shrink-0">
                        <button class="rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50">
                            Lihat LKM
                        </button>

                        <button class="rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]">
                            Upload Jawaban
                        </button>
                    </div>

                </div>
            </div>


            {{-- LKM 3 --}}
            <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                    <div class="flex items-start gap-5">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-xl font-black text-[#00483b]">
                            03
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                LKM 03
                            </p>

                            <h2 class="mt-1 text-xl font-black text-[#12483c]">
                                Lembar Kerja Mahasiswa 03
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Lembar kerja untuk kegiatan pembelajaran.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 md:shrink-0">
                        <button class="rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50">
                            Lihat LKM
                        </button>

                        <button class="rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]">
                            Upload Jawaban
                        </button>
                    </div>

                </div>
            </div>


            {{-- LKM 4 --}}
            <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                    <div class="flex items-start gap-5">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-xl font-black text-[#00483b]">
                            04
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                LKM 04
                            </p>

                            <h2 class="mt-1 text-xl font-black text-[#12483c]">
                                Lembar Kerja Mahasiswa 04
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Lembar kerja untuk kegiatan pembelajaran.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 md:shrink-0">
                        <button class="rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50">
                            Lihat LKM
                        </button>

                        <button class="rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]">
                            Upload Jawaban
                        </button>
                    </div>

                </div>
            </div>


            {{-- LKM 5 --}}
            <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                    <div class="flex items-start gap-5">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-xl font-black text-[#00483b]">
                            05
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                LKM 05
                            </p>

                            <h2 class="mt-1 text-xl font-black text-[#12483c]">
                                Lembar Kerja Mahasiswa 05
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Lembar kerja untuk kegiatan pembelajaran.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 md:shrink-0">
                        <button class="rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50">
                            Lihat LKM
                        </button>

                        <button class="rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]">
                            Upload Jawaban
                        </button>
                    </div>

                </div>
            </div>


            {{-- LKM 6 --}}
            <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                    <div class="flex items-start gap-5">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-xl font-black text-[#00483b]">
                            06
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                LKM 06
                            </p>

                            <h2 class="mt-1 text-xl font-black text-[#12483c]">
                                Lembar Kerja Mahasiswa 06
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Lembar kerja untuk kegiatan pembelajaran.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 md:shrink-0">
                        <button class="rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50">
                            Lihat LKM
                        </button>

                        <button class="rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]">
                            Upload Jawaban
                        </button>
                    </div>

                </div>
            </div>


            {{-- LKM 7 --}}
            <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                    <div class="flex items-start gap-5">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-xl font-black text-[#00483b]">
                            07
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                LKM 07
                            </p>

                            <h2 class="mt-1 text-xl font-black text-[#12483c]">
                                Lembar Kerja Mahasiswa 07
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Lembar kerja untuk kegiatan pembelajaran.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 md:shrink-0">
                        <button class="rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50">
                            Lihat LKM
                        </button>

                        <button class="rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]">
                            Upload Jawaban
                        </button>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

@endsection