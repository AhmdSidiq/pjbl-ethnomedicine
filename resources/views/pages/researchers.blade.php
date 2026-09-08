@extends('layouts.app')

@section('content')

<section class="bg-gray-50 px-6 py-16 md:py-20">
    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-widest text-green-600">
                Biografi Peneliti
            </p>

            <h1 class="mt-3 text-4xl font-black leading-tight text-[#12483c] md:text-5xl">
                Biografi Peneliti
            </h1>

            <p class="mt-5 text-base leading-7 text-gray-600">
                Informasi mengenai penyusun dan pembimbing dalam pengembangan
                model PJBL-Ethnomedicine.
            </p>
        </div>


        {{-- Penyusun --}}
        <div class="mt-12">

            <div class="mb-6">
                <p class="text-sm font-bold uppercase tracking-widest text-green-600">
                    Penyusun
                </p>

                <h2 class="mt-2 text-2xl font-black text-[#12483c]">
                    Penyusun
                </h2>
            </div>

            <div class="max-w-md rounded-3xl border border-green-100 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                {{-- Photo --}}
                <div class="flex justify-center">
                    <div class="flex h-32 w-32 items-center justify-center overflow-hidden rounded-full bg-green-100">

                        {{-- Nanti diganti dengan foto --}}
                        <span class="text-5xl text-green-700">
                            👤
                        </span>

                    </div>
                </div>

                <div class="mt-6 text-center">

                    <h3 class="text-xl font-black text-[#12483c]">
                        Fitria Lestari, M.Pd.
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Penyusun
                    </p>

                </div>

            </div>

        </div>


        {{-- Pembimbing --}}
        <div class="mt-14">

            <div class="mb-6">
                <p class="text-sm font-bold uppercase tracking-widest text-green-600">
                    Pembimbing
                </p>

                <h2 class="mt-2 text-2xl font-black text-[#12483c]">
                    Pembimbing
                </h2>
            </div>


            <div class="grid gap-6 md:grid-cols-2">

                {{-- Pembimbing 1 --}}
                <div class="rounded-3xl border border-green-100 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start gap-5">

                        <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-green-100">
                            <span class="text-3xl">
                                👤
                            </span>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                Pembimbing 01
                            </p>

                            <h3 class="mt-2 text-xl font-black leading-snug text-[#12483c]">
                                Prof. Dr. Asni Johari, M.Si
                            </h3>
                        </div>

                    </div>

                </div>


                {{-- Pembimbing 2 --}}
                <div class="rounded-3xl border border-green-100 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start gap-5">

                        <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-green-100">
                            <span class="text-3xl">
                                👤
                            </span>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                Pembimbing 02
                            </p>

                            <h3 class="mt-2 text-xl font-black leading-snug text-[#12483c]">
                                Ir. Bambang Hariyadi, M.Si., Ph.D
                            </h3>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection