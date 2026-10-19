<?php

namespace App\Http\Controllers\Access;

use App\Domain\Access\AuditScope;
use App\Domain\Access\EffectiveAccess;
use App\Http\Controllers\Controller;
use App\Models\AccessAuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccessAuditController extends Controller
{
    public function __invoke(Request $request, EffectiveAccess $access): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User && $access->allows($user, 'audits.view'), 403);

        $size = (int) $request->query('ukuran', 15);
        $size = in_array($size, [15, 50, 100], true) ? $size : 15;
        $term = trim($request->string('q')->toString());

        if (preg_match('/^\d{16}$/', $term) === 1 || preg_match('/^(\+62|0)\d{8,15}$/', $term) === 1) {
            $term = '';
        }

        $logs = AccessAuditLog::query()
            ->tap(fn ($query) => AuditScope::constrain($query, $access, $user))
            ->when($term !== '', function ($query) use ($term) {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like) {
                    $inner->where('action', 'like', $like)->orWhere('permission', 'like', $like);
                });
            })
            ->latest('id')
            ->paginate($size, ['*'], 'halaman')
            ->withQueryString()
            ->through(fn (AccessAuditLog $log) => [
                'id' => (string) $log->id,
                'action' => $log->action,
                'permission' => $log->permission ?? '',
                'created_at' => $log->created_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i') ?? '',
            ]);

        return Inertia::render('access/Audits', [
            'logs' => $logs,
        ]);
    }
}
