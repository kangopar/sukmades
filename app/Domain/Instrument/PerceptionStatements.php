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
 * Lima pernyataan yang diisi pemilik pada 14 Oktober 2026.
 * Penetapan pemilik bukan pencocokan lampiran yang belum terbaca.
 */
final class PerceptionStatements
{
    public const NAME = 'SPAK';

    public const SOURCE = 'Lima pernyataan SPAK ditetapkan pemilik sebagai pertanyaan resmi pada 14 Oktober 2026. Belum dicocokkan ke lampiran yang belum terbaca. Bobot unsur sama. Kategori mutu belum dikunci.';

    /**
     * @return list<array{label: string, prompt: string}>
     */
    public static function definitions(): array
    {
        return [
            [
                'label' => 'Diskriminasi Pelayanan',
                'prompt' => 'Tidak ada praktik diskriminasi (membeda-bedakan suku, ras, agama, atau status sosial) oleh petugas dalam memberikan pelayanan di unit ini.',
            ],
            [
                'label' => 'Kecurangan Prosedur / Pelayanan di Luar Ketentuan',
                'prompt' => 'Tidak ada pelayanan di luar prosedur resmi atau bentuk kecurangan pelayanan lainnya pada unit layanan ini.',
            ],
            [
                'label' => 'Penerimaan Imbalan (Gratifikasi/Suap)',
                'prompt' => 'Petugas pelayanan tidak menerima imbalan uang, barang, atau fasilitas lainnya di luar ketentuan yang berlaku dari pengguna layanan.',
            ],
            [
                'label' => 'Pungutan Liar (Pungli)',
                'prompt' => 'Tidak ada pungutan liar (pungli) atau biaya tambahan tidak resmi di luar tarif yang telah ditentukan pada unit layanan ini.',
            ],
            [
                'label' => 'Percaloan / Perantara Tidak Resmi',
                'prompt' => 'Tidak ada praktik percaloan atau penggunaan perantara tidak resmi dalam pengurusan layanan di unit ini.',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function choices(): array
    {
        return ['Sangat Tidak Setuju', 'Kurang Setuju', 'Setuju', 'Sangat Setuju'];
    }

    public static function install(): void
    {
        DB::transaction(function (): void {
            self::write(2, 'spak', 'SPAK');
        });
    }

    public static function ensure(): InstrumentVersion
    {
        return DB::transaction(function (): InstrumentVersion {
            $instrument = Instrument::query()->firstOrCreate(
                ['family' => 'spak', 'name' => 'SPAK'],
                [
                    'verification_status' => 'draft',
                    'source_note' => self::SOURCE,
                ],
            );
            $version = self::version($instrument);

            if ($version->elements()->doesntExist()) {
                self::fill($version);
            }

            EqualElementWeights::accept($instrument, $version, self::SOURCE);
            self::slot($version, 'spak');

            return $version->load('elements.questions.options');
        });
    }

    private static function write(int $id, string $family, string $name): void
    {
        $instrument = Instrument::query()->find($id);

        if ($instrument !== null && ($instrument->family !== $family || $instrument->name !== $name)) {
            throw new RuntimeException('ID instrumen '.$id.' sudah dipakai oleh data lain.');
        }

        if ($instrument === null) {
            $instrument = new Instrument;
            $instrument->id = $id;
        }

        $instrument->fill([
            'family' => $family,
            'name' => $name,
            'verification_status' => 'draft',
            'source_note' => self::SOURCE,
        ])->save();

        $version = self::version($instrument);
        InstrumentElement::query()->where('instrument_version_id', $version->id)->delete();
        self::fill($version);
        EqualElementWeights::accept($instrument, $version, self::SOURCE);
        self::slot($version, 'spak');
    }

    private static function slot(InstrumentVersion $version, string $slot): void
    {
        if ($version->release_slot === null) {
            $version->forceFill(['release_slot' => $slot])->save();
        }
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

    private static function fill(InstrumentVersion $version): void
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

            foreach (self::choices() as $choiceIndex => $label) {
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
