@extends('layouts.app')

@section('content')

@php
    $lkms = [
        1 => 'lkm-mahasiswa-part1.pdf',
        2 => 'lkm-mahasiswa-part2.pdf',
        3 => 'lkm-mahasiswa-part3.pdf',
        4 => 'lkm-mahasiswa-part4.pdf',
        5 => 'lkm-mahasiswa-part5.pdf',
        6 => 'lkm-mahasiswa-part6.pdf',
        7 => 'lkm-mahasiswa-part7.pdf',
    ];
@endphp


<section class="bg-gray-50 px-6 py-16 md:py-20">

    <div class="mx-auto max-w-7xl">

        {{-- ========================================================= --}}
        {{-- SUCCESS / ERROR MESSAGE                                   --}}
        {{-- ========================================================= --}}

        @if (session('success'))
            <div class="mb-8 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-8 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                <p class="font-bold">Pengumpulan gagal:</p>

                <ul class="mt-2 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- ========================================================= --}}
        {{-- HEADER                                                     --}}
        {{-- ========================================================= --}}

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


        {{-- ========================================================= --}}
        {{-- LKM LIST                                                   --}}
        {{-- ========================================================= --}}

        <div class="mt-12 space-y-6">

            @foreach ($lkms as $part => $filename)

                @php
                    $submission = $submissions->get($part);
                @endphp

                <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm">

                    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                        {{-- LKM Information --}}
                        <div class="flex items-start gap-5">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-xl font-black text-[#00483b]">
                                {{ str_pad($part, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <div>

                                <p class="text-xs font-bold uppercase tracking-wider text-green-600">
                                    LKM {{ str_pad($part, 2, '0', STR_PAD_LEFT) }}
                                </p>

                                <h2 class="mt-1 text-xl font-black text-[#12483c]">
                                    Lembar Kerja Mahasiswa {{ str_pad($part, 2, '0', STR_PAD_LEFT) }}
                                </h2>

                                <p class="mt-2 text-sm leading-6 text-gray-500">
                                    Lembar kerja untuk kegiatan pembelajaran.
                                </p>

                                {{-- Submission Status --}}
                                <div class="mt-3">

                                    @if ($submission)

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                            <span>✓</span>
                                            Sudah Dikumpulkan
                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-500">
                                            <span>○</span>
                                            Belum Dikumpulkan
                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>


                        {{-- Buttons --}}
                        <div class="flex flex-wrap gap-3 md:shrink-0">

                            {{-- View LKM --}}
                            <a
                                href="{{ asset('documents/lkm/' . $filename) }}"
                                target="_blank"
                                class="rounded-xl border border-[#00483b] px-5 py-3 text-sm font-semibold text-[#00483b] transition hover:bg-green-50"
                            >
                                Lihat LKM
                            </a>


                            {{-- View Submitted Answer --}}
                            @if ($submission)

                                <a
                                    href="{{ $submission->file_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm font-semibold text-green-700 transition hover:bg-green-100"
                                >
                                    Lihat Jawaban
                                </a>

                            @endif


                            {{-- Submit / Resubmit --}}
                            <button
                                type="button"
                                data-lkm-part="{{ $part }}"
                                class="lkm-submit-button rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31]"
                            >
                                {{ $submission ? 'Ganti Link' : 'Kumpulkan Jawaban' }}
                            </button>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>



{{-- ========================================================= --}}
{{-- GOOGLE DRIVE LINK MODAL                                   --}}
{{-- ========================================================= --}}

<div
    id="uploadModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4 backdrop-blur-sm"
    onclick="closeUploadModal()"
>

    <div
        class="w-full max-w-lg rounded-3xl bg-white p-7 shadow-2xl"
        onclick="event.stopPropagation()"
    >

        {{-- Modal Header --}}
        <div class="flex items-start justify-between">

            <div>

                <p class="text-xs font-bold uppercase tracking-widest text-green-600">
                    Pengumpulan LKM
                </p>

                <h3
                    id="modalTitle"
                    class="mt-2 text-2xl font-black text-[#12483c]"
                >
                    Kumpulkan Jawaban LKM 01
                </h3>

            </div>


            <button
                type="button"
                onclick="closeUploadModal()"
                class="flex h-9 w-9 items-center justify-center rounded-full text-2xl text-gray-400 transition hover:bg-gray-100 hover:text-gray-700"
            >
                &times;
            </button>

        </div>


        {{-- Instructions --}}
        <div class="mt-5 rounded-2xl border border-blue-100 bg-blue-50 p-4">

            <p class="text-sm font-bold text-[#12483c]">
                Sebelum mengumpulkan:
            </p>

            <ol class="mt-3 space-y-2 text-sm leading-6 text-gray-600">

                <li class="flex gap-2">
                    <span class="font-bold text-[#00483b]">1.</span>
                    <span>Upload hasil pengerjaan LKM ke Google Drive.</span>
                </li>

                <li class="flex gap-2">
                    <span class="font-bold text-[#00483b]">2.</span>
                    <span>
                        Ubah akses file menjadi
                        <strong>Anyone with the link → Viewer</strong>.
                    </span>
                </li>

                <li class="flex gap-2">
                    <span class="font-bold text-[#00483b]">3.</span>
                    <span>Salin link Google Drive tersebut.</span>
                </li>

                <li class="flex gap-2">
                    <span class="font-bold text-[#00483b]">4.</span>
                    <span>Tempelkan link pada kolom di bawah.</span>
                </li>

            </ol>

        </div>


        {{-- Form --}}
        <form
            id="uploadForm"
            method="POST"
            class="mt-6"
        >

            @csrf


            {{-- Google Drive URL --}}
            <label
                for="fileUrl"
                class="block text-sm font-bold text-[#12483c]"
            >
                Link Google Drive
            </label>


            <div class="relative mt-2">

                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-xl">
                    🔗
                </div>

                <input
                    type="url"
                    name="file_url"
                    id="fileUrl"
                    placeholder="https://drive.google.com/..."
                    autocomplete="off"
                    class="w-full rounded-xl border border-gray-200 bg-white py-3.5 pl-12 pr-4 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-[#00483b] focus:ring-2 focus:ring-green-100"
                >

            </div>


            <p
                id="urlHelp"
                class="mt-2 text-xs leading-5 text-gray-500"
            >
                Pastikan file Google Drive dapat diakses oleh
                <strong>Anyone with the link</strong> sebagai <strong>Viewer</strong>.
            </p>


            {{-- Buttons --}}
            <div class="mt-6 flex gap-3">

                <button
                    type="button"
                    onclick="closeUploadModal()"
                    class="flex-1 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                >
                    Batal
                </button>


                <button
                    type="submit"
                    id="submitUploadButton"
                    class="flex-1 rounded-xl bg-[#00483b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#063b31] disabled:cursor-not-allowed disabled:opacity-50"
                    disabled
                >
                    Kumpulkan Jawaban
                </button>

            </div>

        </form>

    </div>

</div>



{{-- ========================================================= --}}
{{-- JAVASCRIPT                                                 --}}
{{-- ========================================================= --}}

<script>

    let selectedLkmPart = null;


    // =========================================================
    // OPEN MODAL
    // =========================================================

    function openUploadModal(lkmPart) {

        selectedLkmPart = lkmPart;

        const modal = document.getElementById('uploadModal');
        const modalTitle = document.getElementById('modalTitle');
        const uploadForm = document.getElementById('uploadForm');
        const fileUrl = document.getElementById('fileUrl');
        const submitButton = document.getElementById('submitUploadButton');


        modalTitle.textContent =
            'Kumpulkan Jawaban LKM ' +
            String(lkmPart).padStart(2, '0');


        uploadForm.action =
            '/lkm/' + lkmPart + '/submit';


        fileUrl.value = '';

        submitButton.disabled = true;
        submitButton.textContent = 'Kumpulkan Jawaban';


        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.classList.add('overflow-hidden');


        setTimeout(() => {
            fileUrl.focus();
        }, 100);

    }


    // =========================================================
    // CLOSE MODAL
    // =========================================================

    function closeUploadModal() {

        const modal = document.getElementById('uploadModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        selectedLkmPart = null;

        document.body.classList.remove('overflow-hidden');

    }


    // =========================================================
    // GOOGLE DRIVE URL VALIDATION
    // =========================================================

    const fileUrlInput =
        document.getElementById('fileUrl');

    const submitButton =
        document.getElementById('submitUploadButton');


    if (fileUrlInput) {

        fileUrlInput.addEventListener('input', function () {

            const value = this.value.trim();


            if (!value) {

                submitButton.disabled = true;

                return;

            }


            try {

                const url = new URL(value);


                const isGoogleDrive =
                    url.protocol === 'https:' &&
                    (
                        url.hostname === 'drive.google.com' ||
                        url.hostname === 'www.drive.google.com'
                    );


                if (!isGoogleDrive) {

                    submitButton.disabled = true;

                    return;

                }


                submitButton.disabled = false;

            } catch (error) {

                submitButton.disabled = true;

            }

        });

    }


    // =========================================================
    // FORM SUBMIT
    // =========================================================

    const uploadForm =
        document.getElementById('uploadForm');


    if (uploadForm) {

        uploadForm.addEventListener('submit', function (event) {

            const url =
                fileUrlInput.value.trim();


            if (!url) {

                event.preventDefault();

                Swal.fire({
                    icon: 'error',
                    title: 'Link belum diisi',
                    text: 'Silakan masukkan link Google Drive.',
                    confirmButtonColor: '#00483b'
                });

                return;

            }


            try {

                const parsedUrl = new URL(url);


                const isGoogleDrive =
                    parsedUrl.protocol === 'https:' &&
                    (
                        parsedUrl.hostname === 'drive.google.com' ||
                        parsedUrl.hostname === 'www.drive.google.com'
                    );


                if (!isGoogleDrive) {

                    event.preventDefault();

                    Swal.fire({
                        icon: 'error',
                        title: 'Link tidak valid',
                        text: 'Silakan masukkan link Google Drive yang valid.',
                        confirmButtonColor: '#00483b'
                    });

                    return;

                }

            } catch (error) {

                event.preventDefault();

                Swal.fire({
                    icon: 'error',
                    title: 'Link tidak valid',
                    text: 'Silakan periksa kembali link Google Drive.',
                    confirmButtonColor: '#00483b'
                });

                return;

            }


            submitButton.disabled = true;
            submitButton.textContent = 'Mengirim...';

        });

    }


    // =========================================================
    // ESC TO CLOSE
    // =========================================================

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeUploadModal();

        }

    });

    document.querySelectorAll('.lkm-submit-button').forEach(function (button) {

        button.addEventListener('click', function () {

            const lkmPart = this.dataset.lkmPart;

            openUploadModal(lkmPart);

        });

    });

</script>



{{-- ========================================================= --}}
{{-- SWEETALERT                                                 --}}
{{-- ========================================================= --}}

@if (session('success'))

    <script>

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            confirmButtonColor: '#00483b'
        });

    </script>

@endif


@if ($errors->any())

    <script>

        Swal.fire({
            icon: 'error',
            title: 'Pengumpulan Gagal',
            text: "{{ $errors->first() }}",
            confirmButtonColor: '#00483b'
        });

    </script>

@endif

@endsection