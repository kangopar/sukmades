<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Domain\Audit\AuditGuard;
use App\Models\AccessAuditLog;
use App\Models\AuditExport;
use App\Models\OperationalAudit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class BuildAuditExport implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public int $exportId)
    {
        $this->onQueue('reports');
    }

    public function handle(): void
    {
        if (AuditGuard::$writing) {
            return;
        }

        $export = AuditExport::query()->find($this->exportId);
        if ($export === null || $export->status === 'ready') {
            return;
        }

        $path = 'audit-exports/'.$export->id.'/jejak.csv';
        $filters = $export->filters;
        $ids = array_map('intval', $filters['territory_ids'] ?? []);
        $global = (bool) ($filters['global'] ?? false);
        $query = $export->kind === 'operational'
            ? OperationalAudit::query()
            : AccessAuditLog::query();
        $query->where(function ($inner) use ($ids, $global): void {
            $inner->whereIn('territory_id', $ids === [] ? [0] : $ids);
            if ($global) {
                $inner->orWhereNull('territory_id');
            }
        });
        $this->constrain($query, $filters);
        $handle = fopen('php://temp', 'w+');
        if (! is_resource($handle)) {
            $export->update(['status' => 'failed']);

            return;
        }

        fputcsv($handle, ['waktu_wib', 'aktor_id', 'modul', 'aktivitas', 'hasil', 'wilayah_id', 'korelasi', 'objek']);
        $count = 0;
        $query->with(['actor:id,name', 'territory:id,name'])->orderBy('id')->chunk(200, function ($rows) use ($handle, &$count): void {
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->created_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i') ?? '',
                    $row->actor_id ?? '',
                    $row->getAttribute('module') ?? '',
                    $row->getAttribute('action'),
                    $row->getAttribute('result') ?? '',
                    $row->territory_id ?? '',
                    $row->getAttribute('correlation_id') ?? '',
                    trim((string) ($row->getAttribute('subject_type') ?? '').' '.(string) ($row->getAttribute('subject_id') ?? '')),
                ]);
                $count++;
            }
        });
        rewind($handle);
        Storage::disk('local')->put($path, stream_get_contents($handle) ?: '');
        fclose($handle);
        $export->update(['status' => 'ready', 'path' => $path, 'row_count' => $count]);
    }

    /**
     * @param  Builder<Model>  $query
     * @param  array<string, mixed>  $filters
     */
    private function constrain($query, array $filters): void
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
}
