<?php

declare(strict_types=1);

namespace App\Domain\Survey;

use App\Domain\Identity\IdentityKeyMissing;
use App\Domain\Identity\NikVault;
use App\Domain\Identity\RespondentProfileRules;
use App\Domain\Instrument\InstrumentPackageCatalog;
use App\Domain\Master\DomicileCatalog;
use App\Domain\Master\RespondentCatalog;
use App\Domain\Reporting\AggregationPublisher;
use App\Models\InstrumentOption;
use App\Models\InstrumentQuestion;
use App\Models\Respondent;
use App\Models\RespondentProfile;
use App\Models\Service;
use App\Models\SurveyAnswer;
use App\Models\SurveyConfiguration;
use App\Models\SurveyConfigurationService;
use App\Models\SurveyIdempotencyKey;
use App\Models\SurveyOutboxEvent;
use App\Models\SurveyParticipationGuard;
use App\Models\SurveySubmission;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class SubmissionWriter
{
    /**
     * @var list<string>
     */
    private const PROFILE_FIELDS = [
        'full_name', 'phone', 'address', 'education', 'occupation', 'sex', 'age', 'rt', 'rw',
        'province_code', 'regency_code', 'district_code', 'village_code',
    ];

    public function __construct(
        private readonly ProfileContextStore $contexts,
        private readonly AggregationPublisher $publisher,
    ) {}

    /**
     * @param  array<string, mixed>  $input
     */
    public function submit(SurveyConfiguration $configuration, array $input): string
    {
        try {
            $vault = NikVault::fromConfig();
        } catch (IdentityKeyMissing) {
            throw new SurveyRejected('unavailable');
        }

        $context = $this->contexts->get($vault, $configuration->id);

        if ($context === null) {
            throw new SurveyRejected('stale_lookup');
        }

        $nik = preg_replace('/\s+/', '', (string) ($input['nik'] ?? '')) ?? '';

        if (preg_match('/^\d{16}$/', $nik) !== 1 || ! hash_equals((string) $context['lookup_key'], $vault->lookupKey($nik))) {
            throw new SurveyRejected('stale_lookup');
        }

        if ((int) ($input['generation'] ?? 0) !== (int) ($context['generation'] ?? 0)) {
            throw new SurveyRejected('stale_lookup');
        }

        $status = (string) ($context['status'] ?? '');

        $blocked = ['cooldown', 'timeout', 'invalid_nik'];

        if (in_array($status, ['unavailable', 'unauthorized'], true) && ($context['manual_allowed'] ?? false) !== true) {
            $blocked[] = $status;
        }

        if (in_array($status, $blocked, true)) {
            throw new SurveyRejected($status === 'invalid_nik' ? 'stale_lookup' : $status);
        }

        $prepared = $this->prepare($configuration, $context, $input);
        $hash = $this->hash($prepared);
        $contextHash = $this->contextHash($configuration->id, (string) $context['lookup_key'], (int) $prepared['instrument_package_id'], (int) $prepared['service_id']);

        try {
            return DB::transaction(function () use ($configuration, $vault, $context, $nik, $prepared, $hash, $contextHash): string {
                $locked = SurveyConfiguration::query()->whereKey($configuration->id)->lockForUpdate()->firstOrFail();
                $existing = SurveyIdempotencyKey::query()->where('idempotency_key', $prepared['idempotency_key'])->lockForUpdate()->first();

                if ($existing !== null) {
                    $this->assertSameAttempt($existing, $hash, $contextHash);

                    return $existing->receipt;
                }

                $this->assertOpen($locked);

                $link = SurveyConfigurationService::query()
                    ->where('survey_configuration_id', $locked->id)
                    ->where('service_id', $prepared['service_id'])
                    ->first();
                $service = Service::query()->find($prepared['service_id']);

                if ($link === null || $service === null || $service->status !== 'active' || $service->territory_id !== $locked->territory_id) {
                    throw new SurveyRejected('service');
                }

                $respondent = Respondent::query()->where('lookup_key', $context['lookup_key'])->lockForUpdate()->first();

                if ($respondent === null) {
                    try {
                        $respondent = Respondent::query()->create([
                            'lookup_key' => $context['lookup_key'],
                            'nik_ciphertext' => $vault->encrypt($nik),
                            'proof_status' => 'proven',
                        ]);
                    } catch (UniqueConstraintViolationException) {
                        $respondent = Respondent::query()->where('lookup_key', $context['lookup_key'])->lockForUpdate()->firstOrFail();
                    }
                }

                if ($respondent->proof_status !== 'proven') {
                    $respondent->update(['proof_status' => 'proven']);
                }

                $guard = $this->guard($locked->id, $respondent->id);

                if ($guard->last_submitted_at !== null && now()->lt($guard->last_submitted_at->addHours((int) $locked->cooldown_hours))) {
                    throw new SurveyRejected('cooldown');
                }

                if ($locked->target_mode === 'hard' && $guard->counted_at === null) {
                    $unique = SurveyParticipationGuard::query()
                        ->where('survey_configuration_id', $locked->id)
                        ->whereNotNull('counted_at')
                        ->count();

                    if ($unique >= $locked->target_unique) {
                        throw new SurveyRejected('quota');
                    }
                }

                $this->storeProfile($vault, $respondent, $prepared['profile'], $prepared['sources']);
                $submittedAt = now();
                $submission = SurveySubmission::query()->create([
                    'survey_configuration_id' => $locked->id,
                    'service_id' => $service->id,
                    'standard_revision_id' => $link->standard_revision_id,
                    'instrument_version_id' => $prepared['instrument_version_id'],
                    'instrument_package_id' => $prepared['instrument_package_id'],
                    'answer_coverage' => 'complete',
                    'respondent_id' => $respondent->id,
                    'receipt' => Str::lower(Str::random(32)),
                    'sex_snapshot' => $prepared['profile']['sex'],
                    'age_snapshot' => $prepared['profile']['age'],
                    'education_snapshot' => $prepared['profile']['education'],
                    'occupation_snapshot' => $prepared['profile']['occupation'],
                    'domicile_district_code' => $prepared['profile']['district_code'] ?? null,
                    'domicile_village_code' => $prepared['profile']['village_code'] ?? null,
                    'profile_source' => $this->profileSource($prepared['sources']),
                    'comment' => $prepared['comment'],
                    'submitted_at' => $submittedAt,
                ]);

                $scoreSum = '0.0000';
                $scoredAnswers = 0;

                foreach ($prepared['answers'] as $answer) {
                    SurveyAnswer::query()->create([
                        'survey_submission_id' => $submission->id,
                        'instrument_question_id' => $answer['question_id'],
                        'instrument_version_id' => $answer['instrument_version_id'],
                        'instrument_option_id' => $answer['option_id'],
                        'normalized_score' => $answer['normalized_score'],
                        'reason' => $answer['reason'],
                    ]);
                    if (! ($answer['not_applicable'] ?? false) && $answer['normalized_score'] !== null && $answer['normalized_score'] !== '') {
                        $scoreSum = bcadd($scoreSum, (string) $answer['normalized_score'], 4);
                        $scoredAnswers++;
                    }
                }

                $submission->update([
                    'answer_score_sum' => $scoreSum,
                    'scored_answer_count' => $scoredAnswers,
                ]);

                $event = SurveyOutboxEvent::query()->create([
                    'survey_submission_id' => $submission->id,
                    'sequence' => 1,
                    'type' => 'submission.accepted',
                    'payload' => [
                        'submission_id' => $submission->id,
                        'survey_configuration_id' => $locked->id,
                        'service_id' => $service->id,
                        'instrument_version_id' => $prepared['instrument_version_id'],
                        'respondent_id' => $respondent->id,
                    ],
                    'created_at' => $submittedAt,
                ]);

                SurveyIdempotencyKey::query()->create([
                    'idempotency_key' => $prepared['idempotency_key'],
                    'survey_configuration_id' => $locked->id,
                    'respondent_id' => $respondent->id,
                    'instrument_package_id' => $prepared['instrument_package_id'],
                    'service_id' => $service->id,
                    'payload_hash' => $hash,
                    'context_hash' => $contextHash,
                    'survey_submission_id' => $submission->id,
                    'receipt' => $submission->receipt,
                ]);

                $guard->update([
                    'counted_at' => $guard->counted_at ?? $submittedAt,
                    'last_submitted_at' => $submittedAt,
                ]);

                DB::afterCommit(function () use ($event): void {
                    $this->publisher->publish($event->id);
                });

                return $submission->receipt;
            });
        } catch (UniqueConstraintViolationException) {
            $existing = SurveyIdempotencyKey::query()->where('idempotency_key', $prepared['idempotency_key'])->first();

            if ($existing === null) {
                throw new SurveyRejected('idempotency_conflict', 409);
            }

            $this->assertSameAttempt($existing, $hash, $contextHash);

            return $existing->receipt;
        }
    }

    private function assertOpen(SurveyConfiguration $configuration): void
    {
        if ($configuration->status !== 'published') {
            throw new SurveyRejected('closed');
        }

        if ($configuration->paused_at !== null) {
            throw new SurveyRejected('paused');
        }

        $now = now();

        if ($now->lt($configuration->starts_at) || $now->gte($configuration->ends_exclusive_at)) {
            throw new SurveyRejected('closed');
        }
    }

    private function guard(int $configurationId, int $respondentId): SurveyParticipationGuard
    {
        $guard = SurveyParticipationGuard::query()
            ->where('survey_configuration_id', $configurationId)
            ->where('respondent_id', $respondentId)
            ->lockForUpdate()
            ->first();

        if ($guard !== null) {
            return $guard;
        }

        try {
            $created = SurveyParticipationGuard::query()->create([
                'survey_configuration_id' => $configurationId,
                'respondent_id' => $respondentId,
            ]);
        } catch (UniqueConstraintViolationException) {
            $created = null;
        }

        if ($created !== null) {
            return SurveyParticipationGuard::query()->whereKey($created->id)->lockForUpdate()->firstOrFail();
        }

        return SurveyParticipationGuard::query()
            ->where('survey_configuration_id', $configurationId)
            ->where('respondent_id', $respondentId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $context
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    private function prepare(SurveyConfiguration $configuration, array $context, array $input): array
    {
        $configuration->loadMissing('package');
        $package = $configuration->package;

        if ($package === null) {
            throw new SurveyRejected('closed');
        }

        $questions = app(InstrumentPackageCatalog::class)->questions($configuration);
        $incoming = $input['answers'] ?? null;

        if (! is_array($incoming)) {
            throw ValidationException::withMessages(['answers' => 'Jawaban wajib diisi.']);
        }

        $incomingIds = [];

        foreach ($incoming as $row) {
            if (is_array($row)) {
                $incomingIds[] = (int) ($row['question_id'] ?? 0);
            }
        }

        $seen = [];
        $stored = [];

        foreach ($incoming as $row) {
            if (! is_array($row)) {
                throw ValidationException::withMessages(['answers' => 'Jawaban tidak sah.']);
            }

            $questionId = (int) ($row['question_id'] ?? 0);

            if (isset($seen[$questionId])) {
                throw ValidationException::withMessages(['answers' => 'Pertanyaan tidak boleh diulang.']);
            }

            $seen[$questionId] = true;
            $question = $questions->get($questionId);

            if (! $question instanceof InstrumentQuestion) {
                throw ValidationException::withMessages(['answers' => 'Pertanyaan tidak termasuk instrumen aktif.']);
            }

            $option = $question->options->first(fn (InstrumentOption $item): bool => $item->id === (int) ($row['option_id'] ?? 0));

            if (! $option instanceof InstrumentOption) {
                throw ValidationException::withMessages(['answers' => 'Pilihan tidak sah.']);
            }

            $version = $question->element->version;
            $scored = $question->options->reject(fn (InstrumentOption $item): bool => (bool) $item->is_not_applicable);
            $lowest = $scored->min(fn (InstrumentOption $item): float => (float) $item->normalized_score);
            $reason = trim((string) ($row['reason'] ?? ''));
            $needsReason = ! $option->is_not_applicable
                && $lowest !== null
                && $version->lowest_score_requires_reason
                && abs((float) $option->normalized_score - (float) $lowest) < 0.0001;

            if ($needsReason && ($reason === '' || mb_strlen($reason) > (int) $version->reason_max_length)) {
                throw ValidationException::withMessages(['reason' => 'Alasan skor terendah wajib diisi.']);
            }

            if (! $needsReason) {
                $reason = '';
            }

            $stored[] = [
                'question_id' => $question->id,
                'instrument_version_id' => (int) $version->id,
                'option_id' => $option->id,
                'normalized_score' => $option->normalized_score,
                'not_applicable' => (bool) $option->is_not_applicable,
                'reason' => $reason === '' ? null : $reason,
            ];
        }

        $expected = $questions->keys()->map(fn ($id): int => (int) $id)->sort()->values()->all();
        $actual = collect($incomingIds)->map(fn ($id): int => (int) $id)->sort()->values()->all();

        if ($expected !== $actual || count($incomingIds) !== count($expected)) {
            throw ValidationException::withMessages(['answers' => 'Seluruh pertanyaan paket ini wajib dijawab.']);
        }

        $comment = $input['comment'] ?? null;
        $comment = is_string($comment) ? trim($comment) : '';

        if ($comment !== '' && (strip_tags($comment) !== $comment || mb_strlen($comment) > 1000)) {
            throw ValidationException::withMessages(['comment' => 'Kritik dan saran berupa teks biasa, paling panjang 1000 karakter.']);
        }

        $key = (string) ($input['idempotency_key'] ?? '');

        if (preg_match('/^[A-Za-z0-9_-]{8,80}$/', $key) !== 1) {
            throw ValidationException::withMessages(['idempotency_key' => 'Kunci pengiriman tidak sah.']);
        }

        [$profile, $sources] = $this->mergeProfile($context, is_array($input['profile'] ?? null) ? $input['profile'] : []);
        $errors = array_values(array_unique(array_merge(
            SurveyProfileContract::gaps($context, $profile, $sources),
            RespondentProfileRules::validate([
                'nik' => preg_replace('/\s+/', '', (string) ($input['nik'] ?? '')) ?? '',
                'full_name' => $profile['full_name'] ?? null,
                'education' => $profile['education'] ?? null,
                'occupation' => $profile['occupation'] ?? null,
                'sex' => $profile['sex'] ?? null,
                'age' => $profile['age'] ?? null,
                'phone' => $profile['phone'] ?? null,
                'address' => $profile['address'] ?? null,
                'rt' => $profile['rt'] ?? null,
                'rw' => $profile['rw'] ?? null,
            ], [], [
                'education' => RespondentCatalog::educationOptions(),
                'occupation' => RespondentCatalog::occupationOptions(),
            ]), DomicileCatalog::errors($profile))));

        if ($errors !== []) {
            throw ValidationException::withMessages(array_fill_keys($errors, 'Data profil belum lengkap atau tidak sah.'));
        }

        usort($stored, fn (array $left, array $right): int => $left['question_id'] <=> $right['question_id']);

        return [
            'service_id' => (int) ($input['service_id'] ?? 0),
            'idempotency_key' => $key,
            'configuration_id' => (int) $configuration->id,
            'instrument_version_id' => (int) $configuration->instrument_version_id,
            'instrument_package_id' => (int) $package->id,
            'answers' => $stored,
            'comment' => $comment === '' ? null : $comment,
            'profile' => $profile,
            'sources' => $sources,
        ];
    }

    /**
     * @param  array<string, mixed>  $context
     * @param  array<string, mixed>  $client
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    private function mergeProfile(array $context, array $client): array
    {
        $profile = is_array($context['profile'] ?? null) ? $context['profile'] : [];
        $sources = is_array($context['sources'] ?? null) ? $context['sources'] : [];

        foreach (self::PROFILE_FIELDS as $field) {
            $source = $sources[$field] ?? null;
            $current = $profile[$field] ?? null;

            if (in_array($source, ['database', 'smartkampung'], true) && $current !== null && $current !== '') {
                continue;
            }

            if (! array_key_exists($field, $client)) {
                continue;
            }

            $value = $client[$field];

            if ($field === 'age' && is_numeric($value)) {
                $value = (int) $value;
            }

            if (is_string($value)) {
                $value = trim($value);
            }

            if ($value === null || $value === '') {
                continue;
            }

            $profile[$field] = $value;
            $sources[$field] = 'manual';
        }

        return [$profile, $sources];
    }

    /**
     * @param  array<string, mixed>  $prepared
     */
    private function hash(array $prepared): string
    {
        $profile = $prepared['profile'];
        ksort($profile);

        $answers = array_map(fn (array $answer): array => [
            'question_id' => $answer['question_id'],
            'option_id' => $answer['option_id'],
            'normalized_score' => $answer['normalized_score'],
            'reason' => $answer['reason'],
        ], $prepared['answers']);

        return hash('sha256', json_encode([
            'service_id' => $prepared['service_id'],
            'answers' => $answers,
            'comment' => $prepared['comment'],
            'profile' => $profile,
        ], JSON_THROW_ON_ERROR));
    }

    private function contextHash(int $configurationId, string $lookupKey, int $packageId, int $serviceId): string
    {
        return hash('sha256', json_encode([
            'configuration_id' => $configurationId,
            'lookup_key' => $lookupKey,
            'instrument_package_id' => $packageId,
            'service_id' => $serviceId,
        ], JSON_THROW_ON_ERROR));
    }

    private function assertSameAttempt(SurveyIdempotencyKey $existing, string $hash, string $contextHash): void
    {
        $storedContext = (string) ($existing->context_hash ?? '');
        $contextMatches = $storedContext !== '' && hash_equals($storedContext, $contextHash);

        if (! $contextMatches || ! hash_equals($existing->payload_hash, $hash)) {
            throw new SurveyRejected('idempotency_conflict', 409);
        }
    }

    /**
     * @param  array<string, string>  $sources
     */
    private function profileSource(array $sources): string
    {
        $values = array_values(array_unique(array_filter($sources, fn ($value): bool => is_string($value) && $value !== '')));

        if ($values === []) {
            return 'unavailable';
        }

        return count($values) === 1 ? $values[0] : 'mixed';
    }

    /**
     * @param  array<string, mixed>  $profile
     * @param  array<string, string>  $sources
     */
    private function storeProfile(NikVault $vault, Respondent $respondent, array $profile, array $sources): void
    {
        $names = DomicileCatalog::names($profile);

        RespondentProfile::query()->updateOrCreate(
            ['respondent_id' => $respondent->id],
            [
                'full_name_ciphertext' => $vault->encrypt((string) $profile['full_name']),
                'phone_ciphertext' => isset($profile['phone']) && $profile['phone'] !== '' ? $vault->encrypt((string) $profile['phone']) : null,
                'address_ciphertext' => isset($profile['address']) && $profile['address'] !== '' ? $vault->encrypt((string) $profile['address']) : null,
                'education' => $profile['education'],
                'occupation' => $profile['occupation'],
                'sex' => $profile['sex'],
                'age' => $profile['age'],
                'rt' => $profile['rt'] ?? null,
                'rw' => $profile['rw'] ?? null,
                'province_code' => $profile['province_code'] ?? null,
                'province_name' => $names['province_name'],
                'regency_code' => $profile['regency_code'] ?? null,
                'regency_name' => $names['regency_name'],
                'district_code' => $profile['district_code'] ?? null,
                'district_name' => $names['district_name'],
                'village_code' => $profile['village_code'] ?? null,
                'village_name' => $names['village_name'],
                'field_sources' => $sources,
            ],
        );
    }
}
