<?php

use App\Http\Controllers\Public\PublicCatalogController;
use App\Http\Controllers\Public\PublicDirectoryController;
use App\Http\Controllers\Public\PublicFaqController;
use App\Http\Controllers\Public\PublicHomeController;
use App\Http\Controllers\Public\VisitController;
use App\Http\Controllers\Survey\DomicileOptionController;
use App\Http\Controllers\Survey\PublicSurveyController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/domisili', DomicileOptionController::class)->middleware('throttle:120,1')->name('domicile.options');

Route::get('/', PublicHomeController::class)->name('home');
Route::post('/kunjungan', [VisitController::class, 'store'])->name('visits.store');
Route::inertia('/kecamatan', 'public/DistrictDirectory')->name('districts.index');
Route::inertia('/tentang', 'public/About')->name('about');
Route::get('/faq', PublicFaqController::class)->name('faq');
Route::get('/layanan', [PublicCatalogController::class, 'services'])->name('services.catalog');
Route::get('/hasil', [PublicCatalogController::class, 'results'])->name('results.public');
Route::get('/direktori', [PublicDirectoryController::class, 'index'])->name('directory.index');
Route::get('/direktori/layanan/{code}', [PublicDirectoryController::class, 'legacyService'])
    ->where('code', '[A-Za-z0-9][A-Za-z0-9._-]{0,63}')
    ->name('directory.service');
Route::get('/direktori/{district}/{unit}/{service}/berkas/{kind}', [PublicDirectoryController::class, 'file'])
    ->where([
        'district' => '[A-Za-z0-9][A-Za-z0-9._-]{0,63}',
        'unit' => '[A-Za-z0-9][A-Za-z0-9._-]{0,63}',
        'service' => '[a-z0-9]+(?:-[a-z0-9]+)*',
        'kind' => 'sop|sk-pengaduan|rekognisi',
    ])
    ->name('directory.service.file');
Route::get('/direktori/{district}/{unit}/{service}', [PublicDirectoryController::class, 'service'])
    ->where([
        'district' => '[A-Za-z0-9][A-Za-z0-9._-]{0,63}',
        'unit' => '[A-Za-z0-9][A-Za-z0-9._-]{0,63}',
        'service' => '[a-z0-9]+(?:-[a-z0-9]+)*',
    ])
    ->name('directory.service.show');
Route::get('/direktori/{district}/{unit}', [PublicDirectoryController::class, 'unit'])
    ->where(['district' => '[A-Za-z0-9][A-Za-z0-9._-]{0,63}', 'unit' => '[A-Za-z0-9][A-Za-z0-9._-]{0,63}'])
    ->name('directory.unit');
Route::get('/direktori/{code}', [PublicDirectoryController::class, 'show'])
    ->where('code', '[A-Za-z0-9][A-Za-z0-9._-]{0,63}')
    ->name('directory.show');
Route::inertia('/kontak', 'public/Contact')->name('contact');
Route::inertia('/privasi', 'public/Privacy')->name('privacy');
Route::inertia('/survei', 'public/SurveyList')->name('surveys.index');

Route::get('/kecamatan/{code}', function (string $code) {
    return Inertia::render('public/DistrictShow', ['code' => $code]);
})->where('code', 'DEMO-[A-Za-z0-9-]+')->name('districts.show');

Route::get('/desa/{code}', function (string $code) {
    return Inertia::render('public/VillageProfile', ['code' => $code]);
})->where('code', 'DEMO-DES-[A-Za-z0-9-]+')->name('villages.show');

Route::get('/kelurahan/{code}', function (string $code) {
    return Inertia::render('public/VillageProfile', ['code' => $code]);
})->where('code', 'DEMO-KEL-[A-Za-z0-9-]+')->name('kelurahan.show');

Route::get('/desa/{code}/layanan', function (string $code) {
    return Inertia::render('public/ServiceList', ['code' => $code]);
})->where('code', 'DEMO-DES-[A-Za-z0-9-]+')->name('villages.services');

Route::get('/kelurahan/{code}/layanan', function (string $code) {
    return Inertia::render('public/ServiceList', ['code' => $code]);
})->where('code', 'DEMO-KEL-[A-Za-z0-9-]+')->name('kelurahan.services');

Route::get('/layanan/{code}', function (string $code) {
    return Inertia::render('public/ServiceStandard', ['code' => $code]);
})->where('code', 'DEMO-LAY-[A-Za-z0-9-]+')->name('services.show');

Route::get('/survei/{fixture}', function (string $fixture) {
    return Inertia::render('public/SurveyForm', ['token' => $fixture]);
})->where('fixture', 'demo-[a-z0-9-]+')->name('surveys.show');

Route::get('/survei/{token}', [PublicSurveyController::class, 'show'])
    ->where('token', '[A-Za-z0-9]{32,80}')
    ->name('surveys.live');
Route::post('/survei/{token}/profil', [PublicSurveyController::class, 'lookup'])
    ->middleware('survey.limit:lookup')
    ->where('token', '[A-Za-z0-9]{32,80}')
    ->name('surveys.lookup');
Route::post('/survei/{token}/kirim', [PublicSurveyController::class, 'store'])
    ->middleware('survey.limit:submit')
    ->where('token', '[A-Za-z0-9]{32,80}')
    ->name('surveys.submit');
