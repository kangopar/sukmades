<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\BoardAudience;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\IndicatorMatrixWorkbook;
use App\Domain\Reporting\PosterBundle;
use App\Domain\Reporting\ReportScope;
use App\Domain\Reporting\SurveyReportPdf;
use App\Models\ExportFile;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class BuildReportFile implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 180;

    /** @var list<int> */
    public array $backoff = [10, 30];

    public function __construct(public int $exportId)
    {
        $this->onQueue('reports');
    }

    public function handle(
        EffectiveAccess $access,
        AccessAuditor $auditor,
        PosterBundle $poster,
        SurveyReportPdf $pdf,
        IndicatorMatrixWorkbook $workbook,
    ): void {
        $export = ExportFile::query()->with(['requester', 'territory'])->find($this->exportId);

        if ($export === null || ! $export->requester instanceof User) {
            return;
        }

        if ($export->status === 'completed' && is_string($export->storage_path) && Storage::disk('exports')->exists($export->storage_path)) {
            return;
        }

        if (! $this->allowed($export, $access)) {
            $this->failClosed($export, $auditor);

            return;
        }

        $export->update(['status' => 'running']);
        $scope = $this->scope($export);
        $family = is_string($export->scope['family'] ?? null) ? $export->scope['family'] : 'spkp';
        $breakdown = is_string($export->scope['breakdown'] ?? null) ? $export->scope['breakdown'] : 'kecamatan';
        $reveal = BoardAudience::revealIdentity($export->requester, $access, $scope->territoryIds);
        $extension = $export->kind === 'report_pdf' ? 'pdf' : 'xlsx';
        $path = 'laporan-'.$export->id.'.'.$extension;

        try {
            if ($export->kind === 'report_pdf') {
                if ($reveal) {
                    $auditor->record($export->requester, 'identity.viewed', null, 'respondents.identity.view', null, [
                        'surface' => 'pdf-antrean',
                        'family' => $family,
                        'export_id' => $export->id,
                    ]);
                }

                $bundle = $poster->forPdf($scope, $family, $breakdown, $reveal);
                $bytes = $pdf->render(
                    $scope,
                    $bundle['reports'],
                    $family,
                    $bundle['demographics'],
                    $bundle['places'],
                    $bundle['title'],
                    $bundle['respondents'],
                    BoardAudience::home($export->requester),
                );
            } else {
                $bytes = $workbook->render($poster->matrix($scope, $breakdown));
            }

            Storage::disk('exports')->put($path, $bytes);
            $export->update([
                'status' => 'completed',
                'storage_path' => $path,
                'ready_at' => now(),
            ]);
        } catch (\Throwable $throwable) {
            Storage::disk('exports')->delete($path);
            $export->update([
                'status' => 'failed',
                'storage_path' => null,
            ]);

            throw $throwable;
        }
    }

    private function allowed(ExportFile $export, EffectiveAccess $access): bool
    {
        if (! $access->allows($export->requester, $export->permission, $export->territory)) {
            return false;
        }

        $current = $access->territoryIds($export->requester, $export->permission);
        $stored = $export->scope['territory_ids'] ?? [];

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

    private function failClosed(ExportFile $export, AccessAuditor $auditor): void
    {
        if (is_string($export->storage_path)) {
            Storage::disk('exports')->delete($export->storage_path);
        }

        $export->update([
            'status' => 'failed',
            'storage_path' => null,
        ]);
        $auditor->record($export->requester, 'export.denied', $export->requester, $export->permission, $export->territory, [
            'export_id' => $export->id,
        ]);
    }

    private function scope(ExportFile $export): ReportScope
    {
        $filters = is_array($export->scope['filters'] ?? null) ? $export->scope['filters'] : [];
        $ids = array_values(array_map(fn ($id): int => (int) $id, $export->scope['territory_ids'] ?? []));
        $districtId = isset($filters['kecamatan']) && is_numeric($filters['kecamatan']) ? (int) $filters['kecamatan'] : null;
        $unitId = isset($filters['unit']) && is_numeric($filters['unit']) ? (int) $filters['unit'] : null;

        if (
            $districtId !== null
            && ! in_array($districtId, $ids, true)
            && $unitId !== null
            && in_array($unitId, $ids, true)
        ) {
            $parentId = Territory::query()->whereKey($unitId)->value('parent_id');

            if ((int) $parentId === $districtId) {
                $ids[] = $districtId;
            }
        }

        return ReportScope::make(
            authorizedTerritoryIds: $ids,
            family: is_string($export->scope['family'] ?? null) ? $export->scope['family'] : 'spkp',
            districtId: $districtId,
            unitId: $unitId,
            serviceId: isset($filters['layanan']) && is_numeric($filters['layanan']) ? (int) $filters['layanan'] : null,
            configurationId: isset($filters['konfigurasi']) && is_numeric($filters['konfigurasi']) ? (int) $filters['konfigurasi'] : null,
            versionId: isset($filters['versi']) && is_numeric($filters['versi']) ? (int) $filters['versi'] : null,
            from: is_string($filters['dari'] ?? null) ? $filters['dari'] : null,
            to: is_string($filters['sampai'] ?? null) ? $filters['sampai'] : null,
            archive: is_string($filters['arsip'] ?? null) ? $filters['arsip'] : 'semua',
        );
    }
}
