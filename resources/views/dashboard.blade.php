@extends('layouts.app')

@section('content')

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

    <div class="mb-8">
        <p class="text-sm font-medium text-green-600">
            Dashboard Mahasiswa
        </p>

        <h1 class="mt-2 text-3xl font-bold text-gray-900">
            Selamat datang, {{ Auth::user()->name }} 👋
        </h1>

        <p class="mt-2 text-gray-600">
            Kelola aktivitas pembelajaran PjBL-Ethnomedicine kamu di sini.
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">

        <a href="{{ route('materials') }}"
           class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-green-50">
                <i class='bx bx-book-open text-2xl text-green-600'></i>
            </div>

            <h2 class="font-bold text-gray-900">
                Bahan Ajar
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Pelajari materi pembelajaran.
            </p>
        </a>

        <a href="{{ route('lkm') }}"
           class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                <i class='bx bx-file text-2xl text-blue-600'></i>
            </div>

            <h2 class="font-bold text-gray-900">
                LKM
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Akses Lembar Kerja Mahasiswa.
            </p>
        </a>

        <a href="{{ route('videos') }}"
           class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50">
                <i class='bx bx-video text-2xl text-orange-500'></i>
            </div>

            <h2 class="font-bold text-gray-900">
                Video Pembelajaran
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Tonton video pembelajaran.
            </p>
        </a>

        <a href="{{ route('evaluation') }}"
           class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50">
                <i class='bx bx-edit text-2xl text-purple-600'></i>
            </div>

            <h2 class="font-bold text-gray-900">
                Evaluasi
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Akses soal evaluasi.
            </p>
        </a>

    </div>

</div>

@endsection