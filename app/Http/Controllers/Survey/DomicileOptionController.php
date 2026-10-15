<?php

namespace App\Http\Controllers\Survey;

use App\Domain\Master\DomicileCatalog;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DomicileOptionController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $parent = $request->query('induk');

        if ($parent === null || $parent === '') {
            return response()->json(['data' => DomicileCatalog::children(null)]);
        }

        if (! is_string($parent) || preg_match('/^\d{1,16}$/', $parent) !== 1) {
            abort(422);
        }

        return response()->json(['data' => DomicileCatalog::children($parent)]);
    }
}
