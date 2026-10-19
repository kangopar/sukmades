<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Instrument\InstrumentCatalog;
use App\Models\Instrument;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Menghapus data uji dan pengisian survei, lalu menata ulang master operasional.
 * Kabupaten Banyuwangi menjadi territory id 1. Katalog domisili nasional tidak dihapus.
 */
class OperationalMasterSeeder extends Seeder
{
    private const SAMPLE_USERNAMES = ['admin_kecamatan', 'admin_desa', 'reviewer', 'pimpinan', 'auditor'];

    private const LOCAL_PASSWORD = 'P@ssword123';

    public function run(): void
    {
        $this->clearSurveyResponses();
        $this->clearSampleOperations();
        $this->compactTerritories();
        InstrumentCatalog::replace();
        $this->resetLocalPasswords();
    }

    private function clearSurveyResponses(): void
    {
        DB::table('feedback_cases')->delete();
        DB::table('feedback_ingest_receipts')->delete();
        DB::table('survey_projection_receipts')->delete();
        DB::table('survey_element_daily_summaries')->delete();
        DB::table('survey_report_respondents')->delete();
        DB::table('report_snapshots')->delete();
        DB::table('survey_idempotency_keys')->delete();
        DB::table('survey_outbox_events')->delete();
        DB::table('survey_answers')->delete();
        DB::table('survey_submissions')->delete();
        DB::table('survey_participation_guards')->delete();
        DB::table('respondent_profiles')->delete();
        DB::table('respondents')->delete();
        DB::table('survey_projection_cursors')->update([
            'high_water_event_id' => null,
            'cutoff_event_id' => null,
            'rebuilding' => false,
        ]);
    }

    private function clearSampleOperations(): void
    {
        DB::table('survey_configuration_services')->delete();
        DB::table('survey_configurations')->delete();
        DB::table('services')->whereIn('name', ['contoh', 'asdasdasd'])->delete();

        Instrument::query()
            ->where('name', 'like', '%contoh')
            ->delete();

        $uji = Territory::query()->where('code', 'KAB-UJI')->first();

        if ($uji !== null) {
            $uji->delete();
        }

        User::query()->whereIn('username', self::SAMPLE_USERNAMES)->delete();
    }

    private function compactTerritories(): void
    {
        $current = Territory::query()->whereKey(1)->value('code');

        if ($current === 'KAB-BANYUWANGI') {
            return;
        }

        $ordered = [];
        $roots = Territory::query()->whereNull('parent_id')->get()->sortBy(
            fn (Territory $territory): string => $territory->code === 'KAB-BANYUWANGI' ? '0' : $territory->code,
        );

        foreach ($roots as $root) {
            $this->collect($root, $ordered);
        }

        $map = [];

        foreach (array_values($ordered) as $index => $oldId) {
            $map[$oldId] = $index + 1;
        }

        if ($map === [] || $map === array_combine(array_keys($map), array_keys($map))) {
            return;
        }

        $offset = 1000000;
        $references = $this->territoryReferences();
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            DB::table('territories')->update([
                'id' => DB::raw('id + '.$offset),
                'parent_id' => DB::raw('CASE WHEN parent_id IS NULL THEN NULL ELSE parent_id + '.$offset.' END'),
            ]);

            foreach ($references as [$table, $column]) {
                DB::table($table)->whereNotNull($column)->update([
                    $column => DB::raw('`'.$column.'` + '.$offset),
                ]);
            }

            foreach ($map as $old => $new) {
                DB::table('territories')->where('id', $old + $offset)->update(['id' => $new]);
                DB::table('territories')->where('parent_id', $old + $offset)->update(['parent_id' => $new]);

                foreach ($references as [$table, $column]) {
                    DB::table($table)->where($column, $old + $offset)->update([$column => $new]);
                }
            }

            DB::statement('ALTER TABLE territories AUTO_INCREMENT = '.(max($map) + 1));
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }

    /**
     * @param  list<int>  $ordered
     */
    private function collect(Territory $territory, array &$ordered): void
    {
        $ordered[] = $territory->id;
        $children = Territory::query()
            ->where('parent_id', $territory->id)
            ->orderBy('kind')
            ->orderBy('name')
            ->get();

        foreach ($children as $child) {
            $this->collect($child, $ordered);
        }
    }

    /**
     * @return list<array{0: string, 1: string}>
     */
    private function territoryReferences(): array
    {
        $rows = DB::select(
            'SELECT k.TABLE_NAME AS table_name, k.COLUMN_NAME AS column_name
             FROM information_schema.KEY_COLUMN_USAGE k
             WHERE k.TABLE_SCHEMA = DATABASE()
               AND k.REFERENCED_TABLE_NAME = ?
               AND k.REFERENCED_COLUMN_NAME = ?
               AND NOT (k.TABLE_NAME = ? AND k.COLUMN_NAME = ?)',
            ['territories', 'id', 'territories', 'parent_id'],
        );

        return array_map(
            fn (object $row): array => [(string) $row->table_name, (string) $row->column_name],
            $rows,
        );
    }

    private function resetLocalPasswords(): void
    {
        User::query()->orderBy('id')->each(function (User $user): void {
            $user->forceFill(['password' => self::LOCAL_PASSWORD])->save();
        });
    }
}
