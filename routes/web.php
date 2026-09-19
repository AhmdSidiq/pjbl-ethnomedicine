<?php

// use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SubmissionController;
use App\Models\Submission;
use App\Models\EvaluationSubmission;
use App\Http\Controllers\EvaluationSubmissionController;


Route::get('/', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
    return redirect('/admin');
}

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
    $submissions = Submission::where('user_id', Auth::id())
        ->get()
        ->keyBy('lkm_part');

    return view('pages.lkm', [
        'submissions' => $submissions,
    ]);
})->middleware('auth')->name('lkm');

Route::get('/evaluasi', function () {
    $submissions = collect();

    if (Auth::check()) {
        $submissions = EvaluationSubmission::where('user_id', Auth::id())
            ->get()
            ->keyBy('evaluation_type');
    }

    return view('pages.evaluation', [
        'submissions' => $submissions,
    ]);
})->name('evaluation');

Route::get('/biografi', function () {
    return view('pages.researchers');
})->name('researchers');

Route::post('/lkm/{lkmPart}/submit', [SubmissionController::class, 'store'])
    ->middleware('auth')
    ->name('lkm.submit');

Route::post(
    '/evaluasi/{evaluationType}/submit',
    [EvaluationSubmissionController::class, 'store']
)->middleware('auth')->name('evaluation.submit');    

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


// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';

