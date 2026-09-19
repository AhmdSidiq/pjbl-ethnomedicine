@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-12">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            Evaluasi Soal
        </h1>

        <p class="mt-2 text-gray-600">
            Silakan pilih evaluasi yang ingin dikerjakan.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Keterampilan Berpikir Kreatif --}}
        @php
            $creativeSubmission = $submissions->get('creative_thinking');
        @endphp

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

            <div class="w-12 h-12 rounded-xl bg-green-100
                        flex items-center justify-center
                        text-green-700 font-bold">
                01
            </div>

            <h2 class="mt-5 text-xl font-bold text-gray-900">
                Soal Keterampilan Berpikir Kreatif
            </h2>

            <p class="mt-2 text-sm leading-6 text-gray-600">
                Evaluasi keterampilan berpikir kreatif mahasiswa.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">

                <a
                    href="{{ asset('documents/evaluation/soal-keterampilan-berpikir-kreatif.pdf') }}"
                    target="_blank"
                    class="inline-flex items-center rounded-lg
                           bg-green-700 px-4 py-2.5
                           text-sm font-semibold text-white
                           hover:bg-green-800"
                >
                    Lihat Soal
                </a>

                @if ($creativeSubmission)

                    <a
                        href="{{ $creativeSubmission->file_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded-lg
                               border border-gray-300 px-4 py-2.5
                               text-sm font-semibold text-gray-700
                               hover:bg-gray-50"
                    >
                        Lihat Jawaban
                    </a>

                    <button
                        type="button"
                        data-evaluation-type="creative_thinking"
                        class="evaluation-submit-button inline-flex items-center
                               rounded-lg border border-green-700
                               px-4 py-2.5 text-sm font-semibold
                               text-green-700 hover:bg-green-50"
                    >
                        Ganti Link
                    </button>

                @else

                    <button
                        type="button"
                        data-evaluation-type="creative_thinking"
                        class="evaluation-submit-button inline-flex items-center
                               rounded-lg border border-green-700
                               px-4 py-2.5 text-sm font-semibold
                               text-green-700 hover:bg-green-50"
                    >
                        Kumpulkan Jawaban
                    </button>

                @endif

            </div>

            @if ($creativeSubmission)
                <div class="mt-4 text-sm font-medium text-green-700">
                    ✓ Sudah Dikumpulkan
                </div>
            @else
                <div class="mt-4 text-sm text-gray-500">
                    ○ Belum Dikumpulkan
                </div>
            @endif

        </div>


        {{-- Literasi Sains --}}
        @php
            $scienceSubmission = $submissions->get('scientific_literacy');
        @endphp

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

            <div class="w-12 h-12 rounded-xl bg-blue-100
                        flex items-center justify-center
                        text-blue-700 font-bold">
                02
            </div>

            <h2 class="mt-5 text-xl font-bold text-gray-900">
                Soal Kemampuan Literasi Sains
            </h2>

            <p class="mt-2 text-sm leading-6 text-gray-600">
                Evaluasi kemampuan literasi sains mahasiswa.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">

                <a
                    href="{{ asset('documents/evaluation/soal-kemampuan-literasi-sains.pdf') }}"
                    target="_blank"
                    class="inline-flex items-center rounded-lg
                           bg-blue-700 px-4 py-2.5
                           text-sm font-semibold text-white
                           hover:bg-blue-800"
                >
                    Lihat Soal
                </a>

                @if ($scienceSubmission)

                    <a
                        href="{{ $scienceSubmission->file_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded-lg
                               border border-gray-300 px-4 py-2.5
                               text-sm font-semibold text-gray-700
                               hover:bg-gray-50"
                    >
                        Lihat Jawaban
                    </a>

                    <button
                        type="button"
                        data-evaluation-type="scientific_literacy"
                        class="evaluation-submit-button inline-flex items-center
                               rounded-lg border border-blue-700
                               px-4 py-2.5 text-sm font-semibold
                               text-blue-700 hover:bg-blue-50"
                    >
                        Ganti Link
                    </button>

                @else

                    <button
                        type="button"
                        data-evaluation-type="scientific_literacy"
                        class="evaluation-submit-button inline-flex items-center
                               rounded-lg border border-blue-700
                               px-4 py-2.5 text-sm font-semibold
                               text-blue-700 hover:bg-blue-50"
                    >
                        Kumpulkan Jawaban
                    </button>

                @endif

            </div>

            @if ($scienceSubmission)
                <div class="mt-4 text-sm font-medium text-green-700">
                    ✓ Sudah Dikumpulkan
                </div>
            @else
                <div class="mt-4 text-sm text-gray-500">
                    ○ Belum Dikumpulkan
                </div>
            @endif

        </div>

    </div>

</div>


{{-- Modal --}}
<div
    id="evaluationModal"
    class="fixed inset-0 z-50 hidden items-center justify-center
           bg-black/50 px-4"
>
    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">

        <div class="flex items-start justify-between">

            <div>
                <h3 class="text-xl font-bold text-gray-900">
                    Kumpulkan Jawaban
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Upload jawaban ke Google Drive terlebih dahulu.
                </p>
            </div>

            <button
                type="button"
                id="closeEvaluationModal"
                class="text-2xl text-gray-400 hover:text-gray-600"
            >
                &times;
            </button>

        </div>

        <div class="mt-5 rounded-xl bg-blue-50 p-4 text-sm text-blue-800">

            <p class="font-semibold">
                Cara mengumpulkan:
            </p>

            <ol class="mt-2 list-decimal space-y-1 pl-5">
                <li>Upload jawaban ke Google Drive.</li>
                <li>
                    Atur akses menjadi
                    <strong>Anyone with the link → Viewer</strong>.
                </li>
                <li>Copy link Google Drive.</li>
                <li>Paste link tersebut di bawah.</li>
            </ol>

        </div>

        <form
            id="evaluationForm"
            method="POST"
            class="mt-5"
        >

            @csrf

            <label
                for="evaluationFileUrl"
                class="block text-sm font-medium text-gray-700"
            >
                Link Google Drive
            </label>

            <input
                type="url"
                id="evaluationFileUrl"
                name="file_url"
                class="mt-2 w-full rounded-lg border border-gray-300
                       px-4 py-3 text-sm outline-none
                       focus:border-green-600 focus:ring-2
                       focus:ring-green-100"
                placeholder="https://drive.google.com/..."
                required
            >

            <p
                id="evaluationUrlError"
                class="mt-2 hidden text-sm text-red-600"
            >
                Link harus berasal dari Google Drive.
            </p>

            <div class="mt-6 flex justify-end gap-3">

                <button
                    type="button"
                    id="cancelEvaluationModal"
                    class="rounded-lg border border-gray-300
                           px-4 py-2.5 text-sm font-semibold
                           text-gray-700 hover:bg-gray-50"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    id="submitEvaluationButton"
                    disabled
                    class="rounded-lg bg-green-700 px-4 py-2.5
                           text-sm font-semibold text-white
                           disabled:cursor-not-allowed
                           disabled:opacity-50"
                >
                    Kumpulkan
                </button>

            </div>

        </form>

    </div>
</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('evaluationModal');
    const form = document.getElementById('evaluationForm');
    const input = document.getElementById('evaluationFileUrl');
    const error = document.getElementById('evaluationUrlError');
    const submitButton = document.getElementById('submitEvaluationButton');

    function openModal(type) {
        form.action = `/evaluasi/${type}/submit`;

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        input.value = '';
        submitButton.disabled = true;
        error.classList.add('hidden');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.querySelectorAll('.evaluation-submit-button')
        .forEach(function (button) {

            button.addEventListener('click', function () {
                openModal(this.dataset.evaluationType);
            });

        });

    document.getElementById('closeEvaluationModal')
        .addEventListener('click', closeModal);

    document.getElementById('cancelEvaluationModal')
        .addEventListener('click', closeModal);

    input.addEventListener('input', function () {

        const value = this.value.trim();

        const valid =
            value.startsWith('https://drive.google.com/');

        submitButton.disabled = !valid;

        if (value.length > 0 && !valid) {
            error.classList.remove('hidden');
        } else {
            error.classList.add('hidden');
        }

    });

});

</script>

@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Jawaban evaluasi berhasil dikumpulkan.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#00a884'
            });
        });
    </script>
@endif

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Link Google Drive tidak valid.',
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif

@endsection