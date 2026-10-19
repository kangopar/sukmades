<?php

declare(strict_types=1);

namespace App\Domain\PublicSite;

use App\Domain\Faq\FaqBoard;
use App\Domain\ServiceStandard\ComponentCatalog;
use App\Domain\Visits\VisitSummary;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardComponent;
use App\Models\SurveyConfiguration;
use App\Models\SurveyConfigurationService;
use App\Models\Territory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class PublicBoard
{
    public function __construct(
        private readonly FaqBoard $faqs,
        private readonly VisitSummary $visits,
        private readonly PublicScore $scores,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function home(): array
    {
        $faq = $this->faqs->published();

        return [
            'districts' => $this->districts(),
            'serviceCount' => $this->publishedServiceCount(),
            'categories' => $this->categories(),
            'services' => $this->services(),
            'places' => $this->places(),
            'publishedSurveyCount' => $this->publishedSurveyCount(),
            'openSurveys' => $this->surveys(true),
            'closedSurveys' => $this->surveys(false),
            'faqs' => array_slice($faq, 0, 3),
            'scores' => $this->scores->pair((int) now()->timezone('Asia/Jakarta')->year),
            'visitorSummary' => $this->visits->homepage(),
        ];
    }

    /**
     * @return list<array{id: int, category: string, question: string, answer: string}>
     */
    public function faqs(): array
    {
        return $this->faqs->published();
    }

    /**
     * @return list<array{code: string, name: string, units: int}>
     */
    public function districts(): array
    {
        return Territory::query()
            ->where('kind', 'kecamatan')
            ->where('is_active', true)
            ->where('code', 'not like', 'DEMO%')
            ->withCount(['children as units' => function ($query): void {
                $query->whereIn('kind', ['desa', 'kelurahan'])->where('is_active', true);
            }])
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(fn (Territory $territory): array => [
                'code' => $territory->code,
                'name' => $territory->name,
                'units' => (int) $territory->getAttribute('units'),
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array{code: string, name: string, kind: string}>
     */
    public function units(Territory $district): array
    {
        return $district->children()
            ->whereIn('kind', ['desa', 'kelurahan'])
            ->where('is_active', true)
            ->where('code', 'not like', 'DEMO%')
            ->orderBy('name')
            ->orderBy('id')
            ->get(['code', 'name', 'kind'])
            ->map(fn (Territory $unit): array => [
                'code' => $unit->code,
                'name' => $unit->name,
                'kind' => $unit->kind === 'kelurahan' ? 'Kelurahan' : 'Desa',
            ])
            ->values()
            ->all();
    }

    public function publishedServiceCount(): int
    {
        return $this->publishedServices()->count();
    }

    /**
     * @return list<array{name: string, icon: string, total: int}>
     */
    public function categories(): array
    {
        return ServiceType::query()
            ->where('is_active', true)
            ->whereNotNull('icon_key')
            ->withCount(['services as total' => function ($query): void {
                $query->where('status', 'active')
                    ->whereHas('territory', fn ($territory) => $territory->where('code', 'not like', 'DEMO%'))
                    ->whereHas('revisions', fn ($revision) => $revision->where('status', 'published'));
            }])
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(fn (ServiceType $type): array => [
                'name' => $type->name,
                'icon' => (string) $type->icon_key,
                'total' => (int) $type->getAttribute('total'),
            ])
            ->filter(fn (array $row): bool => $row['total'] > 0)
            ->values()
            ->all();
    }

    /**
     * @return list<array{code: string, name: string, village: string, district: string, path: string}>
     */
    public function services(): array
    {
        $services = $this->publishedServices()
            ->with(['territory.parent'])
            ->orderByDesc('id')
            ->limit(6)
            ->get();
        $paths = $this->pathsFor($services);

        return $services
            ->map(function (Service $service) use ($paths): array {
                $unit = $service->territory;
                $district = $unit?->kind === 'kecamatan' ? $unit : $unit?->parent;

                return [
                    'code' => $service->code,
                    'name' => $service->name,
                    'village' => $unit?->name ?? '',
                    'district' => $district?->name ?? '',
                    'path' => $paths[$service->id] ?? '',
                ];
            })
            ->values()
            ->all();
    }

    public function legacyServicePath(string $code): ?string
    {
        $services = $this->publishedServices()
            ->where('code', $code)
            ->with(['territory.parent'])
            ->limit(2)
            ->get();

        if ($services->count() !== 1) {
            return null;
        }

        return $this->pathsFor($services)[$services->first()->id] ?? null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function servicePage(Territory $district, Territory $unit, string $slug): ?array
    {
        $services = $this->publishedServices()
            ->where('territory_id', $unit->id)
            ->with(['territory.parent', 'type'])
            ->orderBy('id')
            ->get();
        $slugs = $this->slugs($services);
        $service = $services->first(fn (Service $item): bool => ($slugs[$item->id] ?? '') === $slug);

        if (! $service instanceof Service) {
            return null;
        }

        $revision = $service->revisions()
            ->where('status', 'published')
            ->orderByDesc('number')
            ->with('components')
            ->first();
        $bodies = [];

        foreach ($revision?->components ?? [] as $component) {
            if ($component instanceof StandardComponent) {
                $bodies[$component->component_key] = $component->body;
            }
        }

        $labels = $this->surveyLabels([$service->id]);
        $startsOn = SurveyConfiguration::query()
            ->where('status', 'published')
            ->whereHas('services', fn (Builder $link) => $link->where('service_id', $service->id))
            ->max('starts_on');
        $year = is_string($startsOn) && $startsOn !== ''
            ? (int) Carbon::parse($startsOn)->year
            : (int) now()->timezone('Asia/Jakarta')->year;

        return [
            'name' => $service->name,
            'slug' => $slug,
            'category' => $service->type?->name ?? '',
            'district' => $district->name,
            'districtCode' => $district->code,
            'unit' => [
                'code' => $unit->code,
                'name' => $unit->name,
                'kind' => $unit->kind === 'kelurahan' ? 'Kelurahan' : 'Desa',
            ],
            'survey' => $labels[$service->id] ?? null,
            'year' => $year,
            'components' => array_map(fn (array $component): array => [
                'label' => $component['label'],
                'body' => trim(strip_tags((string) ($bodies[$component['key']] ?? ''))) === ''
                    ? ''
                    : (string) ($bodies[$component['key']] ?? ''),
            ], ComponentCatalog::all()),
            'extras' => $this->extras($service, $district, $unit, $slug),
            'scores' => $this->scores->pair($year, $service->id),
        ];
    }

    public function publishedService(Territory $unit, string $slug): ?Service
    {
        $services = $this->publishedServices()
            ->where('territory_id', $unit->id)
            ->orderBy('id')
            ->get();
        $slugs = $this->slugs($services);

        return $services->first(fn (Service $service): bool => ($slugs[$service->id] ?? '') === $slug);
    }

    /**
     * @return list<array{code: string, name: string, kind: string, district: string, districtName: string}>
     */
    public function places(): array
    {
        return Territory::query()
            ->whereIn('kind', ['desa', 'kelurahan'])
            ->where('is_active', true)
            ->where('code', 'not like', 'DEMO%')
            ->with('parent:id,code,name')
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(fn (Territory $unit): array => [
                'code' => $unit->code,
                'name' => $unit->name,
                'kind' => $unit->kind === 'kelurahan' ? 'Kelurahan' : 'Desa',
                'district' => $unit->parent?->code ?? '',
                'districtName' => $unit->parent?->name ?? '',
            ])
            ->values()
            ->all();
    }

    public function publishedSurveyCount(): int
    {
        return SurveyConfiguration::query()
            ->where('status', 'published')
            ->whereHas('territory', fn ($query) => $query->where('code', 'not like', 'DEMO%'))
            ->count();
    }

    /**
     * @return array{district: string, districtCode: string, unit: array{code: string, name: string, kind: string}, services: list<array{code: string, name: string, survey: string|null}>}
     */
    public function unitProfile(Territory $district, Territory $unit): array
    {
        $services = $this->publishedServices()
            ->where('territory_id', $unit->id)
            ->with('territory.parent')
            ->orderBy('name')
            ->orderBy('id')
            ->get();
        $labels = $this->surveyLabels($services->pluck('id')->all());
        $paths = $this->pathsFor($services);

        return [
            'district' => $district->name,
            'districtCode' => $district->code,
            'unit' => [
                'code' => $unit->code,
                'name' => $unit->name,
                'kind' => $unit->kind === 'kelurahan' ? 'Kelurahan' : 'Desa',
            ],
            'services' => $services->map(fn (Service $service): array => [
                'code' => $service->code,
                'name' => $service->name,
                'path' => $paths[$service->id] ?? '',
                'survey' => $labels[$service->id] ?? null,
            ])->values()->all(),
        ];
    }

    /**
     * @return array{rows: list<array{code: string, name: string, path: string, village: string, district: string, category: string, survey: string|null}>, total: int, page: int, pages: int, districts: list<array{code: string, name: string, units: int}>, categories: list<array{name: string, icon: string, total: int}>, district: string, category: string}
     */
    public function serviceIndex(?string $districtCode, ?string $category, int $page): array
    {
        $page = max(1, $page);
        $query = $this->publishedServices()->with(['territory.parent', 'type']);

        if (is_string($districtCode) && $districtCode !== '') {
            $query->where(function ($inner) use ($districtCode): void {
                $inner->whereHas('territory', fn ($territory) => $territory->where('code', $districtCode))
                    ->orWhereHas('territory.parent', fn ($parent) => $parent->where('code', $districtCode));
            });
        }

        if (is_string($category) && $category !== '') {
            $query->whereHas('type', fn ($type) => $type->where('name', $category));
        }

        $total = (clone $query)->count();
        $services = $query->orderBy('name')->orderBy('id')->forPage($page, 15)->get();
        $labels = $this->surveyLabels($services->pluck('id')->all());
        $paths = $this->pathsFor($services);

        return [
            'rows' => $services->map(function (Service $service) use ($labels, $paths): array {
                $unit = $service->territory;
                $district = $unit?->kind === 'kecamatan' ? $unit : $unit?->parent;

                return [
                    'code' => $service->code,
                    'name' => $service->name,
                    'path' => $paths[$service->id] ?? '',
                    'village' => $unit?->name ?? '',
                    'district' => $district?->name ?? '',
                    'category' => $service->type?->name ?? '',
                    'survey' => $labels[$service->id] ?? null,
                ];
            })->values()->all(),
            'total' => $total,
            'page' => $page,
            'pages' => max(1, (int) ceil($total / 15)),
            'districts' => $this->districts(),
            'categories' => $this->categories(),
            'district' => $districtCode ?? '',
            'category' => $category ?? '',
        ];
    }

    /**
     * @return array{family: string, year: int, years: list<int>, scores: array{ipkp: array<string, mixed>, ipak: array<string, mixed>}}
     */
    public function resultIndex(int $year, string $family): array
    {
        $family = $family === 'ipak' ? 'ipak' : 'ipkp';
        $years = SurveyConfiguration::query()
            ->where('status', 'published')
            ->whereHas('territory', fn ($query) => $query->where('code', 'not like', 'DEMO%'))
            ->selectRaw('YEAR(starts_on) as survey_year')
            ->distinct()
            ->orderByDesc('survey_year')
            ->pluck('survey_year')
            ->map(fn ($value): int => (int) $value)
            ->filter(fn (int $value): bool => $value > 0)
            ->values()
            ->all();

        if ($years !== [] && ! in_array($year, $years, true)) {
            $year = $years[0];
        }

        return [
            'family' => $family,
            'year' => $year,
            'years' => $years,
            'scores' => $this->scores->detail($year),
        ];
    }

    /**
     * @param  list<int>  $serviceIds
     * @return array<int, string>
     */
    private function surveyLabels(array $serviceIds): array
    {
        if ($serviceIds === []) {
            return [];
        }

        $labels = [];
        $links = SurveyConfigurationService::query()
            ->whereIn('service_id', $serviceIds)
            ->whereHas('configuration', fn ($query) => $query->where('status', 'published'))
            ->with('configuration')
            ->get();

        foreach ($links as $link) {
            $configuration = $link->configuration;

            if (! $configuration instanceof SurveyConfiguration) {
                continue;
            }

            $open = $this->availability($configuration) === 'berjalan';

            if ($open || ! array_key_exists($link->service_id, $labels)) {
                $labels[$link->service_id] = $open ? 'Survei aktif' : 'Survei ditutup';
            }
        }

        return $labels;
    }

    /**
     * @param  Collection<int, Service>  $services
     * @return array<int, string>
     */
    private function pathsFor(Collection $services): array
    {
        if ($services->isEmpty()) {
            return [];
        }

        $siblings = $this->publishedServices()
            ->whereIn('territory_id', $services->pluck('territory_id')->unique()->filter()->all())
            ->with('territory.parent')
            ->orderBy('id')
            ->get()
            ->groupBy('territory_id');
        $paths = [];

        foreach ($siblings as $group) {
            $slugs = $this->slugs($group);

            foreach ($group as $service) {
                $unit = $service->territory;
                $district = $unit?->kind === 'kecamatan' ? $unit : $unit?->parent;

                if (! $unit instanceof Territory || ! $district instanceof Territory || ! isset($slugs[$service->id])) {
                    continue;
                }

                $paths[$service->id] = '/direktori/'.$district->code.'/'.$unit->code.'/'.$slugs[$service->id];
            }
        }

        return $paths;
    }

    /**
     * @param  Collection<int, Service>  $services
     * @return array<int, string>
     */
    private function slugs(Collection $services): array
    {
        $items = $services->sortBy('id')->values();
        $bases = [];

        foreach ($items as $service) {
            $base = $this->slugBase($service);
            $bases[$base] = ($bases[$base] ?? 0) + 1;
        }

        $used = [];
        $map = [];

        foreach ($items as $service) {
            $base = $this->slugBase($service);
            $slug = $bases[$base] > 1 ? $base.'-'.(Str::slug($service->code) !== '' ? Str::slug($service->code) : $service->id) : $base;

            if (isset($used[$slug])) {
                $slug .= '-'.$service->id;
            }

            $used[$slug] = true;
            $map[$service->id] = $slug;
        }

        return $map;
    }

    private function slugBase(Service $service): string
    {
        $base = Str::slug($service->name);

        return $base !== '' ? $base : 'layanan';
    }

    /**
     * @return list<array{label: string, text: string, href: ?string, fileName: ?string}>
     */
    private function extras(Service $service, Territory $district, Territory $unit, string $slug): array
    {
        $officer = trim(strip_tags((string) $service->complaint_officer));
        $prefix = '/direktori/'.$district->code.'/'.$unit->code.'/'.$slug.'/berkas/';

        return [
            [
                'label' => 'Petugas pengaduan',
                'text' => $officer,
                'href' => null,
                'fileName' => null,
            ],
            $this->fileExtra('SK pengaduan', $service->complaint_decree_path, $service->complaint_decree_name, $prefix.'sk-pengaduan'),
            $this->fileExtra('Dokumen SOP', $service->sop_path, $service->sop_name, $prefix.'sop'),
            $this->fileExtra('Rekognisi', $service->recognition_path, $service->recognition_name, $prefix.'rekognisi'),
        ];
    }

    /**
     * @return array{label: string, text: string, href: ?string, fileName: ?string}
     */
    private function fileExtra(string $label, mixed $path, mixed $name, string $href): array
    {
        $stored = is_string($path) && $path !== '' && ! str_contains($path, '..') && Storage::disk('local')->exists($path);

        return [
            'label' => $label,
            'text' => '',
            'href' => $stored ? $href : null,
            'fileName' => $stored && is_string($name) && $name !== '' ? $name : null,
        ];
    }

    /**
     * @return Builder<Service>
     */
    private function publishedServices(): Builder
    {
        return Service::query()
            ->where('status', 'active')
            ->whereHas('territory', fn ($query) => $query->where('code', 'not like', 'DEMO%'))
            ->whereHas('revisions', fn ($query) => $query->where('status', 'published'));
    }

    /**
     * @return list<array{token: string, name: string, village: string, district: string, period: string, availability: string}>
     */
    private function surveys(bool $open): array
    {
        return SurveyConfiguration::query()
            ->where('status', 'published')
            ->whereHas('territory', fn ($query) => $query->where('code', 'not like', 'DEMO%'))
            ->with(['territory.parent'])
            ->orderByDesc('id')
            ->get()
            ->filter(fn (SurveyConfiguration $configuration): bool => $this->open($configuration) === $open)
            ->take(6)
            ->map(function (SurveyConfiguration $configuration): array {
                $unit = $configuration->territory;
                $district = $unit?->kind === 'kecamatan' ? $unit : $unit?->parent;
                $availability = $this->availability($configuration);

                return [
                    'token' => $configuration->public_token,
                    'name' => $configuration->name,
                    'village' => $unit?->name ?? '',
                    'district' => $district?->name ?? '',
                    'period' => $this->period($configuration),
                    'availability' => $availability,
                ];
            })
            ->values()
            ->all();
    }

    private function open(SurveyConfiguration $configuration): bool
    {
        return $this->availability($configuration) === 'berjalan';
    }

    private function availability(SurveyConfiguration $configuration): string
    {
        if ($configuration->paused_at !== null) {
            return 'dijeda';
        }

        $now = now();

        if ($now->lt($configuration->starts_at)) {
            return 'belum mulai';
        }

        if ($now->gte($configuration->ends_exclusive_at)) {
            return 'selesai';
        }

        return 'berjalan';
    }

    private function period(SurveyConfiguration $configuration): string
    {
        $start = Carbon::parse($configuration->starts_on)->timezone('Asia/Jakarta')->format('d-m-Y');
        $end = Carbon::parse($configuration->ends_on)->timezone('Asia/Jakarta')->format('d-m-Y');

        return $start.' – '.$end.' WIB';
    }
}
