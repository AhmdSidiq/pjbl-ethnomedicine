@extends('layouts.app')

@section('content')

<section class="bg-gray-50 py-12">
    <div class="mx-auto max-w-6xl px-6">

        <div class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-green-600">
                Pencarian
            </p>

            <h1 class="mt-2 text-3xl font-black text-[#12483c]">
                Hasil Pencarian
            </h1>

            @if($query)
                <p class="mt-2 text-gray-600">
                    Menampilkan hasil untuk:
                    <span class="font-semibold text-gray-800">
                        "{{ $query }}"
                    </span>
                </p>
            @else
                <p class="mt-2 text-gray-600">
                    Silakan masukkan kata kunci untuk mencari materi.
                </p>
            @endif
        </div>

        @if($query && $results->count())

            <div class="space-y-4">

                @foreach($results as $result)

                    <a
                        href="{{ route($result['route']) }}"
                        class="block rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >
                        <div class="flex items-start justify-between gap-4">

                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-green-600">
                                    {{ $result['type'] }}
                                </span>

                                <h2 class="mt-1 text-lg font-bold text-[#12483c]">
                                    {{ $result['title'] }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $result['description'] }}
                                </p>
                            </div>

                            <i class='bx bx-right-arrow-alt shrink-0 text-2xl text-green-700'></i>

                        </div>
                    </a>

                @endforeach

            </div>

        @elseif($query)

            <div class="rounded-2xl border border-gray-100 bg-white p-10 text-center shadow-sm">
                <i class='bx bx-search-alt-2 text-5xl text-gray-300'></i>

                <h2 class="mt-4 text-xl font-bold text-gray-700">
                    Tidak ada hasil ditemukan
                </h2>

                <p class="mt-2 text-gray-500">
                    Coba gunakan kata kunci yang berbeda.
                </p>
            </div>

        @endif

    </div>
</section>

@endsection