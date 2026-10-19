<?php

declare(strict_types=1);

namespace App\Domain\Instrument;

use App\Domain\Master\OperationalAuditor;
use App\Models\Instrument;
use App\Models\InstrumentElement;
use App\Models\InstrumentOption;
use App\Models\InstrumentPackageMember;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\SurveyAnswer;
use App\Models\SurveyConfiguration;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

final class InstrumentWorkflow
{
    public const POLICY = 'one-question-per-element';

    public const IRRELEVANT_POLICY = 'exclude_from_denominator';

    /**
     * @var array<string, string>
     */
    public const EMOTES = [
        'ri-emotion-unhappy-line' => 'Tidak baik',
        'ri-emotion-normal-line' => 'Kurang baik',
        'ri-emotion-happy-line' => 'Baik',
        'ri-emotion-laugh-line' => 'Sangat baik',
        'ri-emotion-line' => 'Emosi',
        'ri-subtract-line' => 'Tidak relevan',
    ];

    public function __construct(private OperationalAuditor $auditor) {}

    public function createDraft(User $actor, string $family): InstrumentVersion
    {
        if (! in_array($family, ['spkp', 'spak'], true)) {
            PanelToast::reject('family', 'Katalog resmi hanya SPKP dan SPAK.');
        }

        return DB::transaction(function () use ($actor, $family): InstrumentVersion {
            $instrument = Instrument::query()->where('family', $family)->orderBy('id')->lockForUpdate()->first();

            if (! $instrument instanceof Instrument) {
                PanelToast::reject('family', 'Keluarga resmi belum terpasang.');
            }

            $version = $this->insertVersion($instrument, null);
            $element = $version->elements()->create([
                'position' => 1,
                'label' => 'Unsur belum diisi',
                'weight' => null,
            ]);
            $question = $element->questions()->create([
                'position' => 1,
                'prompt' => '',
                'direction' => 'higher_is_better',
            ]);
            $this->storeOptions($question, [
                ['label' => 'Belum diisi', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 1, 'is_not_applicable' => false],
                ['label' => 'Belum diisi', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 2, 'is_not_applicable' => false],
            ]);
            $this->auditor->record($actor, 'instrument.draft_created', null, 'instrument_version', $version->id, [
                'family' => $family,
            ]);

            return $version;
        });
    }

    public function cloneVersion(User $actor, InstrumentVersion $source): InstrumentVersion
    {
        return DB::transaction(function () use ($actor, $source): InstrumentVersion {
            $locked = $this->lockVersion($source);
            $locked->load('instrument', 'elements.questions.options');
            $copy = $this->insertVersion($locked->instrument, $locked->id);
            $copy->forceFill([
                'scoring_policy' => $locked->scoring_policy,
                'lowest_score_requires_reason' => $locked->lowest_score_requires_reason,
                'reason_max_length' => $locked->reason_max_length,
                'irrelevant_policy' => $locked->irrelevant_policy,
                'weight' => $locked->weight,
            ])->save();

            foreach ($locked->elements as $element) {
                $copiedElement = $copy->elements()->create([
                    'position' => $element->position,
                    'label' => $element->label,
                    'weight' => $element->weight,
                ]);

                foreach ($element->questions as $question) {
                    $copiedQuestion = $copiedElement->questions()->create([
                        'position' => $question->position,
                        'prompt' => $question->prompt,
                        'direction' => $question->direction,
                    ]);

                    foreach ($question->options as $option) {
                        $copiedQuestion->options()->create([
                            'position' => $option->position,
                            'label' => $option->label,
                            'icon_key' => $option->icon_key,
                            'normalized_score' => $option->normalized_score,
                            'is_not_applicable' => $option->is_not_applicable,
                        ]);
                    }
                }
            }

            $this->auditor->record($actor, 'instrument.version_cloned', null, 'instrument_version', $copy->id, [
                'cloned_from_id' => $locked->id,
            ]);

            return $copy;
        });
    }

    /**
     * @param  array{prompt: string, direction: string, options: list<array<string, mixed>>}  $data
     */
    public function saveQuestion(User $actor, InstrumentQuestion $question, array $data): void
    {
        $options = $this->validatedOptions($data['options']);
        $direction = $this->direction($data['direction']);
        $prompt = trim(strip_tags($data['prompt']));

        if (mb_strlen($prompt) > 1000) {
            PanelToast::reject('prompt', 'Pertanyaan terlalu panjang.');
        }

        DB::transaction(function () use ($actor, $question, $prompt, $direction, $options): void {
            $version = $this->lockVersion($question->element->version);
            $this->assertEditable($version);
            $question->update([
                'prompt' => $prompt,
                'direction' => $direction,
            ]);
            $question->options()->delete();
            $this->storeOptions($question, $options);
            $this->auditor->record($actor, 'instrument.question_updated', null, 'instrument_question', $question->id, [
                'instrument_version_id' => $version->id,
            ]);
        });
    }

    /**
     * @param  list<array{id: int, label: string, weight: mixed}>  $rows
     */
    public function saveElements(User $actor, InstrumentVersion $version, array $rows): void
    {
        DB::transaction(function () use ($actor, $version, $rows): void {
            $locked = $this->lockVersion($version);
            $this->assertEditable($locked);
            $elements = $locked->elements()->get()->keyBy('id');

            if ($elements->count() !== count($rows)) {
                PanelToast::reject('elements', 'Seluruh unsur versi ini harus dikirim bersama.');
            }

            $seen = [];
            $planned = [];

            foreach (array_values($rows) as $index => $row) {
                $element = $elements->get((int) $row['id']);

                if (! $element instanceof InstrumentElement || isset($seen[$element->id])) {
                    PanelToast::reject('elements', 'Unsur tidak termasuk versi ini.');
                }

                $seen[$element->id] = true;
                $label = trim(strip_tags((string) $row['label']));

                if ($label === '' || mb_strlen($label) > 150 || ! $this->readable($label)) {
                    PanelToast::reject('elements', 'Nama unsur harus dapat dibaca.');
                }

                $weight = $row['weight'];
                $stored = null;

                if ($weight !== null && $weight !== '') {
                    if (! is_numeric($weight) || bccomp((string) $weight, '0', 4) < 0 || bccomp((string) $weight, '1', 4) > 0) {
                        PanelToast::reject('elements', 'Bobot unsur berada di antara 0 dan 1.');
                    }

                    $stored = bcadd((string) $weight, '0', 4);
                }

                $element->update(['position' => 1000 + $index]);
                $planned[] = [$element, $label, $stored];
            }

            foreach ($planned as $index => [$element, $label, $stored]) {
                $element->update([
                    'position' => $index + 1,
                    'label' => $label,
                    'weight' => $stored,
                ]);
            }

            $this->auditor->record($actor, 'instrument.reordered', null, 'instrument_version', $locked->id, []);
        });
    }

    public function addElement(User $actor, InstrumentVersion $version): InstrumentElement
    {
        return DB::transaction(function () use ($actor, $version): InstrumentElement {
            $locked = $this->lockVersion($version);
            $this->assertEditable($locked);
            $position = (int) $locked->elements()->max('position') + 1;
            $element = $locked->elements()->create([
                'position' => $position,
                'label' => 'Unsur belum diisi',
                'weight' => null,
            ]);
            $question = $element->questions()->create([
                'position' => 1,
                'prompt' => '',
                'direction' => 'higher_is_better',
            ]);
            $this->storeOptions($question, [
                ['label' => 'Belum diisi', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 1, 'is_not_applicable' => false],
                ['label' => 'Belum diisi', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 2, 'is_not_applicable' => false],
            ]);
            $this->auditor->record($actor, 'instrument.element_added', null, 'instrument_element', $element->id, [
                'instrument_version_id' => $locked->id,
            ]);

            return $element;
        });
    }

    public function addQuestion(User $actor, InstrumentElement $element): InstrumentQuestion
    {
        return DB::transaction(function () use ($actor, $element): InstrumentQuestion {
            $version = $this->lockVersion($element->version);
            $this->assertEditable($version);
            $position = (int) $element->questions()->max('position') + 1;
            $question = $element->questions()->create([
                'position' => $position,
                'prompt' => '',
                'direction' => 'higher_is_better',
            ]);
            $this->storeOptions($question, [
                ['label' => 'Belum diisi', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 1, 'is_not_applicable' => false],
                ['label' => 'Belum diisi', 'icon_key' => 'ri-emotion-line', 'normalized_score' => 2, 'is_not_applicable' => false],
            ]);
            $this->auditor->record($actor, 'instrument.question_added', null, 'instrument_question', $question->id, [
                'instrument_version_id' => $version->id,
            ]);

            return $question;
        });
    }

    public function savePolicy(User $actor, InstrumentVersion $version, bool $reasonRequired, int $reasonMaxLength): void
    {
        if ($reasonMaxLength < 20 || $reasonMaxLength > 1000) {
            PanelToast::reject('reason_max_length', 'Panjang alasan berada di antara 20 dan 1000.');
        }

        DB::transaction(function () use ($actor, $version, $reasonRequired, $reasonMaxLength): void {
            $locked = $this->lockVersion($version);
            $this->assertEditable($locked);
            $locked->update([
                'lowest_score_requires_reason' => $reasonRequired,
                'reason_max_length' => $reasonMaxLength,
            ]);
            $this->auditor->record($actor, 'instrument.policy_updated', null, 'instrument_version', $locked->id, []);
        });
    }

    public function submit(User $actor, InstrumentVersion $version): void
    {
        DB::transaction(function () use ($actor, $version): void {
            $locked = $this->lockVersion($version);
            $this->assertEditable($locked);
            $locked->update(['status' => 'in_review', 'review_note' => null]);
            $this->auditor->record($actor, 'instrument.submitted', null, 'instrument_version', $locked->id, []);
        });
    }

    public function review(User $actor, InstrumentVersion $version, string $decision, string $note): void
    {
        $clean = trim(preg_replace('/\s+/u', ' ', strip_tags($note)) ?? '');

        if (! in_array($decision, ['approved', 'revision'], true)) {
            PanelToast::reject('decision', 'Keputusan tinjauan tidak sah.');
        }

        if ($decision === 'revision' && ($clean === '' || mb_strlen($clean) > 2000)) {
            PanelToast::reject('review_note', 'Catatan revisi wajib diisi.');
        }

        DB::transaction(function () use ($actor, $version, $decision, $clean): void {
            $locked = $this->lockVersion($version);

            if ($locked->status !== 'in_review') {
                PanelToast::reject('status', 'Hanya versi yang sedang ditinjau yang dapat diputuskan.');
            }

            $locked->update([
                'status' => $decision === 'approved' ? 'approved' : 'revision_requested',
                'review_note' => $clean === '' ? null : $clean,
            ]);
            $this->auditor->record($actor, 'instrument.reviewed', null, 'instrument_version', $locked->id, [
                'decision' => $decision,
            ]);
        });
    }

    public function activate(User $actor, InstrumentVersion $version): void
    {
        DB::transaction(function () use ($actor, $version): void {
            $locked = $this->lockVersion($version);
            $locked->load('instrument', 'elements.questions.options');

            if ($locked->status === 'frozen' || $locked->frozen_at !== null) {
                PanelToast::reject('status', 'Versi ini sudah aktif.');
            }

            if ($locked->status === 'archived') {
                PanelToast::reject('status', 'Versi arsip tidak dapat diaktifkan.');
            }

            if ($locked->status !== 'approved') {
                PanelToast::reject('status', 'Hanya versi yang disetujui yang dapat diaktifkan.');
            }

            if ($locked->source_verification !== 'regulator_matched') {
                PanelToast::reject('status', 'Persetujuan pemilik tidak memverifikasi sumber regulator. Slot rilis resmi belum dapat diambil.');
            }

            $family = $locked->instrument->family;

            if (! in_array($family, ['spkp', 'spak'], true)) {
                PanelToast::reject('status', 'Hanya keluarga SPKP dan SPAK yang memiliki slot rilis.');
            }

            $this->assertActivatable($locked);
            $holder = InstrumentVersion::query()->where('release_slot', $family)->lockForUpdate()->first();

            if ($holder instanceof InstrumentVersion && $holder->id !== $locked->id) {
                $holder->forceFill([
                    'release_slot' => null,
                    'status' => 'archived',
                ])->save();
            }

            try {
                $locked->forceFill([
                    'status' => 'frozen',
                    'frozen_at' => now(),
                    'release_slot' => $family,
                ])->save();
            } catch (UniqueConstraintViolationException) {
                PanelToast::reject('status', 'Slot rilis sudah diambil versi lain.');
            }

            $this->auditor->record($actor, 'instrument.activated', null, 'instrument_version', $locked->id, [
                'release_slot' => $family,
            ]);
        });
    }

    public function archive(User $actor, InstrumentVersion $version): void
    {
        DB::transaction(function () use ($actor, $version): void {
            $locked = $this->lockVersion($version);

            if ($locked->status === 'archived') {
                PanelToast::reject('status', 'Versi ini sudah diarsipkan.');
            }

            if (! in_array($locked->status, ['frozen', 'approved'], true)) {
                PanelToast::reject('status', 'Hanya versi aktif atau disetujui yang diarsipkan. Draf yang belum terpakai dihapus.');
            }

            $locked->forceFill([
                'status' => 'archived',
                'release_slot' => null,
            ])->save();
            $this->auditor->record($actor, 'instrument.archived', null, 'instrument_version', $locked->id, []);
        });
    }

    public function destroyDraft(User $actor, InstrumentVersion $version): void
    {
        DB::transaction(function () use ($actor, $version): void {
            $locked = $this->lockVersion($version);
            $this->assertEditable($locked);

            if ($this->referenced($locked)) {
                PanelToast::reject('status', 'Versi yang sudah dipakai tidak dihapus. Buat revisi.');
            }

            $id = $locked->id;
            $locked->delete();
            $this->auditor->record($actor, 'instrument.draft_deleted', null, 'instrument_version', $id, []);
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function preview(InstrumentVersion $version): array
    {
        $version->load('instrument', 'elements.questions.options');
        $questions = [];

        foreach ($version->elements as $element) {
            foreach ($element->questions as $question) {
                $options = [];

                foreach ($question->options as $option) {
                    $options[] = [
                        'label' => $option->label,
                        'readable_label' => $this->readableLabel($option->label, $option->icon_key),
                        'icon_key' => $option->icon_key,
                        'score' => $option->is_not_applicable ? null : (string) $option->normalized_score,
                        'not_applicable' => (bool) $option->is_not_applicable,
                    ];
                }

                $questions[] = [
                    'element' => $element->label,
                    'prompt' => $question->prompt,
                    'options' => $options,
                ];
            }
        }

        return [
            'family' => strtoupper($version->instrument->family),
            'number' => $version->number,
            'reason_required' => (bool) $version->lowest_score_requires_reason,
            'reason_max_length' => (int) $version->reason_max_length,
            'questions' => $questions,
        ];
    }

    /**
     * @return array{left: array<string, mixed>, right: array<string, mixed>}
     */
    public function compare(InstrumentVersion $left, InstrumentVersion $right): array
    {
        return [
            'left' => $this->snapshot($left),
            'right' => $this->snapshot($right),
        ];
    }

    private function insertVersion(Instrument $instrument, ?int $clonedFromId): InstrumentVersion
    {
        Instrument::query()->whereKey($instrument->id)->lockForUpdate()->first();
        $number = (int) InstrumentVersion::query()->where('instrument_id', $instrument->id)->max('number') + 1;

        return $instrument->versions()->create([
            'number' => $number,
            'status' => 'draft',
            'source_verification' => 'unverified',
            'cloned_from_id' => $clonedFromId,
            'scoring_policy' => self::POLICY,
            'lowest_score_requires_reason' => true,
            'reason_max_length' => 500,
            'irrelevant_policy' => self::IRRELEVANT_POLICY,
            'frozen_at' => null,
        ]);
    }

    private function lockVersion(InstrumentVersion $version): InstrumentVersion
    {
        $locked = InstrumentVersion::query()->whereKey($version->id)->lockForUpdate()->first();

        if (! $locked instanceof InstrumentVersion) {
            PanelToast::reject('status', 'Versi instrumen tidak ditemukan.');
        }

        return $locked;
    }

    private function assertEditable(InstrumentVersion $version): void
    {
        if ($version->isFrozen() || $version->status === 'archived' || ! $version->isEditable()) {
            PanelToast::reject('prompt', 'Versi yang sudah dipakai, ditinjau, atau diarsipkan tidak diubah. Buat revisi.');
        }
    }

    private function assertActivatable(InstrumentVersion $version): void
    {
        if ($version->scoring_policy !== self::POLICY || $version->irrelevant_policy !== self::IRRELEVANT_POLICY) {
            PanelToast::reject('status', 'Kebijakan skor versi ini belum didukung mesin hitung.');
        }

        if ($version->elements->isEmpty()) {
            PanelToast::reject('status', 'Versi belum memiliki unsur.');
        }

        $sum = '0.0000';

        foreach ($version->elements as $element) {
            if ($element->questions->count() !== 1) {
                PanelToast::reject('status', 'Mesin hitung hanya mendukung satu pertanyaan per unsur. Beberapa pertanyaan pada satu unsur belum dapat diaktifkan.');
            }

            if ($element->weight === null || $element->weight === '') {
                PanelToast::reject('status', 'Setiap unsur wajib memiliki bobot sebelum diaktifkan.');
            }

            $sum = bcadd($sum, (string) $element->weight, 4);
            $question = $element->questions->first();

            if (! $question instanceof InstrumentQuestion || trim($question->prompt) === '') {
                PanelToast::reject('status', 'Pertanyaan belum lengkap.');
            }

            if ($question->direction !== 'higher_is_better') {
                PanelToast::reject('status', 'Arah skor selain semakin tinggi semakin baik belum didukung mesin hitung.');
            }

            $this->assertActivationOptions($question);
        }

        if (bccomp($sum, '1.0000', 4) !== 0) {
            PanelToast::reject('status', 'Jumlah bobot unsur harus 1.');
        }
    }

    private function assertActivationOptions(InstrumentQuestion $question): void
    {
        $scored = 0;
        $notApplicable = 0;

        foreach ($question->options as $option) {
            if (! $this->readable($option->label)) {
                PanelToast::reject('status', 'Setiap emote wajib memiliki label yang dapat dibaca.');
            }

            if ($option->is_not_applicable) {
                $notApplicable++;

                continue;
            }

            $scored++;
            $score = (float) $option->normalized_score;

            if ($score < 1 || $score > 4) {
                PanelToast::reject('status', 'Skor pilihan berada di antara 1 dan 4.');
            }
        }

        if ($scored < 2 || $notApplicable > 1) {
            PanelToast::reject('status', 'Pertanyaan wajib memiliki sedikitnya dua pilihan berskor dan paling banyak satu pilihan tidak relevan.');
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return list<array{label: string, icon_key: string, normalized_score: string, is_not_applicable: bool}>
     */
    private function validatedOptions(array $rows): array
    {
        if (count($rows) < 2) {
            PanelToast::reject('options', 'Pertanyaan membutuhkan sedikitnya dua pilihan.');
        }

        $clean = [];
        $notApplicable = 0;

        foreach (array_values($rows) as $row) {
            $label = trim(strip_tags((string) ($row['label'] ?? '')));
            $icon = trim((string) ($row['icon_key'] ?? ''));
            $na = (bool) ($row['is_not_applicable'] ?? false);

            if (! $this->readable($label) || mb_strlen($label) > 150) {
                PanelToast::reject('options', 'Setiap emote wajib memiliki label yang dapat dibaca.');
            }

            if ($icon === '' || mb_strlen($icon) > 64 || ! preg_match('/^ri-[a-z0-9-]+$/', $icon)) {
                PanelToast::reject('options', 'Ikon emote tidak sah.');
            }

            if ($na) {
                $notApplicable++;
                $score = '0.0000';
            } else {
                $raw = $row['normalized_score'] ?? null;

                if (! is_numeric($raw) || (float) $raw < 1 || (float) $raw > 4) {
                    PanelToast::reject('options', 'Skor pilihan berada di antara 1 dan 4.');
                }

                $score = bcadd((string) $raw, '0', 4);
            }

            $clean[] = [
                'label' => $label,
                'icon_key' => $icon,
                'normalized_score' => $score,
                'is_not_applicable' => $na,
            ];
        }

        if ($notApplicable > 1) {
            PanelToast::reject('options', 'Paling banyak satu pilihan tidak relevan.');
        }

        return $clean;
    }

    /**
     * @param  list<array{label: string, icon_key: string, normalized_score: string|int|float, is_not_applicable: bool}>  $options
     */
    private function storeOptions(InstrumentQuestion $question, array $options): void
    {
        foreach (array_values($options) as $position => $option) {
            $question->options()->create([
                'position' => $position + 1,
                'label' => $option['label'],
                'icon_key' => $option['icon_key'],
                'normalized_score' => $option['normalized_score'],
                'is_not_applicable' => $option['is_not_applicable'],
            ]);
        }
    }

    private function direction(string $direction): string
    {
        if (! in_array($direction, ['higher_is_better', 'lower_is_better'], true)) {
            PanelToast::reject('direction', 'Arah skor tidak sah.');
        }

        return $direction;
    }

    private function readable(string $label): bool
    {
        return preg_match('/\p{L}/u', $label) === 1;
    }

    private function readableLabel(string $label, string $icon): string
    {
        if ($this->readable($label)) {
            return $label;
        }

        return self::EMOTES[$icon] ?? 'Pilihan';
    }

    private function referenced(InstrumentVersion $version): bool
    {
        return SurveyAnswer::query()->where('instrument_version_id', $version->id)->exists()
            || SurveyConfiguration::query()->where('instrument_version_id', $version->id)->exists()
            || InstrumentPackageMember::query()->where('instrument_version_id', $version->id)->exists();
    }

    /**
     * @return array<string, mixed>
     */
    private function snapshot(InstrumentVersion $version): array
    {
        $version->load('instrument', 'elements.questions.options');

        return [
            'id' => (string) $version->id,
            'number' => $version->number,
            'status' => $version->status,
            'source_verification' => $version->source_verification,
            'elements' => $version->elements->map(fn (InstrumentElement $element): array => [
                'label' => $element->label,
                'weight' => $element->weight,
                'questions' => $element->questions->map(fn (InstrumentQuestion $question): array => [
                    'prompt' => $question->prompt,
                    'direction' => $question->direction,
                    'options' => $question->options->map(fn (InstrumentOption $option): array => [
                        'label' => $option->label,
                        'score' => $option->is_not_applicable ? null : (string) $option->normalized_score,
                        'not_applicable' => (bool) $option->is_not_applicable,
                    ])->values()->all(),
                ])->values()->all(),
            ])->values()->all(),
        ];
    }
}
