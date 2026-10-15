<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Master\OperationalAuditor;
use App\Domain\Master\ScopedIndex;
use App\Http\Controllers\Controller;
use App\Models\FollowUp;
use App\Models\OperationalAudit;
use App\Models\Territory;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FollowUpController extends Controller
{
    public function index(Request $request, EffectiveAccess $access, ScopedIndex $index): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'followups.view'), 403);

        $ids = $access->territoryIds($actor, 'followups.view');
        $rows = $index->paginate(
            FollowUp::query()->whereIn('territory_id', $ids),
            $request,
            ['title', 'updated_at'],
            'title',
            'title',
        )->through(fn (FollowUp $followUp) => [
            'id' => (string) $followUp->id,
            'title' => $followUp->title,
            'status' => $followUp->status === 'open' ? 'Terbuka' : 'Selesai',
        ]);

        return Inertia::render('master/FollowUps', [
            'followUps' => $rows,
            'units' => Territory::query()->whereIn('id', $ids)->orderBy('name')->get()
                ->map(fn (Territory $territory) => ['id' => (string) $territory->id, 'label' => $territory->name]),
            'canManage' => $access->allows($actor, 'followups.manage'),
        ]);
    }

    public function store(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate([
            'territory_id' => ['required', 'integer', 'exists:territories,id'],
            'title' => ['required', 'string', 'max:150'],
            'detail' => ['required', 'string', 'max:2000'],
        ]);
        $territory = Territory::query()->findOrFail($data['territory_id']);
        abort_unless($access->allows($actor, 'followups.manage', $territory), 403);

        $followUp = FollowUp::query()->create([
            'territory_id' => $territory->id,
            'title' => $data['title'],
            'detail' => $data['detail'],
            'status' => 'open',
        ]);
        $auditor->record($actor, 'follow_up.created', $territory, 'follow_up', $followUp->id, []);
        PanelToast::success('Tindak lanjut ditambahkan.');

        return back();
    }

    public function close(Request $request, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);
        $rows = FollowUp::query()->with('territory')->whereIn('id', $data['ids'])->get();

        if ($rows->count() !== count(array_unique($data['ids']))) {
            abort(403);
        }

        foreach ($rows as $followUp) {
            abort_unless($access->allows($actor, 'followups.manage', $followUp->territory), 403);
        }

        foreach ($rows as $followUp) {
            $followUp->update(['status' => 'closed']);
            $auditor->record($actor, 'follow_up.closed', $followUp->territory, 'follow_up', $followUp->id, []);
        }

        PanelToast::danger('Tindak lanjut ditutup.');

        return back();
    }

    public function audits(Request $request, EffectiveAccess $access, ScopedIndex $index): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'audits.view'), 403);

        $ids = $access->territoryIds($actor, 'audits.view');
        $rows = $index->paginate(
            OperationalAudit::query()->where(function ($query) use ($ids) {
                $query->whereIn('territory_id', $ids)->orWhereNull('territory_id');
            }),
            $request,
            ['action', 'created_at'],
            'created_at',
            'action',
        )->through(fn (OperationalAudit $audit) => [
            'id' => (string) $audit->id,
            'action' => $audit->action,
            'created_at' => $audit->created_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i') ?? '',
        ]);

        return Inertia::render('master/OperationalAudits', [
            'audits' => $rows,
        ]);
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
