<?php

declare(strict_types=1);

namespace App\Domain\Visits;

use App\Domain\Access\EffectiveAccess;
use App\Models\AccessAssignment;
use App\Models\Territory;
use App\Models\User;
use App\Models\VisitDaily;
use App\Models\VisitPresence;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

final class VisitBoard
{
    public function __construct(private readonly EffectiveAccess $access) {}

    /**
     * @return array<string, mixed>
     */
    public function show(Request $request, User $user): array
    {
        $ids = $this->access->territoryIds($user, 'analytics.view');
        $global = $this->seesGlobal($user);
        $range = $request->string('rentang')->toString();
        $range = in_array($range, ['7', '30', 'bulan', '13'], true) ? $range : '7';
        $today = now('Asia/Jakarta')->startOfDay();
        [$start, $end] = match ($range) {
            '30' => [$today->copy()->subDays(29), $today],
            'bulan' => [$today->copy()->startOfMonth(), $today],
            '13' => [$today->copy()->subMonths(12)->startOfMonth(), $today],
            default => [$today->copy()->subDays(6), $today],
        };
        $grain = $request->string('butir')->toString();
        $grain = in_array($grain, ['hari', 'bulan'], true) ? $grain : ($range === '13' ? 'bulan' : 'hari');
        $route = $request->string('kategori')->toString();
        $route = in_array($route, VisitCatalog::ROUTES, true) ? $route : '';
        $territory = $this->territoryFilter($request->string('wilayah')->toString(), $ids, $global);
        $size = in_array((int) $request->query('ukuran'), [15, 50, 100], true) ? (int) $request->query('ukuran') : 15;
        $from = $start->toDateString();
        $to = $end->toDateString();

        $pageviews = (int) $this->daily($ids, $global, $territory, $route, $from, $to)->sum('pageviews');
        $sessions = $this->distinct('session', $ids, $global, $territory, $route, $from, $to);
        $browsers = $this->distinct('browser', $ids, $global, $territory, $route, $from, $to);
        $rows = $this->daily($ids, $global, $territory, $route, $from, $to)
            ->select(['wib_date', 'route_key', 'territory_id'])
            ->selectRaw('SUM(pageviews) as pageviews')
            ->groupBy('wib_date', 'route_key', 'territory_id')
            ->orderByDesc('wib_date')
            ->orderBy('route_key')
            ->orderBy('territory_id')
            ->paginate($size, ['*'], 'halaman')
            ->withQueryString();
        $names = Territory::query()->whereIn('id', $ids)->pluck('name', 'id');
        $sessionsByRow = $this->sessionsFor($rows->getCollection());

        $rows->setCollection($rows->getCollection()->map(function (VisitDaily $row) use ($names, $sessionsByRow): array {
            $date = $row->wib_date instanceof Carbon ? $row->wib_date->toDateString() : (string) $row->wib_date;
            $territoryId = (int) $row->territory_id;
            $key = $date.'|'.$row->route_key.'|'.$territoryId;

            return [
                'id' => $date.'-'.$row->route_key.'-'.$territoryId,
                'date' => Carbon::parse($date)->format('d-m-Y'),
                'page' => VisitCatalog::label($row->route_key),
                'territory' => $territoryId === 0 ? 'Global' : (string) ($names[$territoryId] ?? 'Wilayah'),
                'pageviews' => (string) (int) $row->pageviews,
                'sessions' => (string) ($sessionsByRow[$key] ?? 0),
            ];
        }));

        return [
            'cards' => [
                'pageviews' => $pageviews,
                'sessions' => $sessions > 0 ? $sessions : null,
                'browsers' => $browsers > 0 ? $browsers : null,
            ],
            'trend' => $this->trend($ids, $global, $territory, $route, $from, $to, $grain),
            'popular' => $this->popular($ids, $global, $territory, $route, $from, $to),
            'rows' => $rows,
            'filters' => [
                'rentang' => $range,
                'butir' => $grain,
                'wilayah' => $territory === null ? '' : (string) $territory,
                'kategori' => $route,
            ],
            'territories' => $this->options($ids, $names, $global),
            'pages' => array_map(
                fn (string $key): array => ['id' => $key, 'label' => VisitCatalog::label($key)],
                VisitCatalog::ROUTES,
            ),
            'scope_note' => $global
                ? 'Cakupan ini mencakup halaman global. Halaman global tidak disalin ke tiap desa.'
                : 'Cakupan ini hanya halaman milik wilayah penugasan. Lalu lintas beranda tidak ikut.',
            'note' => 'Tayangan, sesi, dan estimasi peramban bukan responden survei dan bukan orang unik. Sesi idle 30 menit serta estimasi peramban hanya dihitung bila penanda first-party dikembalikan.',
        ];
    }

    /**
     * @param  list<int>  $ids
     */
    private function territoryFilter(string $value, array $ids, bool $global): ?int
    {
        if ($value === '0' && $global) {
            return 0;
        }

        if ($value !== '' && ctype_digit($value) && in_array((int) $value, $ids, true)) {
            return (int) $value;
        }

        return null;
    }

    /**
     * @param  list<int>  $ids
     * @return Builder<VisitDaily>
     */
    private function daily(array $ids, bool $global, ?int $territory, string $route, string $from, string $to): Builder
    {
        $query = VisitDaily::query()->whereBetween('wib_date', [$from, $to]);
        $this->restrict($query, $ids, $global, $territory);

        if ($route !== '') {
            $query->where('route_key', $route);
        }

        return $query;
    }

    /**
     * @param  list<int>  $ids
     */
    private function distinct(string $kind, array $ids, bool $global, ?int $territory, string $route, string $from, string $to): int
    {
        $query = VisitPresence::query()
            ->where('kind', $kind)
            ->whereBetween('wib_date', [$from, $to]);
        $this->restrict($query, $ids, $global, $territory);

        if ($route !== '') {
            $query->where('route_key', $route);
        }

        return (int) $query->distinct()->count('marker_hash');
    }

    /**
     * @param  list<int>  $ids
     * @param  Builder<VisitDaily>|Builder<VisitPresence>  $query
     */
    private function restrict(Builder $query, array $ids, bool $global, ?int $territory): void
    {
        if ($territory !== null) {
            $query->where('territory_id', $territory);

            return;
        }

        $query->where(function (Builder $inner) use ($ids, $global): void {
            $inner->whereIn('territory_id', $ids === [] ? [-1] : $ids);

            if ($global) {
                $inner->orWhere('territory_id', 0);
            }
        });
    }

    /**
     * @param  list<int>  $ids
     * @return list<array{label: string, pageviews: int}>
     */
    private function trend(array $ids, bool $global, ?int $territory, string $route, string $from, string $to, string $grain): array
    {
        $bucket = $grain === 'bulan' ? "DATE_FORMAT(wib_date, '%Y-%m')" : 'wib_date';
        $rows = $this->daily($ids, $global, $territory, $route, $from, $to)
            ->selectRaw($bucket.' as bucket, SUM(pageviews) as pageviews')
            ->groupByRaw($bucket)
            ->orderByRaw($bucket)
            ->get();

        return $rows->map(function (VisitDaily $row) use ($grain): array {
            $bucket = (string) $row->getAttribute('bucket');

            if ($row->wib_date instanceof Carbon && $grain !== 'bulan') {
                $bucket = $row->wib_date->toDateString();
            }

            return [
                'label' => $this->bucketLabel($bucket, $grain),
                'pageviews' => (int) $row->pageviews,
            ];
        })->values()->all();
    }

    /**
     * @param  list<int>  $ids
     * @return list<array{label: string, pageviews: int}>
     */
    private function popular(array $ids, bool $global, ?int $territory, string $route, string $from, string $to): array
    {
        return $this->daily($ids, $global, $territory, $route, $from, $to)
            ->selectRaw('route_key, SUM(pageviews) as pageviews')
            ->groupBy('route_key')
            ->orderByDesc('pageviews')
            ->orderBy('route_key')
            ->limit(8)
            ->get()
            ->map(fn (VisitDaily $row): array => [
                'label' => VisitCatalog::label((string) $row->route_key),
                'pageviews' => (int) $row->pageviews,
            ])
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, VisitDaily>  $rows
     * @return array<string, int>
     */
    private function sessionsFor($rows): array
    {
        if ($rows->isEmpty()) {
            return [];
        }

        $dates = $rows->map(fn (VisitDaily $row): string => $row->wib_date instanceof Carbon
            ? $row->wib_date->toDateString()
            : (string) $row->wib_date)->unique()->values();
        $counts = [];

        VisitPresence::query()
            ->select(['wib_date', 'route_key', 'territory_id'])
            ->selectRaw('COUNT(DISTINCT marker_hash) as sessions')
            ->where('kind', 'session')
            ->whereIn('wib_date', $dates)
            ->groupBy('wib_date', 'route_key', 'territory_id')
            ->get()
            ->each(function (VisitPresence $row) use (&$counts): void {
                $date = $row->wib_date instanceof Carbon ? $row->wib_date->toDateString() : (string) $row->wib_date;
                $counts[$date.'|'.$row->route_key.'|'.(int) $row->territory_id] = (int) $row->sessions;
            });

        return $counts;
    }

    /**
     * @param  list<int>  $ids
     * @param  Collection<int|string, mixed>  $names
     * @return list<array{id: string, label: string}>
     */
    private function options(array $ids, $names, bool $global): array
    {
        $options = [];

        if ($global) {
            $options[] = ['id' => '0', 'label' => 'Halaman global'];
        }

        foreach ($ids as $id) {
            $options[] = ['id' => (string) $id, 'label' => (string) ($names[$id] ?? 'Wilayah')];
        }

        return $options;
    }

    private function seesGlobal(User $user): bool
    {
        return AccessAssignment::query()
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->with(['role.permissions', 'territory'])
            ->get()
            ->contains(fn (AccessAssignment $assignment): bool => $assignment->territory?->kind === 'kabupaten'
                && $assignment->role->permissions->contains(
                    fn ($permission): bool => $permission->name === 'analytics.view',
                ));
    }

    private function bucketLabel(string $bucket, string $grain): string
    {
        if ($grain === 'bulan' && preg_match('/^(\d{4})-(\d{2})$/', $bucket, $match) === 1) {
            $names = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];

            return ($names[(int) $match[2]] ?? $match[2]).' '.$match[1];
        }

        return Carbon::parse($bucket)->format('d-m-Y');
    }
}
