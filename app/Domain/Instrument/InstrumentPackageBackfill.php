<?php

declare(strict_types=1);

namespace App\Domain\Instrument;

use App\Models\InstrumentVersion;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi paket dari jawaban dan metadata yang sudah tersimpan.
 * Tidak mengubah teks, bobot, atau jawaban.
 */
final class InstrumentPackageBackfill
{
    public function run(): void
    {
        $this->markSlot(OfficialSkmQuestionnaire::NAME, 'spkp', 'spkp');
        $this->markSlot(PerceptionStatements::NAME, 'spak', 'spak');

        $configurations = DB::table('survey_configurations')->whereNull('instrument_package_id')->orderBy('id')->get();

        foreach ($configurations as $configuration) {
            $this->packageForConfiguration($configuration);
        }

        $submissions = DB::table('survey_submissions')->whereNull('instrument_package_id')->orderBy('id')->get();

        foreach ($submissions as $submission) {
            $packageId = DB::table('survey_configurations')->where('id', $submission->survey_configuration_id)->value('instrument_package_id');

            if ($packageId === null) {
                continue;
            }

            $expected = $this->questionIdsForPackage((int) $packageId);
            $actual = DB::table('survey_answers')->where('survey_submission_id', $submission->id)->orderBy('instrument_question_id')->pluck('instrument_question_id')->map(fn ($id): int => (int) $id)->all();
            sort($actual);
            $coverage = $expected === [] ? 'uncertain' : ($expected === $actual ? 'complete' : 'partial');

            DB::table('survey_submissions')->where('id', $submission->id)->update([
                'instrument_package_id' => $packageId,
                'answer_coverage' => $coverage,
            ]);

            DB::table('survey_answers')
                ->where('survey_submission_id', $submission->id)
                ->whereNull('instrument_version_id')
                ->orderBy('id')
                ->lazyById()
                ->each(function (object $answer): void {
                    $versionId = DB::table('instrument_questions')
                        ->join('instrument_elements', 'instrument_elements.id', '=', 'instrument_questions.instrument_element_id')
                        ->where('instrument_questions.id', $answer->instrument_question_id)
                        ->value('instrument_elements.instrument_version_id');

                    if ($versionId !== null) {
                        DB::table('survey_answers')->where('id', $answer->id)->update([
                            'instrument_version_id' => $versionId,
                        ]);
                    }
                });
        }

        $this->bindIdempotencyContext();
    }

    private function markSlot(string $name, string $family, string $slot): void
    {
        if (DB::table('instrument_versions')->where('release_slot', $slot)->exists()) {
            return;
        }

        $versionId = DB::table('instrument_versions')
            ->join('instruments', 'instruments.id', '=', 'instrument_versions.instrument_id')
            ->where('instruments.name', $name)
            ->where('instruments.family', $family)
            ->where('instruments.verification_status', 'verified')
            ->where('instrument_versions.status', '!=', 'draft')
            ->orderBy('instrument_versions.number')
            ->value('instrument_versions.id');

        if ($versionId === null) {
            return;
        }

        DB::table('instrument_versions')->where('id', $versionId)->update(['release_slot' => $slot]);
    }

    private function packageForConfiguration(object $configuration): void
    {
        $ids = [];

        if ($configuration->instrument_version_id !== null) {
            $ids[] = (int) $configuration->instrument_version_id;
        }

        $fromAnswers = DB::table('survey_answers')
            ->join('survey_submissions', 'survey_submissions.id', '=', 'survey_answers.survey_submission_id')
            ->join('instrument_questions', 'instrument_questions.id', '=', 'survey_answers.instrument_question_id')
            ->join('instrument_elements', 'instrument_elements.id', '=', 'instrument_questions.instrument_element_id')
            ->where('survey_submissions.survey_configuration_id', $configuration->id)
            ->distinct()
            ->pluck('instrument_elements.instrument_version_id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        $basis = $fromAnswers === [] ? 'anchor' : 'answers';
        $ids = array_values(array_unique([...$ids, ...$fromAnswers]));
        $anchor = $configuration->instrument_version_id === null
            ? null
            : InstrumentVersion::query()->find($configuration->instrument_version_id);

        if ($fromAnswers === [] && $anchor?->release_slot === 'spkp') {
            $spakId = DB::table('instrument_versions')
                ->where('release_slot', 'spak')
                ->where('status', '!=', 'draft')
                ->value('id');

            if ($spakId !== null) {
                $ids[] = (int) $spakId;
                $ids = array_values(array_unique($ids));
                $basis = 'official_active';
            }
        }

        if ($ids === []) {
            return;
        }

        $versions = InstrumentVersion::query()->whereIn('id', $ids)->get()->sortBy(function (InstrumentVersion $version) use ($ids): int {
            return (int) array_search($version->id, $ids, true);
        })->values();
        $package = app(InstrumentPackageCatalog::class)->create($versions, $basis, 'uncertain');
        $expected = $this->questionIdsForPackage($package->id);
        $submissionIds = DB::table('survey_submissions')->where('survey_configuration_id', $configuration->id)->pluck('id');
        $coverage = 'uncertain';

        if ($submissionIds->isNotEmpty()) {
            $coverage = 'complete';

            foreach ($submissionIds as $submissionId) {
                $actual = DB::table('survey_answers')->where('survey_submission_id', $submissionId)->pluck('instrument_question_id')->map(fn ($id): int => (int) $id)->all();
                sort($actual);

                if ($actual !== $expected) {
                    $coverage = 'partial';
                    break;
                }
            }
        }

        DB::table('instrument_packages')->where('id', $package->id)->update(['coverage_status' => $coverage]);
        DB::table('survey_configurations')->where('id', $configuration->id)->update(['instrument_package_id' => $package->id]);
    }

    private function bindIdempotencyContext(): void
    {
        $rows = DB::table('survey_idempotency_keys')->whereNull('context_hash')->orderBy('id')->get();

        foreach ($rows as $row) {
            $submission = DB::table('survey_submissions')->where('id', $row->survey_submission_id)->first();

            if ($submission === null || $submission->instrument_package_id === null) {
                continue;
            }

            $lookupKey = DB::table('respondents')->where('id', $submission->respondent_id)->value('lookup_key');

            if (! is_string($lookupKey) || $lookupKey === '') {
                continue;
            }

            DB::table('survey_idempotency_keys')->where('id', $row->id)->update([
                'survey_configuration_id' => $submission->survey_configuration_id,
                'respondent_id' => $submission->respondent_id,
                'instrument_package_id' => $submission->instrument_package_id,
                'service_id' => $submission->service_id,
                'context_hash' => hash('sha256', json_encode([
                    'configuration_id' => (int) $submission->survey_configuration_id,
                    'lookup_key' => $lookupKey,
                    'instrument_package_id' => (int) $submission->instrument_package_id,
                    'service_id' => (int) $submission->service_id,
                ], JSON_THROW_ON_ERROR)),
            ]);
        }
    }

    /**
     * @return list<int>
     */
    private function questionIdsForPackage(int $packageId): array
    {
        $ids = DB::table('instrument_package_members')
            ->join('instrument_elements', 'instrument_elements.instrument_version_id', '=', 'instrument_package_members.instrument_version_id')
            ->join('instrument_questions', 'instrument_questions.instrument_element_id', '=', 'instrument_elements.id')
            ->where('instrument_package_members.instrument_package_id', $packageId)
            ->orderBy('instrument_package_members.position')
            ->orderBy('instrument_elements.position')
            ->orderBy('instrument_questions.position')
            ->pluck('instrument_questions.id')
            ->map(fn ($id): int => (int) $id)
            ->all();
        sort($ids);

        return $ids;
    }
}
