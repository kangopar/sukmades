<?php

declare(strict_types=1);

namespace App\Domain\Instrument;

use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Sembilan pertanyaan contoh kuesioner Lampiran III PermenPANRB 14/2017.
 * Urutan mengikuti nomor pada contoh kuesioner, bukan urutan unsur 8–9 di batang tubuh.
 */
final class OfficialSkmQuestionnaire
{
    public const NAME = 'SPKP';

    public const SOURCE = 'Sembilan pertanyaan Lampiran III PermenPANRB Nomor 14 Tahun 2017 pada SPKP. Pemilik menetapkan pertanyaan ini resmi pada 14 Oktober 2026. Bobot unsur sama. Kategori mutu belum dikunci.';

    /**
     * @return list<array{label: string, prompt: string, choices: list<string>}>
     */
    public static function definitions(): array
    {
        return [
            [
                'label' => 'Persyaratan',
                'prompt' => 'Bagaimana pendapat Saudara tentang kesesuaian persyaratan pelayanan dengan jenis pelayanannya.',
                'choices' => ['Tidak sesuai', 'Kurang sesuai', 'Sesuai', 'Sangat sesuai'],
            ],
            [
                'label' => 'Sistem, mekanisme, dan prosedur',
                'prompt' => 'Bagaimana pemahaman Saudara tentang kemudahan prosedur pelayanan di unit ini.',
                'choices' => ['Tidak mudah', 'Kurang mudah', 'Mudah', 'Sangat mudah'],
            ],
            [
                'label' => 'Waktu penyelesaian',
                'prompt' => 'Bagaimana pendapat Saudara tentang kecepatan waktu dalam memberikan pelayanan.',
                'choices' => ['Tidak cepat', 'Kurang cepat', 'Cepat', 'Sangat cepat'],
            ],
            [
                'label' => 'Biaya/tarif',
                'prompt' => 'Bagaimana pendapat Saudara tentang kewajaran biaya/tarif dalam pelayanan.',
                'choices' => ['Sangat mahal', 'Cukup mahal', 'Murah', 'Gratis'],
            ],
            [
                'label' => 'Produk spesifikasi jenis pelayanan',
                'prompt' => 'Bagaimana pendapat Saudara tentang kesesuaian produk pelayanan antara yang tercantum dalam standar pelayanan dengan hasil yang diberikan.',
                'choices' => ['Tidak sesuai', 'Kurang sesuai', 'Sesuai', 'Sangat sesuai'],
            ],
            [
                'label' => 'Kompetensi pelaksana',
                'prompt' => 'Bagaimana pendapat Saudara tentang kompetensi/kemampuan petugas dalam pelayanan.',
                'choices' => ['Tidak kompeten', 'Kurang kompeten', 'Kompeten', 'Sangat kompeten'],
            ],
            [
                'label' => 'Perilaku pelaksana',
                'prompt' => 'Bagaimana pendapat Saudara tentang perilaku petugas dalam pelayanan terkait kesopanan dan keramahan.',
                'choices' => ['Tidak sopan dan ramah', 'Kurang sopan dan ramah', 'Sopan dan ramah', 'Sangat sopan dan ramah'],
            ],
            [
                'label' => 'Sarana dan prasarana',
                'prompt' => 'Bagaimana pendapat Saudara tentang kualitas sarana dan prasarana.',
                'choices' => ['Buruk', 'Cukup', 'Baik', 'Sangat baik'],
            ],
            [
                'label' => 'Penanganan pengaduan, saran, dan masukan',
                'prompt' => 'Bagaimana pendapat Saudara tentang penanganan pengaduan pengguna layanan.',
                'choices' => ['Tidak ada', 'Ada tetapi tidak berfungsi', 'Berfungsi kurang maksimal', 'Dikelola dengan baik'],
            ],
        ];
    }

    public static function place(int $id): InstrumentVersion
    {
        return DB::transaction(function () use ($id): InstrumentVersion {
            $instrument = Instrument::query()->find($id);

            if ($instrument !== null && ($instrument->family !== 'spkp' || $instrument->name !== self::NAME)) {
                throw new RuntimeException('ID instrumen '.$id.' sudah dipakai oleh data lain.');
            }

            if ($instrument === null) {
                $instrument = new Instrument;
                $instrument->id = $id;
            }

            $instrument->fill([
                'family' => 'spkp',
                'name' => self::NAME,
                'verification_status' => 'draft',
                'source_note' => self::SOURCE,
            ])->save();

            $version = self::version($instrument);
            InstrumentElement::query()->where('instrument_version_id', $version->id)->delete();
            self::writeDefinitions($version);

            EqualElementWeights::accept($instrument, $version, self::SOURCE);
            self::slot($version, 'spkp');

            return $version->load('elements.questions.options');
        });
    }

    public static function ensure(): InstrumentVersion
    {
        return DB::transaction(function (): InstrumentVersion {
            $instrument = Instrument::query()->firstOrCreate(
                ['family' => 'spkp', 'name' => self::NAME],
                [
                    'verification_status' => 'draft',
                    'source_note' => self::SOURCE,
                ],
            );
            $version = self::version($instrument);

            foreach (self::definitions() as $index => $definition) {
                $position = $index + 1;
                $element = InstrumentElement::query()->firstOrCreate(
                    ['instrument_version_id' => $version->id, 'position' => $position],
                    ['label' => $definition['label'], 'weight' => null],
                );
                $question = InstrumentQuestion::query()->firstOrCreate(
                    ['instrument_element_id' => $element->id, 'position' => 1],
                    [
                        'prompt' => $definition['prompt'],
                        'direction' => 'higher_is_better',
                    ],
                );

                foreach ($definition['choices'] as $choiceIndex => $label) {
                    InstrumentOption::query()->firstOrCreate(
                        ['instrument_question_id' => $question->id, 'position' => $choiceIndex + 1],
                        [
                            'label' => $label,
                            'icon_key' => 'ri-emotion-line',
                            'normalized_score' => $choiceIndex + 1,
                            'is_not_applicable' => false,
                        ],
                    );
                }
            }

            EqualElementWeights::accept($instrument, $version, self::SOURCE);
            self::slot($version, 'spkp');

            return $version->load('elements.questions.options');
        });
    }

    private static function slot(InstrumentVersion $version, string $slot): void
    {
        if ($version->release_slot === null) {
            $version->forceFill(['release_slot' => $slot])->save();
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function payload(): array
    {
        $version = self::ensure();
        $rows = [];

        foreach ($version->elements as $element) {
            $question = $element->questions->first();

            if (! $question instanceof InstrumentQuestion) {
                continue;
            }

            $rows[] = [
                'id' => (string) $question->id,
                'family' => 'spkp',
                'order' => $element->position,
                'title' => $element->label,
                'prompt' => $question->prompt,
                'draft' => false,
                'direction' => 'higher_is_better',
                'choices' => $question->options->map(fn (InstrumentOption $option): array => [
                    'id' => (string) $option->id,
                    'score' => (int) round((float) $option->normalized_score),
                    'label' => $option->label,
                ])->values(),
            ];
        }

        return $rows;
    }

    private static function version(Instrument $instrument): InstrumentVersion
    {
        return InstrumentVersion::query()->firstOrCreate(
            ['instrument_id' => $instrument->id, 'number' => 1],
            [
                'status' => 'draft',
                'lowest_score_requires_reason' => true,
                'reason_max_length' => 500,
                'irrelevant_policy' => 'exclude_from_denominator',
            ],
        );
    }

    private static function writeDefinitions(InstrumentVersion $version): void
    {
        foreach (self::definitions() as $index => $definition) {
            $element = InstrumentElement::query()->create([
                'instrument_version_id' => $version->id,
                'position' => $index + 1,
                'label' => $definition['label'],
                'weight' => null,
            ]);
            $question = InstrumentQuestion::query()->create([
                'instrument_element_id' => $element->id,
                'position' => 1,
                'prompt' => $definition['prompt'],
                'direction' => 'higher_is_better',
            ]);

            foreach ($definition['choices'] as $choiceIndex => $label) {
                InstrumentOption::query()->create([
                    'instrument_question_id' => $question->id,
                    'position' => $choiceIndex + 1,
                    'label' => $label,
                    'icon_key' => 'ri-emotion-line',
                    'normalized_score' => $choiceIndex + 1,
                    'is_not_applicable' => false,
                ]);
            }
        }
    }
}
