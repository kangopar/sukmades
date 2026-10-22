<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Jobs\WarmReportBoard;
use App\Models\SurveyProjectionCursor;
use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Satu penerbangan untuk papan laporan. Permintaan HTTP tidak menyusun ulang
 * bila penerbangan lain masih memegang sewa.
 */
final class ReportFlight
{
    /**
     * @return array{state: string, label: string, payload: array<string, mixed>|null, stamp: string|null, cutoff_event_id: int|null, disusun_pada: string|null, message: string|null}
     */
    public function recall(ReportScope $scope, string $mode, int $userId, string $permission, bool $retry = false): array
    {
        $applied = app(AggregationRecoverer::class)->recoverBounded(200);

        if (! config('survey.aggregate_cache')) {
            $read = $this->readSnapshot($scope, $mode, false, null);

            if ($read['ok'] !== true) {
                return $this->envelope('gagal', 'Angka belum dapat disusun dari satu keadaan data. Coba lagi.', null, null, null, 'Angka belum dapat disusun dari satu keadaan data. Coba lagi.');
            }

            return $this->envelope(
                'siap',
                'Angka untuk filter ini.',
                $read['package'],
                $this->stamp($scope),
                $read['cutoff'],
                null,
                $read['generation'],
                $read['strategy'],
            );
        }

        $key = $this->key($scope, $mode);

        if ($applied > 0) {
            Cache::forget($key);
        }

        $cached = Cache::get($key);

        if ($retry && is_array($cached) && ($cached['state'] ?? '') === 'gagal') {
            Cache::forget($key);
            $cached = null;
        }

        if (is_array($cached) && ($cached['state'] ?? '') === 'siap' && is_array($cached['payload'] ?? null)) {
            return $this->aged($cached, $scope, $key, $mode, $userId, $permission);
        }

        if ($this->inlineable($scope)) {
            return $this->composeInline($scope, $mode);
        }

        if (is_array($cached) && ($cached['state'] ?? '') === 'gagal') {
            return $cached;
        }

        if (is_array($cached) && in_array($cached['state'] ?? '', ['menunggu', 'berjalan', 'usang'], true) && $this->ownsLease($key)) {
            return $this->withLastPayload($key, $cached);
        }

        $this->enqueue($key, $scope, $mode, $userId, $permission);
        $again = Cache::get($key);

        if (is_array($again) && ($again['state'] ?? '') === 'siap' && is_array($again['payload'] ?? null)) {
            return $this->aged($again, $scope, $key, $mode, $userId, $permission);
        }

        if (is_array($again) && ($again['payload'] ?? null) !== null) {
            return $again;
        }

        $carried = $this->withLastPayload($key, is_array($again) ? $again : $this->envelope('menunggu', 'Angka sedang disusun.', null, null, null, null));

        if (($carried['payload'] ?? null) !== null || ! is_array($again)) {
            return $carried;
        }

        if (is_array($again)) {
            return $again;
        }

        return $this->envelope('menunggu', 'Angka sedang disusun.', null, null, null, null);
    }

    public function warm(string $key, ReportScope $scope, string $mode, string $owner, bool $generationKnown = false, ?int $generationId = null): void
    {
        if ($owner === '' || ! $this->owns($key, $owner)) {
            return;
        }

        $this->touch($key, $owner);
        $read = $this->readSnapshot($scope, $mode, $generationKnown, $generationId);

        if ($read['ok'] !== true) {
            if (($read['reason'] ?? '') === 'generation') {
                $this->release($key, $owner);

                return;
            }

            $this->fail($key, $owner, 'Angka belum dapat disusun dari satu keadaan data. Coba lagi.');

            return;
        }

        if (! $this->owns($key, $owner)) {
            return;
        }

        $ready = $this->envelope(
            'siap',
            'Angka untuk filter ini.',
            $read['package'],
            $this->stamp($scope),
            $read['cutoff'],
            null,
            $read['generation'],
            $read['strategy'],
        );

        if (! $this->finish($key, $owner, $ready)) {
            return;
        }

        Log::info('board.warm', [
            'mode' => $mode,
            'compose_ms' => $read['compose_ms'],
            'chart_ms' => $read['chart_ms'],
            'recent_ms' => $read['recent_ms'],
        ]);
    }

    public function fail(string $key, string $owner, string $message): void
    {
        if ($owner === '' || ! $this->owns($key, $owner)) {
            return;
        }

        $last = Cache::get($key.'.last');
        $payload = is_array($last) && is_array($last['payload'] ?? null) ? $last['payload'] : null;
        $this->storeIfOwner($key, $owner, [
            'state' => 'gagal',
            'label' => $message,
            'payload' => $payload,
            'stamp' => is_array($last) ? ($last['stamp'] ?? null) : null,
            'cutoff_event_id' => is_array($last) ? ($last['cutoff_event_id'] ?? null) : null,
            'disusun_pada' => is_array($last) ? ($last['disusun_pada'] ?? null) : null,
            'message' => $message,
        ], 300);
        $this->release($key, $owner);
    }

    /**
     * @param  array<string, mixed>|null  $payload
     * @return array{state: string, label: string, payload: array<string, mixed>|null, stamp: string|null, cutoff_event_id: int|null, disusun_pada: string|null, message: string|null, generation_id: int|null, strategy: string|null}
     */
    private function envelope(string $state, string $label, ?array $payload, ?string $stamp, ?int $cutoff, ?string $message, ?int $generation = null, ?string $strategy = null): array
    {
        return [
            'state' => $state,
            'label' => $label,
            'payload' => $payload,
            'stamp' => $stamp,
            'cutoff_event_id' => $cutoff,
            'disusun_pada' => $payload === null ? null : $this->composedAt(),
            'message' => $message,
            'generation_id' => $generation,
            'strategy' => $payload === null ? null : $strategy,
        ];
    }

    private function beginSnapshot(): ?string
    {
        if (DB::getDriverName() === 'mysql' && DB::transactionLevel() === 0) {
            DB::statement('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        }

        DB::beginTransaction();

        try {
            if (DB::getDriverName() !== 'mysql') {
                return null;
            }

            $row = DB::selectOne('select @@transaction_isolation as isolation');
            $level = strtoupper((string) ($row->isolation ?? ''));

            return $level === 'REPEATABLE-READ' ? 'repeatable-read' : null;
        } catch (Throwable $exception) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            throw $exception;
        }
    }

    /**
     * KPI, grafik, dan daftar terakhir dibaca dalam satu transaksi.
     * Repeatable read hanya dicatat bila sesi MySQL memang berada pada tingkat itu.
     * Bila belum ada transaksi luar, tingkat itu dipasang sebelum BEGIN.
     * Cache agregat 30 detik tidak dipakai. Transaksi ini tidak mengunci baris;
     * biayanya adalah riwayat undo InnoDB selama pembacaan.
     *
     * @return array{ok: bool, reason: string, package: array<string, mixed>|null, cutoff: int|null, generation: int|null, strategy: string|null, compose_ms: int, chart_ms: int, recent_ms: int}
     */
    private function readSnapshot(ReportScope $scope, string $mode, bool $generationKnown, ?int $generationId): array
    {
        $empty = [
            'ok' => false,
            'reason' => 'cutoff',
            'package' => null,
            'cutoff' => null,
            'generation' => null,
            'strategy' => null,
            'compose_ms' => 0,
            'chart_ms' => 0,
            'recent_ms' => 0,
        ];
        $projection = app(ActiveProjection::class);
        $projection->forget();
        $outer = DB::transactionLevel();
        $strategy = $this->beginSnapshot();

        try {
            $generation = $projection->id();
            $cutoff = $this->cutoff();

            if ($generationKnown && $generation !== $generationId) {
                DB::rollBack();
                $empty['reason'] = 'generation';

                return $empty;
            }

            $started = hrtime(true);
            $reports = app(ReportComposer::class)->composeFrozen($scope, $this->families($mode, $scope));
            $composeMs = (int) ((hrtime(true) - $started) / 1_000_000);

            foreach ($reports as $report) {
                $reportCutoff = array_key_exists('cutoff_event_id', $report)
                    ? (int) $report['cutoff_event_id']
                    : -1;

                if ($reportCutoff !== $cutoff) {
                    DB::rollBack();

                    return $empty;
                }
            }

            $hook = config('survey.board_after_compose');

            if ($hook instanceof Closure) {
                $hook($reports, $cutoff, $generation);
            }

            $chartStarted = hrtime(true);
            $charts = app(ChartSeries::class)->build($scope, $reports);
            $chartMs = (int) ((hrtime(true) - $chartStarted) / 1_000_000);
            $recent = null;
            $recentMs = 0;

            if ($mode === 'dasbor') {
                $recentStarted = hrtime(true);
                $recent = app(ChartSeries::class)->recent($scope, false);
                $recentMs = (int) ((hrtime(true) - $recentStarted) / 1_000_000);
            }

            DB::commit();

            return [
                'ok' => true,
                'reason' => '',
                'package' => $this->package($scope, $mode, $reports, $charts, $recent),
                'cutoff' => $cutoff,
                'generation' => $generation,
                'strategy' => $strategy,
                'compose_ms' => $composeMs,
                'chart_ms' => $chartMs,
                'recent_ms' => $recentMs,
            ];
        } catch (Throwable $exception) {
            if (DB::transactionLevel() > $outer) {
                DB::rollBack();
            }

            throw $exception;
        } finally {
            $projection->forget();
        }
    }

    /**
     * @param  array<string, array<string, mixed>>  $reports
     * @param  array<string, mixed>|null  $charts
     * @param  array<string, mixed>|null  $recent
     * @return array<string, mixed>
     */
    private function package(ReportScope $scope, string $mode, array $reports, ?array $charts, ?array $recent): array
    {
        if ($mode === 'dasbor') {
            $cards = [];

            foreach (['skm', 'spkp', 'spak'] as $family) {
                $report = $reports[$family];
                $cards[] = [
                    'family' => $report['family'],
                    'index_name' => $report['index_name'],
                    'valid_submissions' => $report['valid_submissions'],
                    'unique_respondents' => $report['unique_respondents'],
                    'cancelled_submissions' => $report['cancelled_submissions'],
                    'pending_submissions' => $report['pending_submissions'],
                    'freshness' => $report['freshness'],
                    'freshness_label' => $report['freshness_label'],
                    'official_status' => $report['official_status'],
                    'conversion' => $report['simulation']['conversion'] ?? null,
                ];
            }

            return [
                'families' => $cards,
                'deduped_submissions' => $reports['skm']['deduped_submissions'],
                'charts' => $charts,
                'recent' => $recent,
            ];
        }

        $report = $reports[$scope->family];

        return [
            'report' => $report,
            'charts' => $charts,
            'summary' => [
                'deduped_submissions' => $reports['spkp']['deduped_submissions'] ?? $report['deduped_submissions'],
                'unique_respondents' => $reports['spkp']['unique_respondents'] ?? null,
                'ipkp' => $reports['spkp']['simulation']['conversion'] ?? null,
                'ipak' => $reports['spak']['simulation']['conversion'] ?? null,
                'freshness_label' => $reports['spkp']['freshness_label'] ?? $report['freshness_label'],
            ],
        ];
    }

    /**
     * @return list<string>
     */
    private function families(string $mode, ReportScope $scope): array
    {
        return $mode === 'dasbor'
            ? ['skm', 'spkp', 'spak']
            : array_values(array_unique([$scope->family, 'spkp', 'spak']));
    }

    /**
     * @param  array<string, mixed>  $cached
     * @return array<string, mixed>
     */
    private function withLastPayload(string $key, array $cached): array
    {
        if (($cached['payload'] ?? null) !== null) {
            return $cached;
        }

        $last = Cache::get($key.'.last');

        if (! is_array($last) || ! is_array($last['payload'] ?? null)) {
            return $cached;
        }

        $when = is_string($last['disusun_pada'] ?? null) ? $last['disusun_pada'] : '';
        $last['state'] = 'usang';
        $last['label'] = $when !== ''
            ? 'Angka terakhir '.$when.' WIB. Tanggapan yang masuk sesudahnya belum masuk hitungan.'
            : 'Angka terakhir untuk filter ini. Tanggapan yang masuk sesudahnya belum masuk hitungan.';

        return $last;
    }

    /**
     * @param  array<string, mixed>  $cached
     * @return array<string, mixed>
     */
    private function aged(array $cached, ReportScope $scope, string $key, string $mode, int $userId, string $permission): array
    {
        if ((int) ($cached['cutoff_event_id'] ?? -1) === $this->cutoff()) {
            return $cached;
        }

        if ($this->inlineable($scope)) {
            return $this->composeInline($scope, $mode);
        }

        $this->enqueue($key, $scope, $mode, $userId, $permission);
        $when = is_string($cached['disusun_pada'] ?? null) ? $cached['disusun_pada'] : '';
        $cached['state'] = 'usang';
        $cached['label'] = $when !== ''
            ? 'Angka terakhir '.$when.' WIB. Tanggapan yang masuk sesudahnya belum masuk hitungan.'
            : 'Angka terakhir untuk filter ini. Tanggapan yang masuk sesudahnya belum masuk hitungan.';

        return $cached;
    }

    private function inlineable(ReportScope $scope): bool
    {
        return $this->counted($scope) <= (int) config('survey.board_inline_limit', 500000);
    }

    private function counted(ReportScope $scope): int
    {
        if ($scope->territoryIds === []) {
            return 0;
        }

        $counted = DB::table('survey_submissions as s')
            ->join('survey_configurations as c', 'c.id', '=', 's.survey_configuration_id')
            ->where('s.contribution_state', 'counted')
            ->whereIn('c.territory_id', $scope->territoryIds)
            ->when($scope->unitId !== null, fn ($query) => $query->where('c.territory_id', $scope->unitId))
            ->when($scope->configurationId !== null, fn ($query) => $query->where('c.id', $scope->configurationId))
            ->when($scope->serviceId !== null, fn ($query) => $query->where('s.service_id', $scope->serviceId))
            ->when($scope->districtId !== null, function ($query) use ($scope): void {
                $query->whereIn('c.territory_id', function ($inner) use ($scope): void {
                    $inner->from('territories')
                        ->select('id')
                        ->where('parent_id', $scope->districtId);
                });
            })
            ->when($scope->from !== null, fn ($query) => $query->where('s.submitted_on', '>=', $scope->from))
            ->when($scope->to !== null, fn ($query) => $query->where('s.submitted_on', '<=', $scope->to));

        return (int) $counted->count();
    }

    /**
     * @return array{state: string, label: string, payload: array<string, mixed>|null, stamp: string|null, cutoff_event_id: int|null, disusun_pada: string|null, message: string|null, generation_id: int|null, strategy: string|null}
     */
    private function composeInline(ReportScope $scope, string $mode): array
    {
        $read = $this->readSnapshot($scope, $mode, false, null);

        if ($read['ok'] !== true) {
            return $this->envelope('gagal', 'Angka belum dapat disusun dari satu keadaan data. Coba lagi.', null, null, null, 'Angka belum dapat disusun dari satu keadaan data. Coba lagi.');
        }

        $ready = $this->envelope(
            'siap',
            'Angka untuk filter ini.',
            $read['package'],
            $this->stamp($scope),
            $read['cutoff'],
            null,
            $read['generation'],
            $read['strategy'],
        );
        $key = $this->key($scope, $mode);
        Cache::put($key, $ready, (int) config('survey.board_cache_seconds', 300));
        Cache::put($key.'.last', $ready, 3600);
        Cache::forget($key.'.lease');

        return $ready;
    }

    private function enqueue(string $key, ReportScope $scope, string $mode, int $userId, string $permission): void
    {
        $owner = (string) Str::uuid();
        $seconds = (int) config('survey.board_lease_seconds', 210);
        $claimed = false;
        $guard = Cache::lock($key.'.guard', 5);

        try {
            $guard->block(2, function () use ($key, $owner, $seconds, &$claimed): void {
                if (! Cache::add($key.'.lease', $owner, $seconds)) {
                    return;
                }

                $claimed = true;
                $existing = Cache::get($key);

                if (is_array($existing) && is_array($existing['payload']['charts'] ?? null)) {
                    return;
                }

                Cache::put($key, $this->envelope('menunggu', 'Angka sedang disusun.', null, null, null, null), $seconds);
            });
        } catch (LockTimeoutException) {
            return;
        }

        if (! $claimed) {
            return;
        }

        WarmReportBoard::dispatch(
            $key,
            $scope->territoryIds,
            $scope->filters(),
            $mode,
            $userId,
            $permission,
            $owner,
            true,
            app(ActiveProjection::class)->id(),
        )->onQueue('reports');
    }

    private function owns(string $key, string $owner): bool
    {
        return Cache::get($key.'.lease') === $owner;
    }

    private function ownsLease(string $key): bool
    {
        return Cache::has($key.'.lease');
    }

    private function touch(string $key, string $owner): void
    {
        $seconds = (int) config('survey.board_lease_seconds', 210);
        $guard = Cache::lock($key.'.guard', 5);

        try {
            $guard->block(2, function () use ($key, $owner, $seconds): void {
                if (Cache::get($key.'.lease') !== $owner) {
                    return;
                }

                Cache::put($key.'.lease', $owner, $seconds);
            });
        } catch (LockTimeoutException) {
            return;
        }
    }

    /**
     * @param  array<string, mixed>  $envelope
     */
    private function storeIfOwner(string $key, string $owner, array $envelope, int $seconds): bool
    {
        $written = false;
        $guard = Cache::lock($key.'.guard', 5);

        try {
            $guard->block(2, function () use ($key, $owner, $envelope, $seconds, &$written): void {
                if (Cache::get($key.'.lease') !== $owner) {
                    return;
                }

                Cache::put($key, $envelope, $seconds);
                $written = true;
            });
        } catch (LockTimeoutException) {
            return false;
        }

        return $written;
    }

    /**
     * @param  array<string, mixed>  $ready
     */
    private function finish(string $key, string $owner, array $ready): bool
    {
        $finished = false;
        $guard = Cache::lock($key.'.guard', 5);

        try {
            $guard->block(2, function () use ($key, $owner, $ready, &$finished): void {
                if (Cache::get($key.'.lease') !== $owner) {
                    return;
                }

                Cache::put($key, $ready, (int) config('survey.board_cache_seconds', 300));
                Cache::put($key.'.last', $ready, 3600);
                Cache::forget($key.'.lease');
                $finished = true;
            });
        } catch (LockTimeoutException) {
            return false;
        }

        return $finished;
    }

    private function release(string $key, string $owner): void
    {
        $guard = Cache::lock($key.'.guard', 5);

        try {
            $guard->block(2, function () use ($key, $owner): void {
                if (Cache::get($key.'.lease') !== $owner) {
                    return;
                }

                Cache::forget($key.'.lease');
            });
        } catch (LockTimeoutException) {
            return;
        }
    }

    private function cutoff(): int
    {
        return (int) (SurveyProjectionCursor::query()->where('projection', AggregateProjection::NAME)->value('high_water_event_id') ?? 0);
    }

    private function stamp(ReportScope $scope): string
    {
        return app(ReportCacheStamp::class)->token($scope->territoryIds);
    }

    private function composedAt(): string
    {
        return now()->timezone((string) config('app.business_timezone', 'Asia/Jakarta'))->format('d-m-Y H:i');
    }

    private function key(ReportScope $scope, string $mode): string
    {
        return 'survey.board.'.hash('sha256', json_encode([
            $mode,
            $scope->filters(),
            $scope->timezone,
            app(ActiveProjection::class)->id(),
            ScoreMath::SIMULATION_VERSION,
            $this->stamp($scope),
        ], JSON_THROW_ON_ERROR));
    }
}
