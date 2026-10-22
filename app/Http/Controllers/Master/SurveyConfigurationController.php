<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\BoardAudience;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Master\OperationalAuditor;
use App\Domain\Master\ScopedIndex;
use App\Domain\Survey\ConfigurationWorkflow;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SurveyConfiguration;
use App\Models\SurveyConfigurationService;
use App\Models\SurveySubmission;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class SurveyConfigurationController extends Controller
{
    public function index(Request $request, EffectiveAccess $access, ScopedIndex $index): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'survey_configs.view'), 403);

        $ids = $access->territoryIds($actor, 'survey_configs.view');
        $units = Territory::query()->whereIn('id', $ids)->whereIn('kind', ['desa', 'kelurahan'])->orderBy('name')->get();
        $query = SurveyConfiguration::query()->with('territory.parent')->whereIn('territory_id', $ids);
        $kecamatan = $request->integer('kecamatan');
        $desa = $request->integer('desa');

        if ($kecamatan > 0) {
            $parent = Territory::query()->find($kecamatan);
            $within = $parent instanceof Territory && $parent->kind === 'kecamatan'
                ? array_values(array_intersect($parent->selfAndDescendantIds(), $ids))
                : [];
            abort_if($within === [], 404);
            $query->whereIn('territory_id', $within);
        }

        if ($desa > 0) {
            $place = $units->first(fn (Territory $territory): bool => $territory->id === $desa);
            abort_unless($place instanceof Territory, 404);
            abort_if($kecamatan > 0 && (int) $place->parent_id !== $kecamatan, 404);
            $query->where('territory_id', $place->id);
        }

        $period = $request->string('periode')->toString();
        $period = in_array($period, ['berlangsung', 'selesai', 'belum'], true) ? $period : 'semua';
        $now = now();

        if ($period === 'berlangsung') {
            $query->where('starts_at', '<=', $now)->where('ends_exclusive_at', '>', $now);
        } elseif ($period === 'selesai') {
            $query->where('ends_exclusive_at', '<=', $now);
        } elseif ($period === 'belum') {
            $query->where('starts_at', '>', $now);
        }

        $match = $request->string('kesesuaian')->toString();
        $match = in_array($match, ['sesuai', 'belum'], true) ? $match : 'semua';
        $filledSql = '(select count(distinct respondent_id) from survey_submissions where survey_submissions.survey_configuration_id = survey_configurations.id and survey_submissions.invalidated_at is null)';

        if ($match === 'sesuai') {
            $query->whereRaw($filledSql.' >= survey_configurations.target_unique');
        } elseif ($match === 'belum') {
            $query->whereRaw($filledSql.' < survey_configurations.target_unique');
        }

        $rows = $index->paginate($query, $request, ['name', 'starts_on'], 'name');
        $filled = SurveySubmission::query()
            ->whereIn('survey_configuration_id', $rows->getCollection()->pluck('id'))
            ->whereNull('invalidated_at')
            ->groupBy('survey_configuration_id')
            ->selectRaw('survey_configuration_id, count(distinct respondent_id) as filled')
            ->pluck('filled', 'survey_configuration_id');
        $rows->through(function (SurveyConfiguration $configuration) use ($filled, $now): array {
            $count = (int) ($filled[$configuration->id] ?? 0);
            $period = $this->periodKey($configuration, $now);

            return [
                'id' => (string) $configuration->id,
                'name' => $configuration->name,
                'territory' => $configuration->territory->name,
                'district' => $configuration->territory->parent?->name ?? '',
                'starts_on' => $configuration->starts_on->toDateString(),
                'ends_on' => $configuration->ends_on->toDateString(),
                'period' => $period,
                'filled' => $count,
                'target' => $configuration->target_unique,
                'match' => $count >= $configuration->target_unique ? 'sesuai' : 'belum',
                'survey_path' => $period === 'berlangsung' ? '/survei/'.$configuration->public_token : null,
            ];
        });
        $districts = Territory::query()
            ->whereIn('id', $units->pluck('parent_id')->filter()->unique()->all())
            ->where('kind', 'kecamatan')
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('master/Configurations', [
            'configurations' => $rows,
            'places' => $units->map(fn (Territory $territory) => [
                'id' => (string) $territory->id,
                'label' => $territory->name,
                'parent' => (string) ($territory->parent_id ?? ''),
            ]),
            'districts' => $districts->map(fn (Territory $territory) => [
                'id' => (string) $territory->id,
                'label' => $territory->name,
            ]),
            'scope_level' => BoardAudience::home($actor),
            'filters' => [
                'kecamatan' => $kecamatan > 0 ? (string) $kecamatan : '',
                'desa' => $desa > 0 ? (string) $desa : '',
                'periode' => $period,
                'kesesuaian' => $match,
            ],
            'canCreate' => $access->allows($actor, 'survey_configs.create'),
            'canUpdate' => $access->allows($actor, 'survey_configs.update'),
            'canDelete' => $access->allows($actor, 'survey_configs.delete'),
        ]);
    }

    public function create(Request $request, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'survey_configs.create'), 403);

        return $this->form($actor, null);
    }

    public function show(Request $request, SurveyConfiguration $configuration, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request);
        $configuration->load('territory');
        abort_unless($access->allows($actor, 'survey_configs.view', $configuration->territory), 403);

        return $this->form($actor, $configuration);
    }

    public function store(Request $request, ConfigurationWorkflow $workflow): RedirectResponse
    {
        $data = $this->validated($request);
        $territory = Territory::query()->findOrFail($data['territory_id']);
        $configuration = $workflow->save($this->actor($request), null, $territory, $data, (int) $data['service_id']);
        PanelToast::success('Konfigurasi disimpan. Halaman survei dapat diakses.');

        return redirect()->route('admin.configurations.show', $configuration);
    }

    public function update(Request $request, SurveyConfiguration $configuration, ConfigurationWorkflow $workflow): RedirectResponse
    {
        $data = $this->validated($request);
        $territory = Territory::query()->findOrFail($data['territory_id']);
        abort_unless($territory->id === $configuration->territory_id, 403);
        $workflow->save($this->actor($request), $configuration, $territory, $data, (int) $data['service_id']);
        PanelToast::success('Konfigurasi disimpan. Halaman survei dapat diakses.');

        return back();
    }

    public function qr(Request $request, SurveyConfiguration $configuration, EffectiveAccess $access): HttpResponse
    {
        $actor = $this->actor($request);
        $configuration->load('territory');
        abort_unless($access->allows($actor, 'survey_configs.view', $configuration->territory), 403);
        abort_unless($this->periodKey($configuration, now()) === 'berlangsung', 404);
        $renderer = new ImageRenderer(new RendererStyle(240, 2), new SvgImageBackEnd);
        $svg = (new Writer($renderer))->writeString(url('/survei/'.$configuration->public_token));

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function destroy(Request $request, SurveyConfiguration $configuration, EffectiveAccess $access): RedirectResponse
    {
        $actor = $this->actor($request);
        $configuration->load('territory');
        abort_unless($access->allows($actor, 'survey_configs.delete', $configuration->territory), 403);
        $configuration->delete();
        PanelToast::success('Konfigurasi dihapus dari daftar. Data tetap tersimpan.');

        return redirect()->route('admin.configurations.index');
    }

    public function submit(Request $request, SurveyConfiguration $configuration, ConfigurationWorkflow $workflow): RedirectResponse
    {
        $workflow->submit($this->actor($request), $configuration);
        PanelToast::success('Konfigurasi diajukan.');

        return back();
    }

    public function review(Request $request, SurveyConfiguration $configuration, ConfigurationWorkflow $workflow): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'revision'])],
            'review_note' => ['nullable', 'string', 'max:2000'],
        ]);
        $workflow->review($this->actor($request), $configuration, $data['decision'], $data['review_note'] ?? null);
        PanelToast::success($data['decision'] === 'approve' ? 'Konfigurasi disetujui.' : 'Konfigurasi diminta direvisi.');

        return back();
    }

    public function publish(Request $request, SurveyConfiguration $configuration, ConfigurationWorkflow $workflow): RedirectResponse
    {
        $workflow->publish($this->actor($request), $configuration);
        PanelToast::success('Konfigurasi dipublikasikan.');

        return back();
    }

    public function pause(Request $request, SurveyConfiguration $configuration, EffectiveAccess $access): RedirectResponse
    {
        $actor = $this->actor($request);
        $configuration->load('territory');
        abort_unless($access->allows($actor, 'survey_configs.pause', $configuration->territory), 403);

        if ($configuration->paused_at !== null) {
            PanelToast::info('Survei sudah dijeda.');

            return back();
        }

        $before = $configuration->paused_at;
        $configuration->forceFill(['paused_at' => now()])->save();
        app(OperationalAuditor::class)->record($actor, 'configuration.paused', $configuration->territory, 'survey_configuration', $configuration->id, [
            'before' => ['paused_at' => $before],
            'after' => ['paused_at' => $configuration->paused_at],
        ]);
        PanelToast::success('Survei dijeda. Tautan tetap ada dan jawaban baru tidak diterima.');

        return back();
    }

    public function resume(Request $request, SurveyConfiguration $configuration, EffectiveAccess $access): RedirectResponse
    {
        $actor = $this->actor($request);
        $configuration->load('territory');
        abort_unless($access->allows($actor, 'survey_configs.resume', $configuration->territory), 403);
        $before = $configuration->paused_at;
        $configuration->forceFill(['paused_at' => null])->save();
        app(OperationalAuditor::class)->record($actor, 'configuration.resumed', $configuration->territory, 'survey_configuration', $configuration->id, [
            'before' => ['paused_at' => $before],
            'after' => ['paused_at' => null],
        ]);
        PanelToast::success('Survei dilanjutkan.');

        return back();
    }

    public function publishResults(Request $request, SurveyConfiguration $configuration, EffectiveAccess $access): RedirectResponse
    {
        $actor = $this->actor($request);
        $configuration->load('territory');
        abort_unless($access->allows($actor, 'report_publications.publish', $configuration->territory), 403);
        app(OperationalAuditor::class)->record($actor, 'configuration.publish_results_blocked', $configuration->territory, 'survey_configuration', $configuration->id, [
            'before' => ['status' => $configuration->result_publication_status],
            'after' => ['status' => $configuration->result_publication_status],
        ]);
        PanelToast::info('Angka publik membaca pengiriman terhitung. Formulir ini tidak menerbitkan hasil.');

        return back();
    }

    private function form(User $actor, ?SurveyConfiguration $configuration): Response
    {
        $access = app(EffectiveAccess::class);
        $permission = $configuration === null ? 'survey_configs.create' : 'survey_configs.view';
        $ids = $access->territoryIds($actor, $permission);
        $territory = $configuration?->territory;

        return Inertia::render('master/ConfigurationForm', [
            'configuration' => $configuration === null ? null : $this->configurationPayload($configuration),
            'units' => Territory::query()->whereIn('id', $ids)->whereIn('kind', ['desa', 'kelurahan'])->orderBy('name')->get()
                ->map(fn (Territory $unit) => ['id' => (string) $unit->id, 'label' => $unit->name])->values(),
            'choices' => $this->choices($ids, $configuration),
            'surveyPath' => $configuration === null ? null : '/survei/'.$configuration->public_token,
            'availability' => $configuration === null ? null : $this->availability($configuration),
            'canCreate' => $access->allows($actor, 'survey_configs.create', $territory),
            'canUpdate' => $territory instanceof Territory && $access->allows($actor, 'survey_configs.update', $territory),
            'canDelete' => $territory instanceof Territory && $access->allows($actor, 'survey_configs.delete', $territory),
            'canPause' => $territory instanceof Territory && $access->allows($actor, 'survey_configs.pause', $territory),
            'canResume' => $territory instanceof Territory && $access->allows($actor, 'survey_configs.resume', $territory),
        ]);
    }

    private function periodKey(SurveyConfiguration $configuration, \DateTimeInterface $now): string
    {
        if ($now < $configuration->starts_at) {
            return 'belum';
        }

        if ($now >= $configuration->ends_exclusive_at) {
            return 'selesai';
        }

        return 'berlangsung';
    }

    /**
     * @return array<string, mixed>
     */
    private function configurationPayload(SurveyConfiguration $configuration): array
    {
        $configuration->loadMissing('services');

        return [
            'id' => (string) $configuration->id,
            'name' => $configuration->name,
            'code' => $configuration->code,
            'status' => $configuration->status,
            'result' => $configuration->result_publication_status,
            'territory_id' => (string) $configuration->territory_id,
            'starts_on' => $configuration->starts_on->toDateString(),
            'ends_on' => $configuration->ends_on->toDateString(),
            'target_unique' => (string) $configuration->target_unique,
            'sampling_method' => $configuration->sampling_method ?? '',
            'population_note' => $configuration->population_note ?? '',
            'review_note' => $configuration->review_note ?? '',
            'links' => $configuration->services->map(fn (SurveyConfigurationService $link) => [
                'service_id' => (string) $link->service_id,
                'standard_revision_id' => (string) $link->standard_revision_id,
            ])->values(),
        ];
    }

    /**
     * @param  list<int>  $territoryIds
     * @return list<array{id: string, territory_id: string, name: string, revisions: list<array{id: string, number: int}>}>
     */
    private function choices(array $territoryIds, ?SurveyConfiguration $configuration): array
    {
        $services = Service::query()
            ->whereIn('territory_id', $territoryIds)
            ->where('status', 'active')
            ->with(['revisions' => fn ($query) => $query->where('status', 'published')->orderByDesc('number')])
            ->orderBy('name')
            ->get()
            ->keyBy('id');

        if ($configuration !== null) {
            $configuration->loadMissing('services.service.revisions', 'services.standardRevision');

            foreach ($configuration->services as $link) {
                $service = $link->service;

                if (! $services->has($service->id)) {
                    $services->put($service->id, $service);
                }
            }
        }

        return $services->sortBy('name')->values()->map(function (Service $service) use ($configuration) {
            $revisions = $service->revisions
                ->where('status', 'published')
                ->sortByDesc('number')
                ->map(fn ($revision) => ['id' => (string) $revision->id, 'number' => $revision->number])
                ->values();

            if ($configuration !== null) {
                foreach ($configuration->services as $link) {
                    if ($link->service_id !== $service->id || $revisions->contains('id', (string) $link->standard_revision_id)) {
                        continue;
                    }

                    $revisions->prepend([
                        'id' => (string) $link->standard_revision_id,
                        'number' => $link->standardRevision->number,
                    ]);
                }
            }

            return [
                'id' => (string) $service->id,
                'territory_id' => (string) $service->territory_id,
                'name' => $service->name,
                'revisions' => $revisions->values()->all(),
            ];
        })->all();
    }

    private function availability(SurveyConfiguration $configuration): string
    {
        if ($configuration->paused_at !== null) {
            return 'paused';
        }

        $now = now();

        if ($now->lt($configuration->starts_at) || $now->gte($configuration->ends_exclusive_at)) {
            return 'closed';
        }

        return 'open';
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
            'name' => ['required', 'string', 'max:150'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date'],
            'target_unique' => ['required', 'integer', 'min:1'],
            'sampling_method' => ['nullable', 'string', 'max:150'],
            'population_note' => ['nullable', 'string', 'max:255'],
            'service_id' => ['required', 'integer'],
        ]);
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
