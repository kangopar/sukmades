<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\SurveyConfiguration;
use Illuminate\Support\Facades\DB;

/**
 * Konfigurasi tercapai bila responden unik terhitung sudah mencapai target unik.
 * Target kosong atau nol tidak pernah tercapai.
 */
final class AchievedConfigurations
{
    /**
     * @return list<int>
     */
    public function ids(ReportScope $scope): array
    {
        if ($scope->territoryIds === []) {
            return [];
        }

        $query = SurveyConfiguration::query();

        if ($scope->archive === 'arsip') {
            $query->onlyTrashed();
        } elseif ($scope->archive === 'semua') {
            $query->withTrashed();
        }

        $configurations = $query
            ->whereIn('territory_id', $scope->territoryIds)
            ->when($scope->unitId !== null, fn ($inner) => $inner->where('territory_id', $scope->unitId))
            ->when($scope->configurationId !== null, fn ($inner) => $inner->whereKey($scope->configurationId))
            ->when($scope->serviceId !== null, function ($inner) use ($scope): void {
                $inner->whereIn('id', function ($sub) use ($scope): void {
                    $sub->from('survey_configuration_services')
                        ->select('survey_configuration_id')
                        ->where('service_id', $scope->serviceId);
                });
            })
            ->get(['id', 'target_unique']);

        if ($configurations->isEmpty()) {
            return [];
        }

        $configIds = $configurations->pluck('id')->map(fn ($id): int => (int) $id)->all();
        $generation = app(ActiveProjection::class)->id();
        $uniques = $generation === null
            ? DB::table('survey_submissions')
                ->whereIn('survey_configuration_id', $configIds)
                ->where('contribution_state', 'counted')
                ->selectRaw('survey_configuration_id, COUNT(DISTINCT respondent_id) as unique_respondents')
                ->groupBy('survey_configuration_id')
                ->pluck('unique_respondents', 'survey_configuration_id')
            : (count($configIds) > 40
                ? DB::table('survey_report_respondents')
                    ->forceIndex('report_respondent_generation_config_count_index')
                    ->where('generation_id', $generation)
                    ->where('valid_submission_count', '>', 0)
                    ->selectRaw('survey_configuration_id, COUNT(*) as unique_respondents')
                    ->groupBy('survey_configuration_id')
                    ->pluck('unique_respondents', 'survey_configuration_id')
                    ->filter(function ($value, $id) use ($configIds): bool {
                        return in_array((int) $id, $configIds, true);
                    })
                : DB::table('survey_report_respondents')
                    ->where('generation_id', $generation)
                    ->where('valid_submission_count', '>', 0)
                    ->whereIn('survey_configuration_id', $configIds)
                    ->selectRaw('survey_configuration_id, COUNT(*) as unique_respondents')
                    ->groupBy('survey_configuration_id')
                    ->pluck('unique_respondents', 'survey_configuration_id'));
        $ids = [];

        foreach ($configurations as $configuration) {
            $target = (int) $configuration->target_unique;
            $unique = (int) ($uniques[$configuration->id] ?? 0);

            if ($target > 0 && $unique >= $target) {
                $ids[] = (int) $configuration->id;
            }
        }

        return $ids;
    }
}
