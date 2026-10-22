<?php

namespace App\Jobs;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\CsvCell;
use App\Models\ExportFile;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class BuildScopedExport implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $exportId)
    {
        $this->onQueue('reports');
    }

    public function handle(EffectiveAccess $access, AccessAuditor $auditor): void
    {
        $export = ExportFile::query()->with(['requester', 'territory'])->find($this->exportId);

        if ($export === null || $export->requester === null) {
            return;
        }

        if (! $this->scopeStillAllowed($export, $access)) {
            $this->deny($export, $auditor);

            return;
        }

        $rows = $export->kind === 'identity'
            ? $this->identityRows($export)
            : $this->aggregateRows($export);

        if ($rows === null) {
            $this->deny($export, $auditor);

            return;
        }

        $path = $export->id.'.csv';
        $this->write($path, $rows);

        $export->update([
            'status' => 'ready',
            'storage_path' => $path,
            'ready_at' => now(),
        ]);
    }

    private function scopeStillAllowed(ExportFile $export, EffectiveAccess $access): bool
    {
        if (! $access->allows($export->requester, $export->permission, $export->territory)) {
            return false;
        }

        $current = $access->territoryIds($export->requester, $export->permission);
        $stored = $export->scope['territory_ids'] ?? null;

        if (! is_array($stored) || $stored === []) {
            return false;
        }

        foreach ($stored as $id) {
            if (! in_array((int) $id, $current, true)) {
                return false;
            }
        }

        return true;
    }

    private function deny(ExportFile $export, AccessAuditor $auditor): void
    {
        if (is_string($export->storage_path)) {
            Storage::disk('exports')->delete($export->storage_path);
        }

        $export->update([
            'status' => 'denied',
            'storage_path' => null,
        ]);
        $auditor->record($export->requester, 'export.denied', $export->requester, $export->permission, $export->territory, [
            'export_id' => $export->id,
        ]);
    }

    /**
     * @return list<list<string|int|null>>|null
     */
    private function aggregateRows(ExportFile $export): ?array
    {
        $reports = $export->scope['reports'] ?? null;
        $families = $export->scope['families'] ?? null;

        if (! is_array($reports) || ! is_array($families)) {
            return null;
        }

        $rows = [[
            'keluarga',
            'pengiriman_valid',
            'responden_unik',
            'pengiriman_dibatalkan',
            'tertunda',
            'cutoff',
            'kesegaran',
            'konversi',
            'unsur',
            'skor',
            'jawaban_valid',
            'nrr',
        ]];

        foreach ($families as $family) {
            $report = $reports[$family] ?? null;

            if (! is_array($report)) {
                return null;
            }

            $rows[] = [
                $report['family'] ?? $family,
                $report['valid_submissions'] ?? '',
                $report['unique_respondents'] ?? '',
                $report['cancelled_submissions'] ?? '',
                $report['pending_submissions'] ?? '',
                $report['cutoff_event_id'] ?? '',
                $report['freshness'] ?? '',
                $report['simulation']['conversion'] ?? '',
                '',
                '',
                '',
                '',
            ];

            foreach ($report['elements'] ?? [] as $element) {
                if (! is_array($element)) {
                    continue;
                }

                $rows[] = [
                    $report['family'] ?? $family,
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    $element['label'] ?? '',
                    $element['score_sum'] ?? '',
                    $element['valid_answer_count'] ?? '',
                    $element['nrr'] ?? '',
                ];
            }
        }

        return $rows;
    }

    /**
     * @return list<list<string|int|null>>|null
     */
    private function identityRows(ExportFile $export): ?array
    {
        $stored = $export->scope['identity_rows'] ?? null;

        if (! is_array($stored)) {
            return null;
        }

        $rows = [['responden_internal', 'bukti']];

        foreach ($stored as $row) {
            if (! is_array($row)) {
                continue;
            }

            $rows[] = [
                $row['id'] ?? '',
                $row['proof_status'] ?? '',
            ];
        }

        return $rows;
    }

    /**
     * @param  list<list<string|int|null>>  $rows
     */
    private function write(string $path, array $rows): void
    {
        $handle = fopen('php://temp', 'w+');

        if (! is_resource($handle)) {
            return;
        }

        foreach ($rows as $row) {
            fputcsv($handle, array_map(CsvCell::plain(...), $row), ',', '"', '\\', "\n");
        }

        rewind($handle);
        Storage::disk('exports')->writeStream($path, $handle);

        if (is_resource($handle)) {
            fclose($handle);
        }
    }
}
