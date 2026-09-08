@extends('layouts.app')

@section('content')

<section class="bg-gray-50 px-6 py-16 md:py-20">
    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-widest text-green-600">
                Evaluasi
            </p>

            <h1 class="mt-3 text-4xl font-black leading-tight text-[#12483c] md:text-5xl">
                Evaluasi Pembelajaran
            </h1>

            <p class="mt-5 text-base leading-7 text-gray-600">
                Pilih jenis evaluasi yang ingin dikerjakan untuk mengukur
                keterampilan dan kemampuan dalam proses pembelajaran.
            </p>
        </div>


        {{-- Evaluation Cards --}}
        <div class="mt-12 grid gap-7 md:grid-cols-2">

            {{-- Creative Thinking --}}
            <div class="group overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                <div class="flex h-52 items-center justify-center bg-[#e4f1dc]">
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-[#6cae32] text-5xl shadow-lg">
                        💡
                    </div>
                </div>

                <div class="p-7">

                    <p class="text-xs font-bold uppercase tracking-widest text-green-600">
                        Evaluasi 01
                    </p>

                    <h2 class="mt-2 text-2xl font-black leading-tight text-[#12483c]">
                        Soal Keterampilan Berpikir Kreatif
                    </h2>

                    <p class="mt-4 text-sm leading-7 text-gray-500">
                        Evaluasi untuk mengukur keterampilan berpikir kreatif
                        dalam proses pembelajaran PJBL-Ethnomedicine.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">

                        <button
                            class="inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            <span>📝</span>
                            Kerjakan Soal
                        </button>

                        <button
                            class="inline-flex items-center gap-2 rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50"
                        >
                            <span>📄</span>
                            Lihat Soal
                        </button>

                    </div>

                </div>
            </div>


            {{-- Scientific Literacy --}}
            <div class="group overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                <div class="flex h-52 items-center justify-center bg-[#e3edf9]">
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-[#2167c5] text-5xl shadow-lg">
                        🔬
                    </div>
                </div>

                <div class="p-7">

                    <p class="text-xs font-bold uppercase tracking-widest text-blue-600">
                        Evaluasi 02
                    </p>

                    <h2 class="mt-2 text-2xl font-black leading-tight text-[#12483c]">
                        Soal Kemampuan Literasi Sains
                    </h2>

                    <p class="mt-4 text-sm leading-7 text-gray-500">
                        Evaluasi untuk mengukur kemampuan literasi sains
                        dalam proses pembelajaran PJBL-Ethnomedicine.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">

                        <button
                            class="inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                        >
                            <span>📝</span>
                            Kerjakan Soal
                        </button>

                        <button
                            class="inline-flex items-center gap-2 rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50"
                        >
                            <span>📄</span>
                            Lihat Soal
                        </button>

                    </div>

                </div>
            </div>

        </div>


        {{-- Submission Information --}}
        <div class="mt-10 rounded-3xl border border-green-100 bg-white p-6 shadow-sm md:p-8">

            <div class="flex flex-col gap-4 md:flex-row md:items-start">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-xl">
                    ℹ️
                </div>

                <div>
                    <h3 class="text-lg font-black text-[#12483c]">
                        Pengumpulan Jawaban
                    </h3>

                    <p class="mt-2 text-sm leading-7 text-gray-600">
                        Setelah menyelesaikan evaluasi, mahasiswa dapat
                        mengumpulkan hasil pengerjaan untuk diperiksa.
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>

@endsection