<?php

use App\Http\Responses\OperationalRedirect;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Fortify;

require __DIR__.'/public.php';
require __DIR__.'/admin.php';
require __DIR__.'/operations.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function (Request $request) {
        $user = $request->user();
        $home = OperationalRedirect::home($request);

        if ($user instanceof User && $home !== Fortify::redirects('login')) {
            return redirect($home);
        }

        return Inertia::render('Dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
