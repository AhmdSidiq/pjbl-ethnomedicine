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
                Bahan ajar yang digunakan dalam pembelajaran
                Project Based Learning berbasis etnomedisin.
            </p>
        </div>


        {{-- PDF Card --}}
        <div class="mt-12 overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm">

            {{-- PDF Header --}}
            <div class="flex flex-col gap-5 border-b border-gray-100 p-6 md:flex-row md:items-center md:justify-between">

                <div class="flex items-start gap-5">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-2xl">
                        📘
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                            Bahan Ajar
                        </p>

                        <h2 class="mt-1 text-xl font-black text-[#12483c]">
                            Bahan Ajar PJBL-Ethnomedicine
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Materi pembelajaran lengkap Project Based Learning berbasis etnomedisin.
                        </p>
                    </div>
                </div>


                {{-- Action Buttons --}}
                <div class="flex shrink-0 flex-wrap gap-3">

                    {{-- Download --}}
                    <a
                        href="{{ asset('documents/bahan-ajar-pjbl-ethnomedicine.pdf') }}"
                        download
                        class="inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                    >
                        <i class='bx bx-download text-lg'></i>
                        Download PDF
                    </a>

                    {{-- Open New Tab --}}
                    <a
                        href="{{ asset('documents/bahan-ajar-pjbl-ethnomedicine.pdf') }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50"
                    >
                        <i class='bx bx-link-external text-lg'></i>
                        Buka PDF
                    </a>

                </div>

            </div>


            {{-- PDF Viewer --}}
            <div class="bg-gray-100 p-4 md:p-6">

                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <iframe
                        src="{{ asset('documents/bahan-ajar-pjbl-ethnomedicine.pdf') }}"
                        class="h-[700px] w-full md:h-[850px]"
                        title="Bahan Ajar PJBL-Ethnomedicine"
                    >
                    </iframe>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection