<?php

use App\Http\Controllers\DemoInstrumentPreviewController;
use App\Http\Controllers\DemoTerritoryOptionsController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('demo.admin')->group(function () {
    Route::inertia('/demo/admin', 'admin/Dashboard')->name('demo.admin.dashboard');
    Route::inertia('/demo/admin/wilayah', 'admin/Territory')->name('demo.admin.territory');
    Route::inertia('/demo/admin/standar', 'admin/StandardEditor')->name('demo.admin.standards');
    Route::inertia('/demo/admin/tinjauan', 'admin/Review')->name('demo.admin.review');
    Route::inertia('/demo/admin/konfigurasi', 'admin/Configurations')->name('demo.admin.configurations');
    Route::inertia('/demo/admin/instrumen', 'admin/InstrumentPreview')->name('demo.admin.instrument');
    Route::inertia('/demo/admin/respons', 'admin/Responses')->name('demo.admin.responses');
    Route::inertia('/demo/admin/laporan', 'admin/Reports')->name('demo.admin.reports');
    Route::inertia('/demo/admin/ekspor', 'admin/Exports')->name('demo.admin.export-queue');
    Route::inertia('/demo/admin/pengguna', 'admin/Users')->name('demo.admin.users');
    Route::inertia('/demo/admin/audit', 'admin/AuditLog')->name('demo.admin.audit');
    Route::inertia('/demo/admin/tindak-lanjut', 'admin/FollowUp')->name('demo.admin.follow');
    Route::inertia('/demo/admin/komponen', 'admin/Components')->name('demo.admin.components');
    Route::inertia('/demo/admin/komponen/ui', 'admin/BaseUi')->name('demo.admin.components.ui');
    Route::inertia('/demo/admin/komponen/form', 'admin/FormCatalog')->name('demo.admin.components.form');
    Route::inertia('/demo/admin/komponen/tabel', 'admin/TableCatalog')->name('demo.admin.components.table');
    Route::get('/demo/admin/wilayah-opsi', DemoTerritoryOptionsController::class)->name('demo.admin.territory-options');

    Route::get('/demo/admin/instrumen-draf/{version}', DemoInstrumentPreviewController::class)
        ->name('demo.admin.instrument-preview');

    Route::get('/demo/admin/bagikan/{token}', function (string $token) {
        return Inertia::render('admin/Share', ['token' => $token]);
    })->where('token', 'demo-[a-z0-9-]+')->name('demo.admin.share');
});
