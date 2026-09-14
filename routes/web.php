<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/model-profile', function () {
    return view('pages.profile');
})->name('model.profile');

Route::get('/panduan', function () {
    return view('pages.guide');
})->name('guide');

Route::get('/rps', function () {
    return view('pages.rps');
})->name('rps');

Route::get('/sintaks', function () {
    return view('pages.syntax');
})->name('syntax');

Route::get('/bahan-ajar', function () {
    return view('pages.materials');
})->name('materials');

Route::get('/video', function () {
    return view('pages.videos');
})->name('videos');

Route::get('/lkm', function () {
    return view('pages.lkm');
})->name('lkm');

Route::get('/evaluasi', function () {
    return view('pages.evaluation');
})->name('evaluation');

Route::get('/biografi', function () {
    return view('pages.researchers');
})->name('researchers');

Route::get('/search', function () {
    $query = request('q');

    $results = collect([
        [
            'title' => 'Profil Model PjBL-Ethnomedicine',
            'description' => 'Profil Model PjBL-Ethnomedicine',
            'route' => 'profile',
            'type' => 'Halaman',
        ],
        [
            'title' => 'RPS',
            'description' => 'Rencana Pembelajaran Semester',
            'route' => 'rps',
            'type' => 'Dokumen',
        ],
        [
            'title' => 'Sintaks Model',
            'description' => 'Sintaks Model PjBL-Ethnomedicine',
            'route' => 'syntax',
            'type' => 'Halaman',
        ],
        [
            'title' => 'Bahan Ajar',
            'description' => 'Kumpulan bahan ajar PjBL-Ethnomedicine',
            'route' => 'materials',
            'type' => 'Bahan Ajar',
        ],
        [
            'title' => 'Video Pembelajaran',
            'description' => 'Kumpulan video pembelajaran',
            'route' => 'videos',
            'type' => 'Video',
        ],
        [
            'title' => 'LKM',
            'description' => 'Lembar Kerja Mahasiswa',
            'route' => 'lkm',
            'type' => 'LKM',
        ],
        [
            'title' => 'Soal-Soal',
            'description' => 'Evaluasi keterampilan berpikir kreatif dan literasi sains',
            'route' => 'evaluation',
            'type' => 'Evaluasi',
        ],
        [
            'title' => 'Biografi Peneliti',
            'description' => 'Informasi penyusun dan pembimbing',
            'route' => 'researchers',
            'type' => 'Halaman',
        ],
    ]);

    if ($query) {
        $results = $results->filter(function ($item) use ($query) {
            return str_contains(
                strtolower($item['title'] . ' ' . $item['description']),
                strtolower($query)
            );
        });
    }

    return view('pages.search', [
        'query' => $query,
        'results' => $results,
    ]);
})->name('search');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', function () {
        return 'Admin Panel';
    })->name('admin');
});