<?php

namespace Database\Seeders;

use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\ServiceType;
use Illuminate\Database\Seeder;

class MasterCatalogSeeder extends Seeder
{
    public function run(): void
    {
        ServiceType::query()->firstOrCreate(
            ['code' => 'UMUM'],
            ['name' => 'Layanan umum', 'is_active' => true],
        );

        foreach (['skm' => 'SKM', 'spkp' => 'SPKP', 'spak' => 'SPAK'] as $family => $label) {
            $instrument = Instrument::query()->firstOrCreate(
                ['family' => $family, 'name' => $label.' contoh'],
                [
                    'verification_status' => 'draft',
                    'source_note' => 'Contoh aplikasi. Bukan naskah resmi. D-012 dan lampiran instrumen masih terbuka.',
                ],
            );

            $version = InstrumentVersion::query()->firstOrCreate(
                ['instrument_id' => $instrument->id, 'number' => 1],
                [
                    'status' => 'draft',
                    'lowest_score_requires_reason' => true,
                    'reason_max_length' => 500,
                    'irrelevant_policy' => 'exclude_from_denominator',
                    'weight' => null,
                ],
            );

            $element = InstrumentElement::query()->firstOrCreate(
                ['instrument_version_id' => $version->id, 'position' => 1],
                ['label' => 'Unsur contoh, bukan unsur resmi', 'weight' => null],
            );

            $question = InstrumentQuestion::query()->firstOrCreate(
                ['instrument_element_id' => $element->id, 'position' => 1],
                [
                    'prompt' => 'Contoh pertanyaan '.$label.'. Bukan naskah resmi.',
                    'direction' => 'higher_is_better',
                ],
            );

            $options = [
                ['Sangat tidak baik', 'ri-emotion-unhappy-line', 1],
                ['Kurang baik', 'ri-emotion-sad-line', 2],
                ['Baik', 'ri-emotion-happy-line', 3],
                ['Sangat baik', 'ri-emotion-laugh-line', 4],
            ];

            foreach ($options as $position => [$optionLabel, $icon, $score]) {
                InstrumentOption::query()->firstOrCreate(
                    ['instrument_question_id' => $question->id, 'position' => $position + 1],
                    [
                        'label' => $optionLabel,
                        'icon_key' => $icon,
                        'normalized_score' => $score,
                    ],
                );
            }
        }
    }
}
