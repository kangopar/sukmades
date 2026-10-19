<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\AuditScope;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Audit\AuditObjectLink;
use App\Domain\Audit\AuditRedactor;
use App\Http\Controllers\Controller;
use App\Jobs\BuildAuditExport;
use App\Models\AccessAuditLog;
use App\Models\AuditExport;
use App\Models\OperationalAudit;
use App\Models\Territory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function access(Request $request, EffectiveAccess $access): Response|RedirectResponse
    {
        return $this->index($request, $access, 'access', 'access/Audits', 'logs');
    }

    public function operational(Request $request, EffectiveAccess $access): Response|RedirectResponse
    {
        return $this->index($request, $access, 'operational', 'master/OperationalAudits', 'audits');
    }

    public function accessShow(Request $request, EffectiveAccess $access, AuditObjectLink $links, AuditRedactor $redactor, AccessAuditLog $log): Response
    {
        return $this->show($request, $access, $links, $redactor, $log, 'akses');
    }

    public function operationalShow(Request $request, EffectiveAccess $access, AuditObjectLink $links, AuditRedactor $redactor, OperationalAudit $audit): Response
    {
        return $this->show($request, $access, $links, $redactor, $audit, 'operasional');
    }

    public function accessExport(Request $request, EffectiveAccess $access, AccessAuditor $auditor): StreamedResponse|RedirectResponse|JsonResponse
    {
        return $this->export($request, $access, $auditor, 'access');
    }

    public function operationalExport(Request $request, EffectiveAccess $access, AccessAuditor $auditor): StreamedResponse|RedirectResponse|JsonResponse
    {
        return $this->export($request, $access, $auditor, 'operational');
    }

    public function download(Request $request, EffectiveAccess $access, AccessAuditor $auditor, AuditExport $auditExport): StreamedResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'audits.export'), 403);
        abort_unless((int) $auditExport->requested_by === (int) $actor->id, 403);
        abort_unless($auditExport->status === 'ready' && is_string($auditExport->path), 404);
        abort_unless($auditExport->expires_at === null || $auditExport->expires_at->isFuture(), 404);
        abort_unless(! str_contains($auditExport->path, '..') && str_starts_with($auditExport->path, 'audit-exports/'.$auditExport->id.'/'), 404);
        abort_unless(Storage::disk('local')->exists($auditExport->path), 404);

        $auditor->record($actor, 'audit.downloaded', null, 'audits.export', null, [
            'export_id' => $auditExport->id,
            'kind' => $auditExport->kind,
        ]);

        return Storage::disk('local')->download($auditExport->path, 'jejak-'.$auditExport->id.'.csv');
    }

    private function index(Request $request, EffectiveAccess $access, string $kind, string $page, string $prop): Response|RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'audits.view'), 403);
        if ($this->sensitive($request->string('q')->toString())) {
            return redirect($kind === 'operational' ? '/admin/audit-operasional' : '/admin/riwayat-akses');
        }

        $query = $this->scoped($kind, $access, $actor);
        $this->filters($request, $access, $actor, $query);
        $size = in_array((int) $request->input('ukuran'), [15, 50, 100], true) ? (int) $request->input('ukuran') : 15;
        $rows = $query->with(['actor:id,name', 'territory:id,name'])->orderByDesc('id')
            ->paginate($size, ['*'], 'halaman')->withQueryString()
            ->through(fn (Model $row) => $this->row($row));

        return Inertia::render($page, [
            $prop => $rows,
            'filters' => $this->filterState($request),
            'modules' => $this->modules(),
            'results' => [
                ['id' => 'berhasil', 'label' => 'Berhasil'],
                ['id' => 'gagal', 'label' => 'Gagal'],
                ['id' => 'ditolak', 'label' => 'Ditolak'],
            ],
            'actors' => $this->actors($kind, $access, $actor),
            'units' => $this->units($access, $actor),
            'canExport' => $access->allows($actor, 'audits.export'),
            'loadError' => null,
        ]);
    }

    private function show(Request $request, EffectiveAccess $access, AuditObjectLink $links, AuditRedactor $redactor, Model $row, string $kind): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'audits.view'), 403);
        $visible = $this->scoped($kind === 'operasional' ? 'operational' : 'access', $access, $actor)->whereKey($row->getKey())->exists();
        abort_unless($visible, 404);
        $row->load(['actor:id,name', 'territory:id,name']);
        $context = $redactor->clean(is_array($row->getAttribute('context')) ? $row->getAttribute('context') : []);
        $territory = $row->getRelation('territory');

        return Inertia::render('access/AuditShow', [
            'entry' => [
                'id' => (string) $row->getKey(),
                'kind' => $kind,
                'at' => $row->getAttribute('created_at')?->timezone('Asia/Jakarta')->format('Y-m-d H:i') ?? '',
                'actor' => $row->getRelation('actor')?->name ?? 'Sistem',
                'module' => (string) ($row->getAttribute('module') ?? ''),
                'action' => (string) $row->getAttribute('action'),
                'result' => (string) ($row->getAttribute('result') ?? ''),
                'territory' => $territory instanceof Territory ? $territory->name : 'Global',
                'correlation' => (string) ($row->getAttribute('correlation_id') ?? ''),
                'href' => $links->href(
                    $row->getAttribute('subject_type'),
                    $row->getAttribute('subject_id') !== null ? (int) $row->getAttribute('subject_id') : null,
                    $territory instanceof Territory ? $territory : null,
                    $actor,
                    $access,
                ),
                'before' => $this->pairs($context['before'] ?? []),
                'after' => $this->pairs($context['after'] ?? []),
            ],
        ]);
    }

    private function export(Request $request, EffectiveAccess $access, AccessAuditor $auditor, string $kind): StreamedResponse|RedirectResponse|JsonResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'audits.export'), 403);
        $data = $request->validate([
            'dari' => ['required', 'date_format:Y-m-d'],
            'sampai' => ['required', 'date_format:Y-m-d'],
        ]);
        $from = Carbon::parse($data['dari'], 'Asia/Jakarta')->startOfDay()->utc();
        $until = Carbon::parse($data['sampai'], 'Asia/Jakarta')->addDay()->startOfDay()->utc();
        if ($until->lessThanOrEqualTo($from) || $from->diffInDays($until) > 31) {
            throw ValidationException::withMessages([
                'sampai' => 'Rentang ekspor paling lama 31 hari.',
            ]);
        }

        $ids = $access->territoryIds($actor, 'audits.view');
        $global = $access->allows($actor, 'audits.global.view');
        $filters = [
            'territory_ids' => $ids,
            'global' => $global,
            'actor' => $request->string('aktor')->toString(),
            'module' => $request->string('modul')->toString(),
            'action' => $request->string('aktivitas')->toString(),
            'result' => $request->string('hasil')->toString(),
            'territory' => $request->string('wilayah')->toString(),
            'from' => $from->toDateTimeString(),
            'until' => $until->toDateTimeString(),
        ];
        if ($filters['territory'] !== '' && ! in_array((int) $filters['territory'], $ids, true)) {
            abort(403);
        }

        $query = $this->scoped($kind, $access, $actor);
        $this->applyStored($query, $filters);
        $count = (clone $query)->count();
        $export = AuditExport::query()->create([
            'requested_by' => $actor->id,
            'kind' => $kind,
            'status' => 'queued',
            'filters' => $filters,
            'expires_at' => now()->addDays(7),
        ]);
        $auditor->record($actor, 'audit.exported', null, 'audits.export', null, [
            'export_id' => $export->id,
            'kind' => $kind,
            'rows' => $count,
        ]);

        if ($count > 200) {
            BuildAuditExport::dispatch($export->id);

            return response()->json(['message' => 'Ekspor besar sedang disusun.'], 202);
        }

        BuildAuditExport::dispatchSync($export->id);
        $export->refresh();

        return $this->download($request, $access, $auditor, $export);
    }

    /**
     * @return Builder<Model>
     */
    private function scoped(string $kind, EffectiveAccess $access, User $actor): Builder
    {
        $query = $kind === 'operational' ? OperationalAudit::query() : AccessAuditLog::query();
        AuditScope::constrain($query, $access, $actor);

        return $query;
    }

    /**
     * @param  Builder<Model>  $query
     */
    private function filters(Request $request, EffectiveAccess $access, User $actor, Builder $query): void
    {
        $ids = $access->territoryIds($actor, 'audits.view');
        $territory = $request->string('wilayah')->toString();
        if ($territory !== '' && ! in_array((int) $territory, $ids, true)) {
            abort(403);
        }
        $this->applyStored($query, [
            'actor' => $request->string('aktor')->toString(),
            'module' => $request->string('modul')->toString(),
            'action' => $request->string('aktivitas')->toString(),
            'result' => $request->string('hasil')->toString(),
            'territory' => $territory,
            'from' => $this->bound($request->string('dari')->toString(), false),
            'until' => $this->bound($request->string('sampai')->toString(), true),
        ]);
        $term = trim($request->string('q')->toString());
        if ($term !== '') {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where('action', 'like', $like);
        }
    }

    /**
     * @param  Builder<Model>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyStored(Builder $query, array $filters): void
    {
        if (($filters['actor'] ?? '') !== '') {
            $query->where('actor_id', (int) $filters['actor']);
        }
        if (($filters['module'] ?? '') !== '') {
            $query->where('module', (string) $filters['module']);
        }
        if (($filters['action'] ?? '') !== '') {
            $query->where('action', (string) $filters['action']);
        }
        if (($filters['result'] ?? '') !== '') {
            $query->where('result', (string) $filters['result']);
        }
        if (($filters['territory'] ?? '') !== '') {
            $query->where('territory_id', (int) $filters['territory']);
        }
        if (($filters['from'] ?? '') !== '') {
            $query->where('created_at', '>=', $filters['from']);
        }
        if (($filters['until'] ?? '') !== '') {
            $query->where('created_at', '<', $filters['until']);
        }
    }

    private function bound(string $day, bool $exclusiveEnd): string
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $day) !== 1) {
            return '';
        }
        $moment = Carbon::parse($day, 'Asia/Jakarta')->startOfDay();
        if ($exclusiveEnd) {
            $moment = $moment->addDay();
        }

        return $moment->utc()->toDateTimeString();
    }

    /**
     * @return array<string, string>
     */
    private function filterState(Request $request): array
    {
        return [
            'q' => trim($request->string('q')->toString()),
            'actor' => $request->string('aktor')->toString(),
            'module' => $request->string('modul')->toString(),
            'action' => $request->string('aktivitas')->toString(),
            'result' => $request->string('hasil')->toString(),
            'territory' => $request->string('wilayah')->toString(),
            'from' => $request->string('dari')->toString(),
            'until' => $request->string('sampai')->toString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function row(Model $row): array
    {
        return [
            'id' => (string) $row->getKey(),
            'action' => (string) $row->getAttribute('action'),
            'permission' => (string) ($row->getAttribute('permission') ?? ''),
            'module' => (string) ($row->getAttribute('module') ?? ''),
            'result' => (string) ($row->getAttribute('result') ?? ''),
            'actor' => $row->getRelation('actor')?->name ?? 'Sistem',
            'territory' => $row->getRelation('territory')?->name ?? 'Global',
            'correlation' => (string) ($row->getAttribute('correlation_id') ?? ''),
            'created_at' => $row->getAttribute('created_at')?->timezone('Asia/Jakarta')->format('Y-m-d H:i') ?? '',
        ];
    }

    /**
     * @return list<array{id: string, label: string}>
     */
    private function actors(string $kind, EffectiveAccess $access, User $actor): array
    {
        $ids = $this->scoped($kind, $access, $actor)->whereNotNull('actor_id')->distinct()->limit(100)->pluck('actor_id');

        return User::query()->whereIn('id', $ids)->orderBy('name')->get(['id', 'name'])
            ->map(fn (User $user) => ['id' => (string) $user->id, 'label' => $user->name])->all();
    }

    /**
     * @return list<array{id: string, label: string}>
     */
    private function units(EffectiveAccess $access, User $actor): array
    {
        $ids = $access->territoryIds($actor, 'audits.view');

        return Territory::query()->whereIn('id', $ids === [] ? [0] : $ids)->orderBy('name')->get(['id', 'name'])
            ->map(fn (Territory $territory) => ['id' => (string) $territory->id, 'label' => $territory->name])->all();
    }

    /**
     * @return list<array{id: string, label: string}>
     */
    private function modules(): array
    {
        return [
            ['id' => 'auth', 'label' => 'Autentikasi'],
            ['id' => 'akses', 'label' => 'Akses'],
            ['id' => 'identitas', 'label' => 'Identitas'],
            ['id' => 'ekspor', 'label' => 'Ekspor'],
            ['id' => 'tindak_lanjut', 'label' => 'Tindak lanjut'],
            ['id' => 'masukan', 'label' => 'Masukan'],
            ['id' => 'instrumen', 'label' => 'Instrumen'],
            ['id' => 'konfigurasi', 'label' => 'Konfigurasi'],
            ['id' => 'standar', 'label' => 'Standar'],
            ['id' => 'layanan', 'label' => 'Layanan'],
            ['id' => 'tinjauan', 'label' => 'Tinjauan'],
        ];
    }

    /**
     * @param  array<mixed>  $pairs
     * @return list<array{field: string, value: string}>
     */
    private function pairs(mixed $pairs): array
    {
        if (! is_array($pairs)) {
            return [];
        }
        $rows = [];
        foreach ($pairs as $field => $value) {
            if (! is_string($field) || is_array($value)) {
                continue;
            }
            $rows[] = ['field' => $field, 'value' => (string) $value];
        }

        return $rows;
    }

    private function sensitive(string $term): bool
    {
        return preg_match('/^\d{16}$/', $term) === 1 || preg_match('/^(\+62|0)\d{8,15}$/', $term) === 1;
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
