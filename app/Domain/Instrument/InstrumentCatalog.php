<?php

declare(strict_types=1);

namespace App\Domain\Instrument;

use App\Models\Instrument;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Katalog operasional hanya SPKP id 1 dan SPAK id 2.
 * Sembilan pertanyaan yang sebelumnya ada pada SKM disimpan di SPKP.
 */
final class InstrumentCatalog
{
    public static function replace(): void
    {
        $blocked = array_filter([
            'survey_submissions' => (int) DB::table('survey_submissions')->count(),
            'survey_answers' => (int) DB::table('survey_answers')->count(),
            'survey_element_daily_summaries' => (int) DB::table('survey_element_daily_summaries')->count(),
            'survey_configurations' => (int) DB::table('survey_configurations')->count(),
        ]);

        if ($blocked !== []) {
            throw new RuntimeException('Instrumen tidak dihapus karena masih ada data survei: '.implode(', ', array_keys($blocked)).'.');
        }

        DB::transaction(function (): void {
            DB::table('instruments')->delete();
            OfficialSkmQuestionnaire::place(1);
            PerceptionStatements::install();
        });

        $next = ((int) Instrument::query()->max('id')) + 1;
        DB::statement('ALTER TABLE instruments AUTO_INCREMENT = '.$next);
    }
}
