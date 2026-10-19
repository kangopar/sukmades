<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Feedback\FeedbackText;
use App\Domain\FollowUp\FollowUpCatalog;
use App\Domain\FollowUp\FollowUpWorkflow;
use App\Domain\Master\OperationalAuditor;
use App\Http\Controllers\Controller;
use App\Models\AccessAssignment;
use App\Models\FeedbackCase;
use App\Models\FollowUp;
use App\Models\FollowUpEvent;
use App\Models\FollowUpFile;
use App\Models\InternalNotification;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FollowUpController extends Controller
{
    public function index(Request $request, EffectiveAccess $access): Response|RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'followups.view'), 403);
        if ($this->sensitive($request->string('q')->toString())) {
            return redirect('/admin/tindak-lanjut');
        }

        $ids = $access->territoryIds($actor, 'followups.view');
        $filters = $this->filters($request);
        if ($filters['territory'] !== '' && ! in_array((int) $filters['territory'], $ids, true)) {
            abort(403);
        }

        $query = $this->tasks($ids, $filters);
        $chart = $this->chart(clone $query);
        $perPage = in_array((int) $request->input('ukuran'), [15, 50, 100], true) ? (int) $request->input('ukuran') : 15;
        $rows = $query->with(['territory:id,name', 'assignee:id,name'])->orderByDesc('id')
            ->paginate($perPage, ['*'], 'halaman')->withQueryString()
            ->through(fn (FollowUp $followUp) => $this->row($followUp));

        return Inertia::render('master/FollowUps', [
            'followUps' => $rows,
            'chart' => $chart,
            'filters' => $filters,
            'units' => $this->unitOptions($ids),
            'statuses' => $this->options(FollowUpCatalog::statuses()),
            'priorities' => $this->options(['rendah' => 'Rendah', 'biasa' => 'Biasa', 'tinggi' => 'Tinggi']),
            'people' => $this->people($ids),
            'notices' => InternalNotification::query()->where('user_id', $actor->id)->whereNull('read_at')->orderByDesc('id')->limit(5)->get()
                ->map(fn (InternalNotification $notice) => [
                    'id' => (string) $notice->id,
                    'body' => $notice->body,
                    'href' => '/admin/tindak-lanjut/'.$notice->subject_id,
                ])->all(),
            'canCreate' => $access->allows($actor, 'followups.create'),
            'canUpdate' => $access->allows($actor, 'followups.update'),
            'loadError' => null,
        ]);
    }

    public function show(Request $request, EffectiveAccess $access, FollowUp $followUp): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'followups.view', $followUp->territory), 403);
        InternalNotification::query()->where('user_id', $actor->id)->where('subject_type', 'follow_up')->where('subject_id', $followUp->id)->whereNull('read_at')->update(['read_at' => now()]);

        $followUp->load([
            'territory:id,name',
            'assignee:id,name',
            'verifier:id,name',
            'events.actor:id,name',
            'files:id,follow_up_id,original_name,size',
            'cases:id,follow_up_id,kind,status,survey_submission_id,survey_answer_id',
        ]);

        $scope = [];
        $cursor = $followUp->territory;
        while ($cursor instanceof Territory) {
            $scope[] = $cursor->id;
            $cursor = $cursor->parent;
        }

        return Inertia::render('master/FollowUpShow', [
            'task' => $this->detail($followUp),
            'people' => $this->people($scope),
            'verifiers' => $this->verifiers($access, $followUp->territory, $scope),
            'cases' => FeedbackCase::query()->where('territory_id', $followUp->territory_id)->where(function (Builder $query) use ($followUp): void {
                $query->whereNull('follow_up_id')->orWhere('follow_up_id', $followUp->id);
            })->orderByDesc('id')->limit(50)->get(['id', 'kind', 'status'])
                ->map(fn (FeedbackCase $case) => ['id' => (string) $case->id, 'label' => $case->kind.' #'.$case->id.' · '.$case->status])->all(),
            'canCreate' => $access->allows($actor, 'followups.create', $followUp->territory),
            'canUpdate' => $access->allows($actor, 'followups.update', $followUp->territory),
            'canVerify' => $access->allows($actor, 'followups.verify', $followUp->territory),
            'canReopen' => $access->allows($actor, 'followups.reopen', $followUp->territory),
            'isSuper' => $access->superAdminCovers($actor, $followUp->territory),
        ]);
    }

    public function store(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate([
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
            'title' => ['required', 'string', 'max:150'],
            'detail' => ['required', 'string', 'max:2000'],
            'priority' => ['nullable', 'in:rendah,biasa,tinggi'],
            'due_on' => ['nullable', 'date_format:Y-m-d'],
            'case_ids' => ['nullable', 'array', 'max:25'],
            'case_ids.*' => ['integer'],
        ]);
        $territory = Territory::query()->findOrFail($data['territory_id']);
        abort_unless($access->allows($actor, 'followups.create', $territory), 403);

        $followUp = DB::transaction(function () use ($data, $territory, $actor, $auditor): FollowUp {
            $followUp = FollowUp::query()->create([
                'territory_id' => $territory->id,
                'title' => trim(strip_tags($data['title'])),
                'detail' => FeedbackText::note($data['detail']) ?? '',
                'status' => 'open',
                'priority' => $data['priority'] ?? 'biasa',
                'due_on' => $data['due_on'] ?? null,
                'lock_version' => 1,
            ]);
            FollowUpEvent::query()->create([
                'follow_up_id' => $followUp->id,
                'actor_id' => $actor->id,
                'kind' => 'created',
                'to_status' => 'open',
                'created_at' => now(),
            ]);
            $this->linkCases($followUp, $data['case_ids'] ?? []);
            $auditor->record($actor, 'follow_up.created', $territory, 'follow_up', $followUp->id, []);

            return $followUp;
        });
        PanelToast::success('Tindak lanjut ditambahkan.');

        return redirect('/admin/tindak-lanjut/'.$followUp->id);
    }

    public function progress(Request $request, EffectiveAccess $access, FollowUpWorkflow $workflow, FollowUp $followUp): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate([
            'lock_version' => ['required', 'integer'],
            'note' => ['required', 'string', 'max:2000'],
        ]);
        $workflow->progress($actor, $followUp, (int) $data['lock_version'], $data['note']);
        PanelToast::success('Catatan progres disimpan.');

        return back();
    }

    public function transition(Request $request, FollowUpWorkflow $workflow, FollowUp $followUp): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate([
            'lock_version' => ['required', 'integer'],
            'status' => ['required', 'in:assigned,in_progress,pending_verification,completed,reopened'],
            'assignee_id' => ['nullable', 'integer'],
            'verifier_id' => ['nullable', 'integer'],
            'note' => ['nullable', 'string', 'max:2000'],
            'override_reason' => ['nullable', 'string', 'max:2000'],
            'case_ids' => ['nullable', 'array', 'max:25'],
            'case_ids.*' => ['integer'],
        ]);
        if (($data['case_ids'] ?? []) !== []) {
            $this->linkCases($followUp, $data['case_ids']);
        }
        $workflow->transition($actor, $followUp, $data['status'], (int) $data['lock_version'], $data);
        PanelToast::success('Status tugas diperbarui.');

        return back();
    }

    public function evidence(Request $request, EffectiveAccess $access, OperationalAuditor $auditor, FollowUp $followUp): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'followups.update', $followUp->territory), 403);
        $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimetypes:application/pdf,image/jpeg,image/png,image/webp'],
        ]);
        $file = $request->file('file');
        $name = $file->getClientOriginalName();
        $extension = strtolower($file->getClientOriginalExtension());
        if (! in_array($extension, ['pdf', 'jpg', 'jpeg', 'png', 'webp'], true) || str_contains($name, '..') || str_contains($name, '/') || str_contains($name, '\\')) {
            throw ValidationException::withMessages(['file' => 'Jenis atau nama berkas tidak diizinkan.']);
        }

        $stored = $file->storeAs('follow-up-files/'.$followUp->id, (string) Str::uuid().'.'.$extension, 'local');
        if (! is_string($stored) || ! str_starts_with($stored, 'follow-up-files/'.$followUp->id.'/')) {
            if (is_string($stored)) {
                Storage::disk('local')->delete($stored);
            }
            throw ValidationException::withMessages(['file' => 'Berkas tidak dapat disimpan.']);
        }

        try {
            $row = FollowUpFile::query()->create([
                'follow_up_id' => $followUp->id,
                'territory_id' => $followUp->territory_id,
                'path' => $stored,
                'original_name' => mb_substr(basename($name), 0, 180),
                'mime' => (string) $file->getMimeType(),
                'size' => (int) $file->getSize(),
                'uploaded_by' => $actor->id,
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($stored);
            throw $exception;
        }
        FollowUpEvent::query()->create([
            'follow_up_id' => $followUp->id,
            'actor_id' => $actor->id,
            'kind' => 'evidence',
            'note' => $row->original_name,
            'created_at' => now(),
        ]);
        $auditor->record($actor, 'follow_up.evidence', $followUp->territory, 'follow_up_file', $row->id, []);
        PanelToast::success('Bukti diunggah.');

        return back();
    }

    public function download(Request $request, EffectiveAccess $access, FollowUp $followUp, FollowUpFile $file): StreamedResponse
    {
        $actor = $this->actor($request);
        abort_unless((int) $file->follow_up_id === (int) $followUp->id, 404);
        abort_unless($access->allows($actor, 'followups.view', $followUp->territory), 403);
        abort_unless($this->safePath($file->path, $followUp->id), 404);
        abort_unless(Storage::disk('local')->exists($file->path), 404);

        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    public function close(Request $request, EffectiveAccess $access): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:25'],
            'ids.*' => ['integer'],
        ]);
        $ids = array_values(array_unique(array_map('intval', $data['ids'])));
        $rows = FollowUp::query()->with('territory')->whereIn('id', $ids)->get();
        if ($rows->count() !== count($ids)) {
            abort(403);
        }
        foreach ($rows as $followUp) {
            abort_unless($access->allows($actor, 'followups.update', $followUp->territory) || $access->allows($actor, 'followups.manage', $followUp->territory), 403);
        }

        throw ValidationException::withMessages([
            'ids' => 'Penutupan massal tidak menyelesaikan tugas tanpa bukti dan verifikasi. Tidak ada yang diubah.',
        ]);
    }

    /**
     * @param  list<int>  $ids
     * @param  array{q: string, status: string, assignee: string, due: string, territory: string}  $filters
     * @return Builder<FollowUp>
     */
    private function tasks(array $ids, array $filters): Builder
    {
        $query = FollowUp::query()->whereIn('territory_id', $ids === [] ? [0] : $ids);
        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }
        if ($filters['assignee'] !== '') {
            $query->where('assignee_id', (int) $filters['assignee']);
        }
        if ($filters['territory'] !== '') {
            $query->where('territory_id', (int) $filters['territory']);
        }
        if ($filters['due'] === 'terlambat') {
            $query->whereNotNull('due_on')->whereDate('due_on', '<', Carbon::now('Asia/Jakarta')->toDateString())->where('status', '!=', 'completed');
        }
        if ($filters['q'] !== '') {
            $like = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where('title', 'like', $like);
        }

        return $query;
    }

    /**
     * @param  Builder<FollowUp>  $query
     * @return array{status: list<array{label: string, total: int}>, pace: list<array{label: string, total: int}>}
     */
    private function chart(Builder $query): array
    {
        $counts = (clone $query)->reorder()->select('status')->selectRaw('count(*) as total')->groupBy('status')->pluck('total', 'status');
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $done = (int) ((clone $query)->reorder()->where('status', 'completed')->count());
        $late = (int) ((clone $query)->reorder()->whereNotNull('due_on')->whereDate('due_on', '<', $today)->where('status', '!=', 'completed')->count());
        $status = [];
        foreach (FollowUpCatalog::statuses() as $code => $label) {
            $status[] = ['label' => $label, 'total' => (int) ($counts[$code] ?? 0)];
        }

        return [
            'status' => $status,
            'pace' => [
                ['label' => 'Selesai', 'total' => $done],
                ['label' => 'Terlambat', 'total' => $late],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function row(FollowUp $followUp): array
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $due = $followUp->due_on?->toDateString();

        return [
            'id' => (string) $followUp->id,
            'title' => $followUp->title,
            'status' => FollowUpCatalog::label($followUp->status),
            'priority' => $followUp->priority,
            'territory' => $followUp->territory?->name ?? '',
            'assignee' => $followUp->assignee?->name ?? '',
            'due_on' => $due ?? '',
            'overdue' => $due !== null && $due < $today && $followUp->status !== 'completed',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function detail(FollowUp $followUp): array
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $due = $followUp->due_on?->toDateString();

        return [
            'id' => (string) $followUp->id,
            'title' => $followUp->title,
            'detail' => FeedbackText::visible($followUp->detail),
            'status' => $followUp->status,
            'status_label' => FollowUpCatalog::label($followUp->status),
            'priority' => $followUp->priority,
            'territory' => $followUp->territory?->name ?? '',
            'assignee' => $followUp->assignee?->name ?? '',
            'assignee_id' => $followUp->assignee_id ? (string) $followUp->assignee_id : '',
            'verifier' => $followUp->verifier?->name ?? '',
            'due_on' => $due ?? '',
            'overdue' => $due !== null && $due < $today && $followUp->status !== 'completed',
            'lock_version' => $followUp->lock_version,
            'reopen_reason' => FeedbackText::visible($followUp->reopen_reason),
            'timeline' => $followUp->events->map(fn (FollowUpEvent $event) => [
                'id' => (string) $event->id,
                'kind' => $event->kind,
                'from' => $event->from_status ? FollowUpCatalog::label($event->from_status) : '',
                'to' => $event->to_status ? FollowUpCatalog::label($event->to_status) : '',
                'note' => FeedbackText::visible($event->note),
                'actor' => $event->actor?->name ?? 'Sistem',
                'at' => $event->created_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i') ?? '',
            ])->all(),
            'files' => $followUp->files->map(fn (FollowUpFile $file) => [
                'id' => (string) $file->id,
                'name' => $file->original_name,
            ])->all(),
            'linked' => $followUp->cases->map(fn (FeedbackCase $case) => [
                'id' => (string) $case->id,
                'kind' => $case->kind === 'comment' ? 'Kritik dan saran' : 'Alasan nilai rendah',
                'status' => $case->status,
            ])->all(),
        ];
    }

    /**
     * @param  list<int>  $caseIds
     */
    private function linkCases(FollowUp $followUp, array $caseIds): void
    {
        if ($caseIds === []) {
            return;
        }
        $cases = FeedbackCase::query()->whereIn('id', $caseIds)->lockForUpdate()->get();
        if ($cases->count() !== count(array_unique($caseIds))) {
            throw ValidationException::withMessages(['case_ids' => 'Sebagian case tidak ditemukan. Tidak ada yang ditautkan.']);
        }
        foreach ($cases as $case) {
            if ((int) $case->territory_id !== (int) $followUp->territory_id || ($case->follow_up_id !== null && (int) $case->follow_up_id !== (int) $followUp->id)) {
                throw ValidationException::withMessages(['case_ids' => 'Case berada di luar unit atau sudah ditautkan ke tugas lain.']);
            }
        }
        foreach ($cases as $case) {
            $case->follow_up_id = $followUp->id;
            if (in_array($case->status, ['new', 'triaged'], true)) {
                $case->status = 'linked';
            }
            $case->save();
        }
    }

    /**
     * @param  list<int>  $ids
     * @return list<array{id: string, label: string}>
     */
    private function unitOptions(array $ids): array
    {
        return Territory::query()->whereIn('id', $ids)->orderBy('name')->get(['id', 'name'])
            ->map(fn (Territory $territory) => ['id' => (string) $territory->id, 'label' => $territory->name])->all();
    }

    /**
     * @param  list<int>  $ids
     * @return list<array{id: string, label: string}>
     */
    private function people(array $ids): array
    {
        $userIds = AccessAssignment::query()->where('is_active', true)->whereIn('territory_id', $ids === [] ? [0] : $ids)->pluck('user_id');

        return User::query()->whereNull('disabled_at')->whereIn('id', $userIds)->orderBy('name')->get(['id', 'name'])
            ->map(fn (User $user) => ['id' => (string) $user->id, 'label' => $user->name])->all();
    }

    /**
     * @return list<array{id: string, label: string}>
     */
    private function verifiers(EffectiveAccess $access, Territory $territory, array $scope): array
    {
        return array_values(array_filter($this->people($scope), function (array $person) use ($access, $territory): bool {
            $user = User::query()->find($person['id']);

            return $user instanceof User && $access->allows($user, 'followups.verify', $territory);
        }));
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
     * @return array{q: string, status: string, assignee: string, due: string, territory: string}
     */
    private function filters(Request $request): array
    {
        return [
            'q' => trim($request->string('q')->toString()),
            'status' => $request->string('status')->toString(),
            'assignee' => $request->string('pic')->toString(),
            'due' => $request->string('tempo')->toString(),
            'territory' => $request->string('wilayah')->toString(),
        ];
    }

    private function safePath(string $path, int $followUpId): bool
    {
        return ! str_contains($path, '..') && str_starts_with($path, 'follow-up-files/'.$followUpId.'/');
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
