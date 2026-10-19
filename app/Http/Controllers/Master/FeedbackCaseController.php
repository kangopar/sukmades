<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Feedback\FeedbackCatalog;
use App\Domain\Feedback\FeedbackText;
use App\Domain\Identity\NikVault;
use App\Domain\Master\OperationalAuditor;
use App\Http\Controllers\Controller;
use App\Models\AccessAssignment;
use App\Models\FeedbackCase;
use App\Models\FollowUp;
use App\Models\InstrumentQuestion;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class FeedbackCaseController extends Controller
{
    public function comments(Request $request, EffectiveAccess $access): Response|RedirectResponse
    {
        return $this->index($request, $access, 'comment');
    }

    public function reasons(Request $request, EffectiveAccess $access): Response|RedirectResponse
    {
        return $this->index($request, $access, 'low_score');
    }

    public function showComment(Request $request, EffectiveAccess $access, FeedbackCase $case): Response
    {
        return $this->show($request, $access, $case, 'comment');
    }

    public function showReason(Request $request, EffectiveAccess $access, FeedbackCase $case): Response
    {
        return $this->show($request, $access, $case, 'low_score');
    }

    public function updateComment(Request $request, EffectiveAccess $access, OperationalAuditor $auditor, FeedbackCase $case): RedirectResponse
    {
        return $this->update($request, $access, $auditor, $case, 'comment');
    }

    public function updateReason(Request $request, EffectiveAccess $access, OperationalAuditor $auditor, FeedbackCase $case): RedirectResponse
    {
        return $this->update($request, $access, $auditor, $case, 'low_score');
    }

    public function bulkComments(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        return $this->bulk($request, $access, $auditor, 'comment');
    }

    public function bulkReasons(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        return $this->bulk($request, $access, $auditor, 'low_score');
    }

    private function index(Request $request, EffectiveAccess $access, string $kind): Response|RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'feedback.view'), 403);

        if ($this->sensitiveTerm($request->string('q')->toString())) {
            return redirect($this->path($kind));
        }

        $ids = $access->territoryIds($actor, 'feedback.view');
        $filters = $this->filters($request);
        if ($filters['territory'] !== '' && ! in_array((int) $filters['territory'], $ids, true)) {
            abort(403);
        }
        $query = $this->cases($kind, $ids, $filters);
        $chart = $this->chart(clone $query);
        $perPage = in_array((int) $request->input('ukuran'), [15, 50, 100], true) ? (int) $request->input('ukuran') : 15;
        $rows = $query
            ->with([
                'territory:id,name',
                'question:id,prompt',
                'submission:id,comment,submitted_at',
                'answer:id,reason',
            ])
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'halaman')
            ->withQueryString()
            ->through(fn (FeedbackCase $case) => $this->row($case));

        return Inertia::render('master/FeedbackCases', [
            'title' => $this->title($kind),
            'path' => $this->path($kind),
            'cases' => $rows,
            'chart' => $chart,
            'filters' => $filters,
            'statuses' => $this->options(FeedbackCatalog::statuses()),
            'categories' => $this->options(FeedbackCatalog::categories()),
            'priorities' => $this->options(FeedbackCatalog::priorities()),
            'territories' => Territory::query()->whereIn('id', $ids)->orderBy('name')->get(['id', 'name'])
                ->map(fn (Territory $territory) => ['id' => (string) $territory->id, 'label' => $territory->name])
                ->all(),
            'questions' => $this->questions($kind, $ids),
            'canTriage' => $access->allows($actor, 'feedback.triage'),
            'canAssign' => $access->allows($actor, 'feedback.assign'),
            'assignees' => $access->allows($actor, 'feedback.assign') ? $this->scopeAssignees($ids) : [],
            'loadError' => null,
        ]);
    }

    private function show(Request $request, EffectiveAccess $access, FeedbackCase $case, string $kind): Response
    {
        $actor = $this->actor($request);
        abort_unless($case->kind === $kind, 404);
        abort_unless($access->allows($actor, 'feedback.view', $case->territory), 403);

        $case->load([
            'territory:id,name',
            'service:id,name',
            'configuration:id,name,code',
            'version:id,number',
            'question:id,prompt',
            'submission:id,comment,submitted_at,receipt,respondent_id',
            'answer:id,reason',
            'assignee:id,name',
            'followUp:id,title',
        ]);

        return Inertia::render('master/FeedbackCase', [
            'title' => $this->title($kind),
            'path' => $this->path($kind),
            'item' => $this->detail($actor, $access, $case),
            'statuses' => $this->options(FeedbackCatalog::statuses()),
            'categories' => $this->options(FeedbackCatalog::categories()),
            'priorities' => $this->options(FeedbackCatalog::priorities()),
            'followUps' => FollowUp::query()->where('territory_id', $case->territory_id)->orderBy('title')->get(['id', 'title'])
                ->map(fn (FollowUp $followUp) => ['id' => (string) $followUp->id, 'label' => $followUp->title])
                ->all(),
            'assignees' => $access->allows($actor, 'feedback.assign', $case->territory) ? $this->assignees($case->territory) : [],
            'canTriage' => $access->allows($actor, 'feedback.triage', $case->territory),
            'canAssign' => $access->allows($actor, 'feedback.assign', $case->territory),
        ]);
    }

    private function update(
        Request $request,
        EffectiveAccess $access,
        OperationalAuditor $auditor,
        FeedbackCase $case,
        string $kind,
    ): RedirectResponse {
        $actor = $this->actor($request);
        abort_unless($case->kind === $kind, 404);
        abort_unless($access->allows($actor, 'feedback.triage', $case->territory), 403);

        $data = $this->validatedHandling($request);
        if (array_key_exists('assignee_id', $request->all()) && $request->input('assignee_id') !== null && $request->input('assignee_id') !== '') {
            abort_unless($access->allows($actor, 'feedback.assign', $case->territory), 403);
        }

        $this->applyHandling($case, $data);
        $case->save();
        $auditor->record($actor, 'feedback.updated', $case->territory, 'feedback_case', $case->id, [
            'status' => $case->status,
            'category' => $case->category,
            'priority' => $case->priority,
            'assignee_id' => $case->assignee_id,
            'follow_up_id' => $case->follow_up_id,
        ]);
        PanelToast::success('Penanganan case disimpan.');

        return back();
    }

    private function bulk(Request $request, EffectiveAccess $access, OperationalAuditor $auditor, string $kind): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'feedback.triage') || $access->allows($actor, 'feedback.assign'), 403);

        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:'.FeedbackCase::BULK_LIMIT],
            'ids.*' => ['integer'],
            'action' => ['required', 'in:triage,close,archive,assign'],
            'category' => ['nullable', 'in:pelayanan,prosedur,petugas,sarana,lain'],
            'priority' => ['nullable', 'in:rendah,biasa,tinggi'],
            'assignee_id' => ['nullable', 'integer'],
        ], [
            'ids.max' => 'Pilih paling banyak 25 case.',
        ]);

        if ($data['action'] === 'assign') {
            abort_unless($access->allows($actor, 'feedback.assign'), 403);
        } else {
            abort_unless($access->allows($actor, 'feedback.triage'), 403);
        }

        $ids = array_values(array_unique(array_map('intval', $data['ids'])));

        DB::transaction(function () use ($ids, $data, $kind, $access, $actor, $auditor): void {
            $rows = FeedbackCase::query()->with('territory')->whereIn('id', $ids)->lockForUpdate()->get();

            if ($rows->count() !== count($ids) || $rows->contains(fn (FeedbackCase $case) => $case->kind !== $kind)) {
                throw ValidationException::withMessages([
                    'ids' => (count($ids) - $rows->where('kind', $kind)->count()).' case ditolak. Tidak ada yang diubah.',
                ]);
            }

            $outside = 0;
            foreach ($rows as $case) {
                $permission = $data['action'] === 'assign' ? 'feedback.assign' : 'feedback.triage';
                if (! $access->allows($actor, $permission, $case->territory)) {
                    $outside++;
                }
            }
            if ($outside > 0) {
                throw ValidationException::withMessages([
                    'ids' => $outside.' case berada di luar cakupan. Tidak ada yang diubah.',
                ]);
            }

            if ($data['action'] === 'assign') {
                $assignee = User::query()->find($data['assignee_id'] ?? 0);
                foreach ($rows as $case) {
                    if (! $assignee instanceof User || ! $this->picCovers($assignee, $case->territory)) {
                        throw ValidationException::withMessages([
                            'assignee_id' => 'Petugas berada di luar cakupan. Tidak ada yang diubah.',
                        ]);
                    }
                }
            }

            foreach ($rows as $case) {
                if ($data['action'] === 'triage') {
                    $case->category = $data['category'] ?? $case->category;
                    $case->priority = $data['priority'] ?? $case->priority;
                    if ($case->status === 'new') {
                        $case->status = 'triaged';
                        $case->triaged_at = now();
                    }
                } elseif ($data['action'] === 'close') {
                    $case->status = 'closed';
                    $case->closed_at ??= now();
                } elseif ($data['action'] === 'archive') {
                    $case->status = 'archived';
                    $case->archived_at ??= now();
                } else {
                    $case->assignee_id = (int) $data['assignee_id'];
                    if ($case->status === 'new') {
                        $case->status = 'triaged';
                        $case->triaged_at = now();
                    }
                }
                $case->save();
                $auditor->record($actor, 'feedback.bulk', $case->territory, 'feedback_case', $case->id, [
                    'action' => $data['action'],
                    'status' => $case->status,
                ]);
            }
        });

        PanelToast::success(count($ids).' case diperbarui.');

        return back();
    }

    /**
     * @param  list<int>  $ids
     * @param  array{q: string, status: string, category: string, priority: string, territory: string, from: string, until: string, question: string, source: string}  $filters
     * @return Builder<FeedbackCase>
     */
    private function cases(string $kind, array $ids, array $filters): Builder
    {
        $query = FeedbackCase::query()->where('kind', $kind)->whereIn('territory_id', $ids === [] ? [0] : $ids);

        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }
        if ($filters['category'] !== '') {
            $query->where('category', $filters['category']);
        }
        if ($filters['priority'] !== '') {
            $query->where('priority', $filters['priority']);
        }
        if ($filters['territory'] !== '' && in_array((int) $filters['territory'], $ids, true)) {
            $query->where('territory_id', (int) $filters['territory']);
        }
        if ($filters['question'] !== '') {
            $query->where('instrument_question_id', (int) $filters['question']);
        }
        if ($filters['source'] === 'dibatalkan') {
            $query->whereNotNull('source_invalidated_at');
        } elseif ($filters['source'] === 'aktif') {
            $query->whereNull('source_invalidated_at');
        }
        if ($filters['from'] !== '') {
            $start = $this->day($filters['from']);
            $query->whereHas('submission', fn (Builder $submission) => $submission->where('submitted_at', '>=', $start));
        }
        if ($filters['until'] !== '') {
            $end = $this->day($filters['until'])->addDay();
            $query->whereHas('submission', fn (Builder $submission) => $submission->where('submitted_at', '<', $end));
        }
        if ($filters['q'] !== '') {
            $like = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where(function (Builder $inner) use ($like): void {
                $inner->whereHas('submission', fn (Builder $submission) => $submission->where('comment', 'like', $like))
                    ->orWhereHas('answer', fn (Builder $answer) => $answer->where('reason', 'like', $like));
            });
        }

        return $query;
    }

    /**
     * @param  Builder<FeedbackCase>  $query
     * @return array{status: list<array{label: string, total: int}>, category: list<array{label: string, total: int}>}
     */
    private function chart(Builder $query): array
    {
        $statusCounts = (clone $query)->reorder()->select('status')->selectRaw('count(*) as total')->groupBy('status')->pluck('total', 'status');
        $categoryCounts = (clone $query)->reorder()
            ->selectRaw("coalesce(category, '') as bucket")
            ->selectRaw('count(*) as total')
            ->groupByRaw("coalesce(category, '')")
            ->pluck('total', 'bucket');

        $status = [];
        foreach (FeedbackCatalog::statuses() as $code => $label) {
            $status[] = ['label' => $label, 'total' => (int) ($statusCounts[$code] ?? 0)];
        }

        $category = [['label' => 'Belum dikategorikan', 'total' => (int) ($categoryCounts[''] ?? 0)]];
        foreach (FeedbackCatalog::categories() as $code => $label) {
            $category[] = ['label' => $label, 'total' => (int) ($categoryCounts[$code] ?? 0)];
        }

        return ['status' => $status, 'category' => $category];
    }

    /**
     * @return array<string, mixed>
     */
    private function row(FeedbackCase $case): array
    {
        $source = $case->kind === 'comment' ? $case->submission?->comment : $case->answer?->reason;

        return [
            'id' => (string) $case->id,
            'status' => FeedbackCatalog::status($case->status),
            'category' => FeedbackCatalog::category($case->category),
            'priority' => FeedbackCatalog::priority($case->priority),
            'territory' => $case->territory?->name ?? '',
            'question' => $case->question ? FeedbackText::visible($case->question->prompt, 80) : 'Komentar',
            'excerpt' => FeedbackText::visible($source, 140),
            'source_invalidated' => $case->source_invalidated_at !== null,
            'submitted_at' => $case->submission?->submitted_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i') ?? '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function detail(User $actor, EffectiveAccess $access, FeedbackCase $case): array
    {
        $source = $case->kind === 'comment' ? $case->submission?->comment : $case->answer?->reason;

        return [
            'id' => (string) $case->id,
            'status' => $case->status,
            'status_label' => FeedbackCatalog::status($case->status),
            'category' => $case->category ?? '',
            'category_label' => FeedbackCatalog::category($case->category),
            'priority' => $case->priority,
            'priority_label' => FeedbackCatalog::priority($case->priority),
            'territory' => $case->territory?->name ?? '',
            'service' => $case->service?->name ?? '',
            'configuration' => $case->configuration?->name ?? '',
            'family' => $case->instrument_family ?? '',
            'version' => $case->version ? (string) $case->version->number : '',
            'question' => $case->question ? FeedbackText::visible($case->question->prompt) : 'Komentar',
            'text' => FeedbackText::visible($source),
            'receipt' => $case->submission?->receipt ?? '',
            'submitted_at' => $case->submission?->submitted_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i') ?? '',
            'source_invalidated' => $case->source_invalidated_at !== null,
            'note' => FeedbackText::visible($case->handled_note),
            'assignee_id' => $case->assignee_id ? (string) $case->assignee_id : '',
            'assignee' => $case->assignee?->name ?? '',
            'follow_up_id' => $case->follow_up_id ? (string) $case->follow_up_id : '',
            'follow_up' => $case->followUp?->title ?? '',
            'identity' => $this->identity($actor, $access, $case),
        ];
    }

    private function identity(User $actor, EffectiveAccess $access, FeedbackCase $case): string
    {
        if (! $access->allows($actor, 'respondents.identity.view', $case->territory)) {
            return 'Tersensor';
        }

        $respondentId = $case->submission?->respondent_id;
        if ($respondentId === null) {
            return 'Tersensor';
        }

        $cipher = DB::table('respondent_profiles')->where('respondent_id', $respondentId)->value('full_name_ciphertext');
        if (! is_string($cipher) || $cipher === '') {
            return 'Tersensor';
        }

        try {
            $name = FeedbackText::visible(NikVault::fromConfig()->decrypt($cipher));
        } catch (\Throwable) {
            return 'Tersensor';
        }

        if ($name === '') {
            return 'Tersensor';
        }

        app(AccessAuditor::class)->record($actor, 'identity.viewed', null, 'respondents.identity.view', $case->territory, [
            'respondent_id' => $respondentId,
        ]);

        return $name;
    }

    /**
     * @return array{status: string, category: ?string, priority: string, note: ?string, assignee_id: ?int, follow_up_id: ?int}
     */
    private function validatedHandling(Request $request): array
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,triaged,linked,closed,archived'],
            'category' => ['nullable', 'in:pelayanan,prosedur,petugas,sarana,lain'],
            'priority' => ['required', 'in:rendah,biasa,tinggi'],
            'note' => ['nullable', 'string', 'max:2000'],
            'assignee_id' => ['nullable', 'integer'],
            'follow_up_id' => ['nullable', 'integer'],
        ]);

        return [
            'status' => $data['status'],
            'category' => $data['category'] ?? null,
            'priority' => $data['priority'],
            'note' => FeedbackText::note($data['note'] ?? null),
            'assignee_id' => isset($data['assignee_id']) ? (int) $data['assignee_id'] : null,
            'follow_up_id' => isset($data['follow_up_id']) ? (int) $data['follow_up_id'] : null,
        ];
    }

    /**
     * @param  array{status: string, category: ?string, priority: string, note: ?string, assignee_id: ?int, follow_up_id: ?int}  $data
     */
    private function applyHandling(FeedbackCase $case, array $data): void
    {
        if ($data['follow_up_id'] !== null) {
            $followUp = FollowUp::query()->find($data['follow_up_id']);
            if (! $followUp instanceof FollowUp || (int) $followUp->territory_id !== (int) $case->territory_id) {
                throw ValidationException::withMessages([
                    'follow_up_id' => 'Tindak lanjut berada di luar unit layanan case ini.',
                ]);
            }
            $case->follow_up_id = $followUp->id;
        } else {
            $case->follow_up_id = null;
        }

        if ($data['assignee_id'] !== null) {
            $assignee = User::query()->find($data['assignee_id']);
            if (! $assignee instanceof User || ! $this->picCovers($assignee, $case->territory)) {
                throw ValidationException::withMessages([
                    'assignee_id' => 'Petugas berada di luar cakupan unit layanan.',
                ]);
            }
            $case->assignee_id = $assignee->id;
        }

        $case->category = $data['category'];
        $case->priority = $data['priority'];
        $case->handled_note = $data['note'];
        $case->status = $data['follow_up_id'] !== null && ! in_array($data['status'], ['closed', 'archived'], true)
            ? 'linked'
            : $data['status'];

        if (in_array($case->status, ['triaged', 'linked', 'closed', 'archived'], true)) {
            $case->triaged_at ??= now();
        }
        if ($case->status === 'closed') {
            $case->closed_at ??= now();
        }
        if ($case->status === 'archived') {
            $case->archived_at ??= now();
        }
    }

    private function picCovers(User $candidate, Territory $unit): bool
    {
        if ($candidate->disabled_at !== null) {
            return false;
        }

        $assignments = AccessAssignment::query()
            ->where('user_id', $candidate->id)
            ->where('is_active', true)
            ->with('territory')
            ->get();

        foreach ($assignments as $assignment) {
            if ($assignment->territory->covers($unit)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<array{id: string, label: string}>
     */
    private function assignees(Territory $unit): array
    {
        $ancestorIds = [];
        $cursor = $unit;
        while ($cursor instanceof Territory) {
            $ancestorIds[] = $cursor->id;
            $cursor = $cursor->parent;
        }

        $userIds = AccessAssignment::query()
            ->where('is_active', true)
            ->whereIn('territory_id', $ancestorIds)
            ->pluck('user_id');

        return User::query()
            ->whereNull('disabled_at')
            ->whereIn('id', $userIds)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (User $user) => ['id' => (string) $user->id, 'label' => $user->name])
            ->all();
    }

    /**
     * @param  list<int>  $ids
     * @return list<array{id: string, label: string}>
     */
    private function scopeAssignees(array $ids): array
    {
        $userIds = AccessAssignment::query()
            ->where('is_active', true)
            ->whereIn('territory_id', $ids === [] ? [0] : $ids)
            ->pluck('user_id');

        return User::query()
            ->whereNull('disabled_at')
            ->whereIn('id', $userIds)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (User $user) => ['id' => (string) $user->id, 'label' => $user->name])
            ->all();
    }

    /**
     * @param  list<int>  $ids
     * @return list<array{id: string, label: string}>
     */
    private function questions(string $kind, array $ids): array
    {
        $questionIds = FeedbackCase::query()
            ->where('kind', $kind)
            ->whereIn('territory_id', $ids === [] ? [0] : $ids)
            ->whereNotNull('instrument_question_id')
            ->distinct()
            ->pluck('instrument_question_id');

        return InstrumentQuestion::query()
            ->whereIn('id', $questionIds)
            ->orderBy('id')
            ->limit(200)
            ->get(['id', 'prompt'])
            ->map(fn (InstrumentQuestion $question) => [
                'id' => (string) $question->id,
                'label' => FeedbackText::visible($question->prompt, 80),
            ])
            ->all();
    }

    /**
     * @param  array<string, string>  $map
     * @return list<array{id: string, label: string}>
     */
    private function options(array $map): array
    {
        $options = [];
        foreach ($map as $id => $label) {
            $options[] = ['id' => $id, 'label' => $label];
        }

        return $options;
    }

    /**
     * @return array{q: string, status: string, category: string, priority: string, territory: string, from: string, until: string, question: string, source: string}
     */
    private function filters(Request $request): array
    {
        return [
            'q' => $this->sensitiveTerm($request->string('q')->toString()) ? '' : trim($request->string('q')->toString()),
            'status' => $request->string('status')->toString(),
            'category' => $request->string('kategori')->toString(),
            'priority' => $request->string('prioritas')->toString(),
            'territory' => $request->string('wilayah')->toString(),
            'from' => $request->string('dari')->toString(),
            'until' => $request->string('sampai')->toString(),
            'question' => $request->string('pertanyaan')->toString(),
            'source' => $request->string('sumber')->toString(),
        ];
    }

    private function day(string $value): Carbon
    {
        $day = Carbon::createFromFormat('Y-m-d', $value, 'Asia/Jakarta');
        if ($day === false) {
            throw ValidationException::withMessages(['dari' => 'Periode tidak sah.']);
        }

        return $day->startOfDay()->utc();
    }

    private function sensitiveTerm(string $term): bool
    {
        return preg_match('/^\d{16}$/', $term) === 1 || preg_match('/^(\+62|0)\d{8,15}$/', $term) === 1;
    }

    private function path(string $kind): string
    {
        return $kind === 'comment' ? '/admin/kritik-saran' : '/admin/alasan-nilai-rendah';
    }

    private function title(string $kind): string
    {
        return $kind === 'comment' ? 'Kritik dan Saran' : 'Alasan Nilai Rendah';
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
