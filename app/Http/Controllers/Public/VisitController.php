<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Visits\VisitRecorder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Throwable;

class VisitController extends Controller
{
    public function store(Request $request, VisitRecorder $recorder): Response
    {
        try {
            $recorder->capture($request);
        } catch (Throwable) {
            logger()->warning('Pencatatan kunjungan gagal.');
        }

        return response()->noContent();
    }
}
