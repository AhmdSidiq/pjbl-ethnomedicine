@extends('layouts.app')

@section('content')

<section class="bg-gray-50 px-6 py-16 md:py-20">
    <div class="mx-auto max-w-7xl">

        {{-- HEADER --}}
        <div class="max-w-3xl">
            <p class="text-sm font-bold uppercase tracking-widest text-green-600">
                Panduan Penggunaan
            </p>

            <h1 class="mt-3 text-4xl font-black leading-tight text-[#12483c] md:text-5xl">
                Buku Panduan
            </h1>

            <p class="mt-5 text-base leading-7 text-gray-600">
                Panduan penggunaan model pembelajaran
                Project Based Learning-Ethnomedicine.
            </p>
        </div>


        {{-- BOOK SELECTOR --}}
        <div class="mt-10 flex flex-wrap gap-3">

            <button
                type="button"
                id="btnDosen"
                class="guide-tab active"
                onclick="openBook('dosen')"
            >
                <i class='bx bx-user'></i>
                Buku Panduan Dosen
            </button>

            <button
                type="button"
                id="btnMahasiswa"
                class="guide-tab"
                onclick="openBook('mahasiswa')"
            >
                <i class='bx bx-group'></i>
                Buku Panduan Mahasiswa
            </button>

        </div>


        {{-- BOOK AREA --}}
        <div class="mt-10">

            <div class="book-wrapper">

                {{-- Loading --}}
                <div
                    id="bookLoading"
                    class="absolute inset-0 z-50 flex items-center justify-center rounded-2xl bg-white/90"
                >
                    <div class="text-center">
                        <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-gray-200 border-t-[#00483b]"></div>

                        <p class="mt-4 text-sm font-semibold text-gray-600">
                            Menyiapkan buku...
                        </p>
                    </div>
                </div>


                {{-- BOOK --}}
                <div
                    id="book-container"
                    class="book-container"
                ></div>

            </div>


            {{-- BOOK CONTROLS --}}
            <div class="mt-7 flex items-center justify-center gap-3">

                <button
                    id="prevButton"
                    type="button"
                    class="book-control"
                >
                    <i class='bx bx-chevron-left'></i>
                    Sebelumnya
                </button>

                <div
                    id="pageIndicator"
                    class="min-w-[120px] rounded-xl bg-white px-5 py-3 text-center text-sm font-semibold text-gray-600 shadow-sm"
                >
                    Halaman 1–2
                </div>

                <button
                    id="nextButton"
                    type="button"
                    class="book-control"
                >
                    Berikutnya
                    <i class='bx bx-chevron-right'></i>
                </button>

            </div>


            <p class="mt-4 text-center text-sm text-gray-400">
                Klik halaman kanan untuk membuka halaman berikutnya.
                Klik halaman kiri untuk kembali.
            </p>

        </div>

    </div>
</section>


{{-- PDF.JS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.10.38/pdf.min.mjs"
        type="module"></script>

{{-- ST PAGE FLIP --}}
<script src="https://cdn.jsdelivr.net/npm/page-flip@2.0.7/dist/js/page-flip.browser.js"></script>


<style>

    /* =========================================
       GUIDE TAB
    ========================================= */

    .guide-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;

        padding: .75rem 1.25rem;

        border-radius: .75rem;

        border: 1px solid #d1d5db;

        background: white;

        color: #4b5563;

        font-size: .875rem;
        font-weight: 600;

        transition: all .25s ease;
    }

    .guide-tab:hover {
        border-color: #00483b;
        color: #00483b;
        background: #f0fdf4;
    }

    .guide-tab.active {
        background: #00483b;
        border-color: #00483b;
        color: white;
        box-shadow: 0 8px 20px rgba(0, 72, 59, .15);
    }


    /* =========================================
       BOOK
       Tinggi wrapper sekarang mengikuti tinggi layar (clamp),
       bukan angka tetap, dan container/page mengikuti 100%
       tinggi wrapper. Ini yang memperbaiki bagian bawah buku
       yang terpotong: sebelumnya konfigurasi PageFlip boleh
       merender hingga tinggi 800px, padahal .book-container
       dikunci 700px lalu dipotong oleh overflow:hidden milik
       .book-wrapper.
    ========================================= */

    .book-wrapper {
        position: relative;

        width: 100%;

        height: clamp(560px, 86vh, 880px);
        box-sizing: border-box;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 30px;

        border-radius: 24px;

        background:
            linear-gradient(
                135deg,
                #e9eee9,
                #f7f8f6
            );

        overflow: hidden;

        box-shadow:
            inset 0 0 80px rgba(0, 0, 0, .04);
    }


    .book-container {
        position: relative;

        width: 100%;
        max-width: 1200px;

        height: 100%;

        display: flex;
        justify-content: center;
        align-items: center;
    }


    /* =========================================
       PAGE FLIP LIBRARY
    ========================================= */

    .stf__parent {
        margin: auto;
    }


    .stf__block {
        box-shadow:
            0 25px 60px rgba(0, 0, 0, .16);
    }


    /* =========================================
       PAGE
    ========================================= */

    .book-page {
        width: 100%;
        height: 100%;

        background: #fff;

        overflow: hidden;

        box-shadow:
            inset 0 0 25px rgba(0, 0, 0, .04);
    }


    .book-page canvas {
        display: block;

        width: 100%;
        height: 100%;

        object-fit: contain;

        background: white;
    }


    /* =========================================
       CONTROLS
    ========================================= */

    .book-control {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: .5rem;

        min-width: 130px;

        padding: .75rem 1.15rem;

        border-radius: .75rem;

        background: #00483b;

        color: white;

        font-size: .875rem;

        font-weight: 600;

        transition:
            transform .2s ease,
            background .2s ease,
            opacity .2s ease;
    }

    .book-control:hover {
        background: #063b31;

        transform: translateY(-1px);
    }

    .book-control:disabled {
        opacity: .35;

        cursor: not-allowed;

        transform: none;
    }


    /* =========================================
       LOADING
    ========================================= */

    #bookLoading {
        transition: opacity .3s ease;
    }

</style>


<script type="module">

    /*
    |--------------------------------------------------------------------------
    | PDF.JS
    |--------------------------------------------------------------------------
    */

    import * as pdfjsLib
        from 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.10.38/pdf.min.mjs';


    pdfjsLib.GlobalWorkerOptions.workerSrc =
        'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.10.38/pdf.worker.min.mjs';


    /*
    |--------------------------------------------------------------------------
    | BOOK DATA
    |--------------------------------------------------------------------------
    */

    const books = {

        dosen: {
            title: 'Buku Panduan Dosen',
            file: "{{ asset('documents/panduan-dosen.pdf') }}"
        },

        mahasiswa: {
            title: 'Buku Panduan Mahasiswa',
            file: "{{ asset('documents/panduan-mahasiswa.pdf') }}"
        }

    };


    /*
    |--------------------------------------------------------------------------
    | STATE
    |--------------------------------------------------------------------------
    */

    let currentBook = 'dosen';

    let pageFlip = null;

    let currentPage = 0;

    let totalPages = 0;


    /*
    |--------------------------------------------------------------------------
    | DOM
    |--------------------------------------------------------------------------
    */

    const bookContainer =
        document.getElementById('book-container');

    const loading =
        document.getElementById('bookLoading');

    const prevButton =
        document.getElementById('prevButton');

    const nextButton =
        document.getElementById('nextButton');

    const pageIndicator =
        document.getElementById('pageIndicator');


    /*
    |--------------------------------------------------------------------------
    | OPEN BOOK
    |--------------------------------------------------------------------------
    */

    window.openBook = async function (type) {

        currentBook = type;

        updateTabs();

        loading.style.display = 'flex';

        bookContainer.innerHTML = '';

        if (pageFlip) {
            pageFlip.destroy();
            pageFlip = null;
        }

        try {

            const pages =
                await renderPDF(books[type].file);

            totalPages = pages.length;

            createBook(pages);

        } catch (error) {

            console.error(error);

            bookContainer.innerHTML = `
                <div class="flex h-full items-center justify-center">
                    <div class="rounded-2xl bg-white p-8 text-center shadow">
                        <i class='bx bx-error-circle text-5xl text-red-500'></i>

                        <h3 class="mt-4 font-bold text-gray-800">
                            Gagal membuka buku
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Pastikan file PDF berada di folder
                            public/documents.
                        </p>
                    </div>
                </div>
            `;

        } finally {

            loading.style.display = 'none';

        }

    };


    /*
    |--------------------------------------------------------------------------
    | RENDER PDF → CANVAS
    |--------------------------------------------------------------------------
    */

    async function renderPDF(url) {

        const pdf =
            await pdfjsLib.getDocument(url).promise;

        const pages = [];


        for (let pageNumber = 1;
             pageNumber <= pdf.numPages;
             pageNumber++) {

            const page =
                await pdf.getPage(pageNumber);


            const viewport =
                page.getViewport({
                    scale: 1.6
                });


            const canvas =
                document.createElement('canvas');


            const context =
                canvas.getContext('2d');


            canvas.width =
                viewport.width;

            canvas.height =
                viewport.height;


            await page.render({
                canvasContext: context,
                viewport: viewport
            }).promise;


            pages.push(canvas);

        }


        return pages;

    }


    /*
    |--------------------------------------------------------------------------
    | CREATE BOOK
    |--------------------------------------------------------------------------
    */

    function createBook(canvases) {

        bookContainer.innerHTML = '';


        const pageFlipElement =
            document.createElement('div');

        pageFlipElement.className =
            'book-page';

        bookContainer.appendChild(
            pageFlipElement
        );


        pageFlip =
            new St.PageFlip(
                pageFlipElement,
                {

                    width: 500,

                    height: 700,

                    size: 'stretch',

                    minWidth: 300,

                    maxWidth: 600,

                    minHeight: 420,

                    maxHeight: 800,

                    showCover: true,

                    maxShadowOpacity: .35,

                    flippingTime: 850,

                    usePortrait: false,

                    mobileScrollSupport: true,

                    clickEventForward: true,

                    useMouseEvents: true,

                    swipeDistance: 30

                }
            );


        /*
        |--------------------------------------------------------------------------
        | Convert canvas → image
        |--------------------------------------------------------------------------
        */

        const images =
            canvases.map(
                canvas => canvas.toDataURL(
                    'image/jpeg',
                    .92
                )
            );


        pageFlip.loadFromImages(images);


        /*
        |--------------------------------------------------------------------------
        | PAGE EVENTS
        |--------------------------------------------------------------------------
        */

        pageFlip.on(
            'flip',
            event => {

                currentPage =
                    event.data;

                updateIndicator();

            }
        );


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        updateIndicator();

        updateButtons();

    }


    /*
    |--------------------------------------------------------------------------
    | NEXT PAGE
    |--------------------------------------------------------------------------
    */

    nextButton.addEventListener(
        'click',
        () => {

            if (!pageFlip) return;

            pageFlip.flipNext();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | PREVIOUS PAGE
    |--------------------------------------------------------------------------
    */

    prevButton.addEventListener(
        'click',
        () => {

            if (!pageFlip) return;

            pageFlip.flipPrev();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | PAGE INDICATOR
    |--------------------------------------------------------------------------
    */

    function updateIndicator() {

        if (!pageFlip) return;


        const page =
            pageFlip.getCurrentPageIndex();


        const left =
            page + 1;


        const right =
            Math.min(
                page + 2,
                totalPages
            );


        pageIndicator.textContent =
            `Halaman ${left}–${right}`;


        updateButtons();

    }


    /*
    |--------------------------------------------------------------------------
    | BUTTON STATE
    |--------------------------------------------------------------------------
    */

    function updateButtons() {

        if (!pageFlip) {

            prevButton.disabled = true;

            nextButton.disabled = true;

            return;

        }


        const page =
            pageFlip.getCurrentPageIndex();


        prevButton.disabled =
            page <= 0;


        nextButton.disabled =
            page >= totalPages - 2;

    }


    /*
    |--------------------------------------------------------------------------
    | ACTIVE TAB
    |--------------------------------------------------------------------------
    */

    function updateTabs() {

        const dosen =
            document.getElementById('btnDosen');

        const mahasiswa =
            document.getElementById('btnMahasiswa');


        dosen.classList.toggle(
            'active',
            currentBook === 'dosen'
        );


        mahasiswa.classList.toggle(
            'active',
            currentBook === 'mahasiswa'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | INITIAL BOOK
    |--------------------------------------------------------------------------
    */

    openBook('dosen');

</script>

@endsection