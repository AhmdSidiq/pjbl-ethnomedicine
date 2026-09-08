@extends('layouts.app')

@section('content')

<section class="bg-[#f7faf5] px-5 py-12 md:px-8">

    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="mb-10 text-center">

            <p class="text-sm font-bold uppercase tracking-[0.2em] text-green-600">
                Model Pembelajaran
            </p>

            <h1 class="mt-2 text-3xl font-black text-[#06483b] md:text-4xl">
                Sintaks Model PJBL-Ethnomedicine
            </h1>

            <p class="mx-auto mt-4 max-w-3xl text-sm leading-6 text-gray-600 md:text-base">
                Siklus Project Based Learning berbasis etnomedisin yang
                mengintegrasikan budaya, sains, dan kearifan lokal untuk
                kesehatan dan keberlanjutan.
            </p>

        </div>


        {{-- =====================================================
             DESKTOP CYCLE
        ====================================================== --}}

        <div class="syntax-desktop relative mx-auto hidden max-w-6xl lg:block">

            <div class="syntax-circle">

                {{-- Ring: cincin panah melengkung menghubungkan tiap tahap --}}
                <svg class="syntax-ring" viewBox="0 0 1150 1150" aria-hidden="true">
                    <defs>
                        <marker id="arrow-1" markerWidth="10" markerHeight="10" refX="6" refY="5" orient="auto"><path d="M0,0 L10,5 L0,10 Z" fill="#6cae32"/></marker>
                        <marker id="arrow-2" markerWidth="10" markerHeight="10" refX="6" refY="5" orient="auto"><path d="M0,0 L10,5 L0,10 Z" fill="#16a6a3"/></marker>
                        <marker id="arrow-3" markerWidth="10" markerHeight="10" refX="6" refY="5" orient="auto"><path d="M0,0 L10,5 L0,10 Z" fill="#f97316"/></marker>
                        <marker id="arrow-4" markerWidth="10" markerHeight="10" refX="6" refY="5" orient="auto"><path d="M0,0 L10,5 L0,10 Z" fill="#7560a8"/></marker>
                        <marker id="arrow-5" markerWidth="10" markerHeight="10" refX="6" refY="5" orient="auto"><path d="M0,0 L10,5 L0,10 Z" fill="#2167c5"/></marker>
                        <marker id="arrow-6" markerWidth="10" markerHeight="10" refX="6" refY="5" orient="auto"><path d="M0,0 L10,5 L0,10 Z" fill="#f2ad00"/></marker>
                        <marker id="arrow-7" markerWidth="10" markerHeight="10" refX="6" refY="5" orient="auto"><path d="M0,0 L10,5 L0,10 Z" fill="#2865c3"/></marker>
                    </defs>

                    <path d="M 591.2 343.6 A 232 232 0 0 1 745.9 418.0" class="ring-arc ring-arc-1" marker-end="url(#arrow-1)"/>
                    <path d="M 766.0 443.4 A 232 232 0 0 1 804.2 610.7" class="ring-arc ring-arc-2" marker-end="url(#arrow-2)"/>
                    <path d="M 797.0 642.3 A 232 232 0 0 1 690.0 776.5" class="ring-arc ring-arc-3" marker-end="url(#arrow-3)"/>
                    <path d="M 660.8 790.5 A 232 232 0 0 1 489.2 790.5" class="ring-arc ring-arc-4" marker-end="url(#arrow-4)"/>
                    <path d="M 460.0 776.5 A 232 232 0 0 1 353.0 642.3" class="ring-arc ring-arc-5" marker-end="url(#arrow-5)"/>
                    <path d="M 345.8 610.7 A 232 232 0 0 1 384.0 443.4" class="ring-arc ring-arc-6" marker-end="url(#arrow-6)"/>
                    <path d="M 404.1 418.0 A 232 232 0 0 1 558.8 343.6" class="ring-arc ring-arc-7" marker-end="url(#arrow-7)"/>
                </svg>

                {{-- Center --}}
                <div class="syntax-center">

                    <p class="text-2xl font-black leading-tight text-[#123f35]">
                        SIKLUS
                    </p>

                    <p class="mt-1 text-xl font-black leading-tight text-[#123f35]">
                        PROJECT BASED LEARNING
                    </p>

                    <p class="text-xl font-black leading-tight text-[#123f35]">
                        BERBASIS ETNOMEDISIN
                    </p>

                    <div class="mx-auto my-4 h-px w-32 bg-gray-400"></div>

                    <p class="text-sm leading-5 text-gray-600">
                        Integrasi Budaya, Sains,
                        <br>
                        dan Kearifan Lokal untuk Kesehatan
                        <br>
                        dan Keberlanjutan
                    </p>

                </div>


                {{-- Stage 1 --}}
                <button
                    type="button"
                    class="syntax-stage stage-1 active"
                    data-stage="1"
                    aria-pressed="true"
                >
                    <span class="stage-number">1</span>

                    <strong>
                        Orientasi dan eksplorasi
                        masalah berbasis
                        konteks etnomedisin
                    </strong>

                    <ul>
                        <li>Fenomena kesehatan lokal</li>
                        <li>Praktik pengobatan tradisional</li>
                        <li>Identifikasi tanaman obat</li>
                        <li>Pengetahuan awal</li>
                        <li>Pertanyaan proyek</li>
                        <li>Fokus investigasi</li>
                    </ul>
                </button>


                {{-- Stage 2 --}}
                <button
                    type="button"
                    class="syntax-stage stage-2"
                    data-stage="2"
                    aria-pressed="false"
                >
                    <span class="stage-number">2</span>

                    <strong>
                        Perancangan proyek
                        berbasis budaya dan sains
                    </strong>

                    <ul>
                        <li>Topik proyek</li>
                        <li>Lokasi penelitian</li>
                        <li>Instrumen wawancara</li>
                        <li>Lembar observasi</li>
                        <li>Referensi ilmiah</li>
                        <li>Timeline</li>
                        <li>Pembagian tugas</li>
                    </ul>
                </button>


                {{-- Stage 3 --}}
                <button
                    type="button"
                    class="syntax-stage stage-3"
                    data-stage="3"
                    aria-pressed="false"
                >
                    <span class="stage-number">3</span>

                    <strong>
                        Pelaksanaan proyek
                    </strong>

                    <ul>
                        <li>Wawancara</li>
                        <li>Observasi</li>
                        <li>Dokumentasi</li>
                        <li>Inventarisasi spesies</li>
                        <li>Nama lokal dan ilmiah</li>
                        <li>Cara pengolahan</li>
                        <li>Bagian yang digunakan</li>
                        <li>Database lapangan</li>
                    </ul>
                </button>


                {{-- Stage 4 --}}
                <button
                    type="button"
                    class="syntax-stage stage-4"
                    data-stage="4"
                    aria-pressed="false"
                >
                    <span class="stage-number">4</span>

                    <strong>
                        Interpretasi dan rekonstruksi
                        ilmiah pengetahuan lokal
                    </strong>

                    <ul>
                        <li>Pengolahan lokal</li>
                        <li>Verifikasi literatur</li>
                        <li>Analisis bioaktif</li>
                        <li>Analisis farmakologis</li>
                        <li>Penjelasan ilmiah</li>
                        <li>Rekonstruksi ilmiah</li>
                        <li>Integrasi budaya-sains</li>
                    </ul>
                </button>


                {{-- Stage 5 --}}
                <button
                    type="button"
                    class="syntax-stage stage-5"
                    data-stage="5"
                    aria-pressed="false"
                >
                    <span class="stage-number">5</span>

                    <strong>
                        Penyajian produk
                    </strong>

                    <ul>
                        <li>Database lapangan</li>
                        <li>Herbarium digital</li>
                        <li>Video edukasi</li>
                    </ul>
                </button>


                {{-- Stage 6 --}}
                <button
                    type="button"
                    class="syntax-stage stage-6"
                    data-stage="6"
                    aria-pressed="false"
                >
                    <span class="stage-number">6</span>

                    <strong>
                        Refleksi dan etika,
                        budaya, dan keberlanjutan
                    </strong>

                    <ul>
                        <li>Etika</li>
                        <li>Hak pengetahuan lokal</li>
                        <li>Konservasi</li>
                        <li>Keberlanjutan</li>
                        <li>Hubungan budaya-sains</li>
                    </ul>
                </button>


                {{-- Stage 7 --}}
                <button
                    type="button"
                    class="syntax-stage stage-7"
                    data-stage="7"
                    aria-pressed="false"
                >
                    <span class="stage-number">7</span>

                    <strong>
                        Evaluasi dan rencana
                        tindak lanjut (ERTL)
                    </strong>

                    <ul>
                        <li>Evaluasi dan konfirmasi proses</li>
                        <li>Evaluasi produk</li>
                        <li>Evaluasi kreativitas</li>
                        <li>Evaluasi literasi sains</li>
                        <li>Publikasi</li>
                        <li>Tindak lanjut</li>
                    </ul>
                </button>

            </div>

        </div>


        {{-- =====================================================
             MOBILE
        ====================================================== --}}

        <div class="grid gap-4 lg:hidden">

            @php

                $mobileStages = [
                    [
                        'number' => 1,
                        'title' => 'Orientasi dan eksplorasi masalah berbasis konteks etnomedisin',
                        'color' => '#6cae32',
                        'items' => [
                            'Fenomena kesehatan lokal',
                            'Praktik pengobatan tradisional',
                            'Identifikasi tanaman obat',
                            'Pengetahuan awal',
                            'Pertanyaan proyek',
                            'Fokus investigasi',
                        ],
                    ],
                    [
                        'number' => 2,
                        'title' => 'Perancangan proyek berbasis budaya dan sains',
                        'color' => '#16a6a3',
                        'items' => [
                            'Topik proyek',
                            'Lokasi penelitian',
                            'Instrumen wawancara',
                            'Lembar observasi',
                            'Referensi ilmiah',
                            'Timeline',
                            'Pembagian tugas',
                        ],
                    ],
                    [
                        'number' => 3,
                        'title' => 'Pelaksanaan proyek',
                        'color' => '#f97316',
                        'items' => [
                            'Wawancara',
                            'Observasi',
                            'Dokumentasi',
                            'Inventarisasi spesies',
                            'Nama lokal dan ilmiah',
                            'Cara pengolahan',
                            'Bagian yang digunakan',
                            'Database lapangan',
                        ],
                    ],
                    [
                        'number' => 4,
                        'title' => 'Interpretasi dan rekonstruksi ilmiah pengetahuan lokal',
                        'color' => '#7560a8',
                        'items' => [
                            'Pengolahan lokal',
                            'Verifikasi literatur',
                            'Analisis bioaktif',
                            'Analisis farmakologis',
                            'Penjelasan ilmiah',
                            'Rekonstruksi ilmiah',
                            'Integrasi budaya-sains',
                        ],
                    ],
                    [
                        'number' => 5,
                        'title' => 'Penyajian produk',
                        'color' => '#2167c5',
                        'items' => [
                            'Database lapangan',
                            'Herbarium digital',
                            'Video edukasi',
                        ],
                    ],
                    [
                        'number' => 6,
                        'title' => 'Refleksi dan etika, budaya, dan keberlanjutan',
                        'color' => '#f2ad00',
                        'items' => [
                            'Etika',
                            'Hak pengetahuan lokal',
                            'Konservasi',
                            'Keberlanjutan',
                            'Hubungan budaya-sains',
                        ],
                    ],
                    [
                        'number' => 7,
                        'title' => 'Evaluasi dan rencana tindak lanjut (ERTL)',
                        'color' => '#2865c3',
                        'items' => [
                            'Evaluasi dan konfirmasi proses',
                            'Evaluasi produk',
                            'Evaluasi kreativitas',
                            'Evaluasi literasi sains',
                            'Publikasi',
                            'Tindak lanjut',
                        ],
                    ],
                ];

            @endphp


            @foreach ($mobileStages as $stage)

                <button
                    type="button"
                    class="mobile-stage"
                    style="--stage-color: {{ $stage['color'] }}"
                >

                    <div class="flex items-start gap-4 text-left">

                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[var(--stage-color)] text-xl font-black text-white shadow">
                            {{ $stage['number'] }}
                        </span>

                        <div class="flex-1">

                            <h2 class="font-bold text-gray-900">
                                {{ $stage['title'] }}
                            </h2>

                            <ul class="mt-3 space-y-1 text-sm text-gray-600">
                                @foreach ($stage['items'] as $item)
                                    <li>• {{ $item }}</li>
                                @endforeach
                            </ul>

                        </div>

                    </div>

                </button>

            @endforeach

        </div>


        {{-- =====================================================
             INFORMATION PANEL
        ====================================================== --}}

       <div
            id="syntax-detail"
            class="mx-auto mt-10 max-w-5xl rounded-3xl border border-green-100 bg-white p-6 shadow-sm md:p-8"
        >
            <div class="flex items-start gap-5">
                <div
                    id="detail-number"
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#6cae32] text-xl font-black text-white"
                >
                    1
                </div>

                <div class="flex-1">
                    <p
                        id="detail-label"
                        class="text-xs font-bold uppercase tracking-widest text-green-600"
                    >
                        Tahap 1
                    </p>

                    <h2
                        id="detail-title"
                        class="mt-1 text-2xl font-black text-[#12483c]"
                    >
                        Orientasi dan eksplorasi masalah berbasis konteks etnomedisin
                    </h2>

                    <ul
                        id="detail-items"
                        class="mt-5 list-disc space-y-2 pl-5 text-gray-600"
                    >
                        <li>Fenomena kesehatan lokal</li>
                        <li>Praktik pengobatan tradisional</li>
                        <li>Identifikasi tanaman obat</li>
                        <li>Pengetahuan awal</li>
                        <li>Pertanyaan proyek</li>
                        <li>Fokus investigasi</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</section>


<script>

const stages = {
    1: {
        title: "Orientasi dan eksplorasi masalah berbasis konteks etnomedisin",
        items: [
            "Fenomena kesehatan lokal",
            "Praktik pengobatan tradisional",
            "Identifikasi tanaman obat",
            "Pengetahuan awal",
            "Pertanyaan proyek",
            "Fokus investigasi"
        ],
        color: "#6cae32"
    },

    2: {
        title: "Perancangan proyek berbasis budaya dan sains",
        items: [
            "Topik proyek",
            "Lokasi penelitian",
            "Instrumen wawancara",
            "Lembar observasi",
            "Referensi ilmiah",
            "Timeline",
            "Pembagian tugas"
        ],
        color: "#16a6a3"
    },

    3: {
        title: "Pelaksanaan proyek",
        items: [
            "Wawancara",
            "Observasi",
            "Dokumentasi",
            "Inventarisasi spesies",
            "Nama lokal dan ilmiah",
            "Cara pengolahan",
            "Bagian yang digunakan",
            "Database lapangan"
        ],
        color: "#f97316"
    },

    4: {
        title: "Interpretasi dan rekonstruksi ilmiah pengetahuan lokal",
        items: [
            "Pengolahan lokal",
            "Verifikasi literatur",
            "Analisis bioaktif",
            "Analisis farmakologis",
            "Penjelasan ilmiah",
            "Rekonstruksi ilmiah",
            "Integrasi budaya-sains"
        ],
        color: "#7560a8"
    },

    5: {
        title: "Penyajian produk",
        items: [
            "Database lapangan",
            "Herbarium digital",
            "Video edukasi"
        ],
        color: "#2167c5"
    },

    6: {
        title: "Refleksi dan etika, budaya, dan keberlanjutan",
        items: [
            "Etika",
            "Hak pengetahuan lokal",
            "Konservasi",
            "Keberlanjutan",
            "Hubungan budaya-sains"
        ],
        color: "#f2ad00"
    },

    7: {
        title: "Evaluasi dan rencana tindak lanjut (ERTL)",
        items: [
            "Evaluasi dan konfirmasi proses",
            "Evaluasi produk",
            "Evaluasi kreativitas",
            "Evaluasi literasi sains",
            "Publikasi",
            "Tindak lanjut"
        ],
        color: "#2865c3"
    }
};


document.querySelectorAll(".syntax-stage").forEach(button => {
    button.addEventListener("click", function () {
        const stage = stages[this.dataset.stage];

        document.querySelectorAll(".syntax-stage").forEach(item => {
            item.classList.remove("selected");
        });

        this.classList.add("selected");

        // Nomor
        document.getElementById("detail-number").textContent =
            this.dataset.stage;

        // Warna nomor
        document.getElementById("detail-number").style.backgroundColor =
            stage.color;

        // Label tahap
        document.getElementById("detail-label").textContent =
            `Tahap ${this.dataset.stage}`;

        // Judul
        document.getElementById("detail-title").textContent =
            stage.title;

        // List deskripsi
        const detailItems = document.getElementById("detail-items");

        detailItems.innerHTML = "";

        stage.items.forEach(item => {
            const li = document.createElement("li");
            li.textContent = item;
            detailItems.appendChild(li);
        });
    });
});


document.querySelectorAll(".mobile-stage").forEach(button => {

    button.addEventListener("click", function () {

        const detail = this.querySelector("ul");

        if (detail) {
            detail.classList.toggle("hidden");
        }

    });

});

</script>

@endsection