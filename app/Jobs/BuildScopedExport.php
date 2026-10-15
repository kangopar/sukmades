<?php

namespace App\Jobs;

use App\Domain\Access\AccessAuditor;
use App\Domain\Access\EffectiveAccess;
use App\Domain\Reporting\ReportComposer;
use App\Models\ExportFile;
use App\Models\Respondent;
use App\Models\SurveyConfiguration;
use App\Models\SurveySubmission;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class BuildScopedExport implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $exportId) {}

    public function handle(EffectiveAccess $access, AccessAuditor $auditor, ?ReportComposer $reports = null): void
    {
        $reports ??= app(ReportComposer::class);
        $export = ExportFile::query()->with(['requester', 'territory'])->find($this->exportId);

        if ($export === null || $export->requester === null) {
            return;
        }

        if (! $access->allows($export->requester, $export->permission, $export->territory)) {
            $this->deny($export, $auditor);

            return;
        }

        $path = $export->id.'.csv';
        Storage::disk('exports')->put($path, $export->kind === 'identity'
            ? $this->identityCsv($this->territoryIds($export))
            : $this->aggregateCsv($reports, $this->territoryIds($export)));

        $export->update([
            'status' => 'ready',
            'storage_path' => $path,
            'ready_at' => now(),
        ]);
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
     * @return list<int>
     */
    private function territoryIds(ExportFile $export): array
    {
        $stored = $export->scope['territory_ids'] ?? null;

        if (is_array($stored) && $stored !== []) {
            return array_map(intval(...), $stored);
        }

        return [(int) $export->territory_id];
    }

    /**
     * @param  list<int>  $territoryIds
     */
    private function aggregateCsv(ReportComposer $reports, array $territoryIds): string
    {
        $lines = ['keluarga,pengiriman_valid,responden_unik,pengiriman_dibatalkan,cutoff,kesegaran,unsur,skor,jawaban_valid,nrr'];

        foreach (['skm', 'spkp', 'spak'] as $family) {
            $report = $reports->compose($territoryIds, $family);
            $lines[] = implode(',', [
                $report['family'],
                $report['valid_submissions'],
                $report['unique_respondents'],
                $report['cancelled_submissions'],
                $report['cutoff_event_id'] ?? '',
                $report['freshness'],
                '',
                '',
                '',
                '',
            ]);

            foreach ($report['elements'] as $element) {
                $lines[] = implode(',', [
                    $report['family'],
                    '',
                    '',
                    '',
                    '',
                    '',
                    '"'.str_replace('"', '""', (string) $element['label']).'"',
                    $element['score_sum'],
                    $element['valid_answer_count'],
                    $element['nrr'] ?? '',
                ]);
            }
        }

        return implode("\n", $lines)."\n";
    }

    /**
     * @param  list<int>  $territoryIds
     */
    private function identityCsv(array $territoryIds): string
    {
        $configurationIds = SurveyConfiguration::query()->whereIn('territory_id', $territoryIds)->pluck('id');
        $respondentIds = SurveySubmission::query()->whereIn('survey_configuration_id', $configurationIds)->distinct()->pluck('respondent_id');
        $lines = ['responden_internal,bukti'];

        foreach (Respondent::query()->whereIn('id', $respondentIds)->orderBy('id')->get(['id', 'proof_status']) as $respondent) {
            $lines[] = $respondent->id.','.$respondent->proof_status;
        }

        return implode("\n", $lines)."\n";
    }
}
