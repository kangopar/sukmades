<?php

use App\Http\Controllers\Public\PublicHomeController;
use App\Http\Controllers\Survey\DomicileOptionController;
use App\Http\Controllers\Survey\PublicSurveyController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/domisili', DomicileOptionController::class)->middleware('throttle:120,1')->name('domicile.options');

Route::get('/', PublicHomeController::class)->name('home');
Route::inertia('/kecamatan', 'public/DistrictDirectory')->name('districts.index');
Route::inertia('/tentang', 'public/About')->name('about');
Route::inertia('/faq', 'public/Faq')->name('faq');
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
