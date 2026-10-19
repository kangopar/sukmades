<?php

namespace App\Http\Controllers\Public;

use App\Domain\PublicSite\PublicBoard;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Territory;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicDirectoryController extends Controller
{
    public function index(PublicBoard $board): Response
    {
        return Inertia::render('public/Directory', [
            'districts' => $board->districts(),
        ]);
    }

    public function show(PublicBoard $board, string $code): Response
    {
        $district = $this->district($code);

        return Inertia::render('public/DirectoryShow', [
            'district' => $district->name,
            'districtCode' => $district->code,
            'units' => $board->units($district),
        ]);
    }

    public function unit(PublicBoard $board, string $district, string $unit): Response
    {
        abort_if(str_starts_with(strtoupper($district), 'DEMO') || str_starts_with(strtoupper($unit), 'DEMO'), 404);

        $parent = $this->district($district);
        $child = Territory::query()
            ->whereIn('kind', ['desa', 'kelurahan'])
            ->where('is_active', true)
            ->where('code', $unit)
            ->where('parent_id', $parent->id)
            ->firstOrFail();

        return Inertia::render('public/UnitProfile', $board->unitProfile($parent, $child));
    }

    public function service(PublicBoard $board, string $district, string $unit, string $service): Response
    {
        [$parent, $child] = $this->place($district, $unit);
        $page = $board->servicePage($parent, $child, $service);
        abort_if($page === null, 404);

        return Inertia::render('public/PublishedService', [
            'service' => $page,
        ]);
    }

    public function file(PublicBoard $board, string $district, string $unit, string $service, string $kind): StreamedResponse
    {
        [, $child] = $this->place($district, $unit);
        $found = $board->publishedService($child, $service);
        abort_if(! $found instanceof Service, 404);

        $column = match ($kind) {
            'sop' => 'sop_path',
            'sk-pengaduan' => 'complaint_decree_path',
            'rekognisi' => 'recognition_path',
            default => null,
        };
        $nameColumn = match ($kind) {
            'sop' => 'sop_name',
            'sk-pengaduan' => 'complaint_decree_name',
            'rekognisi' => 'recognition_name',
            default => null,
        };
        abort_if($column === null || $nameColumn === null, 404);

        $path = $found->getAttribute($column);
        abort_unless(is_string($path) && $path !== '' && ! str_contains($path, '..'), 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, (string) $found->getAttribute($nameColumn));
    }

    public function legacyService(PublicBoard $board, string $code): RedirectResponse
    {
        $path = $board->legacyServicePath($code);
        abort_if($path === null, 404);

        return redirect($path);
    }

    /**
     * @return array{0: Territory, 1: Territory}
     */
    private function place(string $district, string $unit): array
    {
        abort_if(str_starts_with(strtoupper($district), 'DEMO') || str_starts_with(strtoupper($unit), 'DEMO'), 404);

        $parent = $this->district($district);
        $child = Territory::query()
            ->whereIn('kind', ['desa', 'kelurahan'])
            ->where('is_active', true)
            ->where('code', $unit)
            ->where('parent_id', $parent->id)
            ->firstOrFail();

        return [$parent, $child];
    }

    private function district(string $code): Territory
    {
        abort_if(str_starts_with(strtoupper($code), 'DEMO'), 404);

        return Territory::query()
            ->where('kind', 'kecamatan')
            ->where('is_active', true)
            ->where('code', $code)
            ->firstOrFail();
    }
}
