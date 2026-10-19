<?php

namespace App\Http\Controllers\Public;

use App\Domain\PublicSite\PublicBoard;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicCatalogController extends Controller
{
    public function services(Request $request, PublicBoard $board): Response
    {
        return Inertia::render('public/ServiceCatalog', $board->serviceIndex(
            $this->filter($request, 'kecamatan'),
            $this->filter($request, 'kategori'),
            max(1, (int) $request->query('halaman', 1)),
        ));
    }

    public function results(Request $request, PublicBoard $board): Response
    {
        $family = $request->query('keluarga') === 'ipak' ? 'ipak' : 'ipkp';
        $year = (int) $request->query('tahun', now()->timezone('Asia/Jakarta')->year);

        return Inertia::render('public/SurveyResults', $board->resultIndex(
            $year > 0 ? $year : (int) now()->timezone('Asia/Jakarta')->year,
            $family,
        ));
    }

    private function filter(Request $request, string $key): ?string
    {
        $value = trim($request->string($key)->toString());

        return $value === '' ? null : mb_substr($value, 0, 80);
    }
}
