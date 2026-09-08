@extends('layouts.app')

@section('content')

<section class="bg-gray-50 px-6 py-16 md:py-20">
    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-widest text-green-600">
                RPS
            </p>

            <h1 class="mt-3 text-4xl font-black leading-tight text-[#12483c] md:text-5xl">
                Rencana Pembelajaran Semester
            </h1>

            <p class="mt-5 text-base leading-7 text-gray-600">
                Rencana Pembelajaran Semester (RPS) untuk pembelajaran
                PJBL-Ethnomedicine.
            </p>
        </div>


        {{-- RPS Document --}}
        <div class="mt-12 overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm">

            {{-- Document Header --}}
            <div class="flex flex-col gap-6 border-b border-gray-100 p-7 md:flex-row md:items-center md:justify-between md:p-8">

                <div class="flex items-start gap-5">

                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-green-100">
                        <i class='bx bx-file text-3xl text-[#00483b]'></i>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-green-600">
                            Dokumen RPS
                        </p>

                        <h2 class="mt-1 text-xl font-black text-[#12483c]">
                            Rencana Pembelajaran Semester
                        </h2>

                        <p class="mt-2 text-sm text-gray-500">
                            Dokumen RPS PJBL-Ethnomedicine
                        </p>
                    </div>

                </div>


                {{-- Action --}}
                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ asset('documents/rps.pdf') }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50"
                    >
                        <i class='bx bx-show'></i>
                        Lihat RPS
                    </a>

                    <a
                        href="{{ asset('documents/rps.pdf') }}"
                        download
                        class="inline-flex items-center gap-2 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                    >
                        <i class='bx bx-download'></i>
                        Download PDF
                    </a>

                </div>

            </div>


            {{-- PDF Preview --}}
            <div class="bg-gray-100 p-5 md:p-8">

                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <iframe
                        src="{{ asset('documents/rps.pdf') }}"
                        class="h-[650px] w-full md:h-[800px]"
                        title="Preview RPS PJBL-Ethnomedicine"
                    ></iframe>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection