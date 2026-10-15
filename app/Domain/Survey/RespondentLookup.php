<?php

declare(strict_types=1);

namespace App\Domain\Survey;

use App\Domain\Identity\IdentityKeyMissing;
use App\Domain\Identity\MappedPopulationField;
use App\Domain\Identity\NikVault;
use App\Domain\Identity\PopulationLookupResult;
use App\Domain\Identity\PopulationLookupStatus;
use App\Domain\Identity\PopulationProvider;
use App\Domain\Identity\RespondentProfileRules;
use App\Domain\Master\RespondentCatalog;
use App\Models\DomicileArea;
use App\Models\Respondent;
use App\Models\SurveyConfiguration;
use App\Models\SurveyParticipationGuard;
use Carbon\CarbonInterface;

final class RespondentLookup
{
    /**
     * @var list<string>
     */
    private const REQUIRED = ['full_name', 'education', 'occupation', 'sex', 'age'];

    public function __construct(
        private readonly PopulationProvider $provider,
        private readonly ProfileContextStore $contexts,
    ) {}

    /**
     * @return array{status: string, proof: string, missing: list<string>, manual_allowed: bool, generation: int|null, origin: string, masked: array<string, string>, retry_at: string|null}
     */
    public function lookup(SurveyConfiguration $configuration, string $nik): array
    {
        $nik = preg_replace('/\s+/', '', $nik) ?? '';

        if (preg_match('/^\d{16}$/', $nik) !== 1) {
            return $this->public('invalid_nik', [], false, null, 'none', $this->emptyMask());
        }

        try {
            $vault = NikVault::fromConfig();
        } catch (IdentityKeyMissing) {
            return $this->public('unavailable', [], false, null, 'none', $this->emptyMask());
        }

        $lookupKey = $vault->lookupKey($nik);
        $respondent = Respondent::query()->with('profile')->where('lookup_key', $lookupKey)->first();

        if ($respondent !== null) {
            [$profile, $sources] = $this->fromDatabase($vault, $respondent);
            $retryAt = $this->cooldownUntil($configuration, $respondent->id);
            $status = $retryAt !== null ? 'cooldown' : $this->completeness($profile);
            $missing = $this->missing($profile);
            $manual = $status !== 'cooldown';
            $generation = $this->contexts->put($vault, $configuration->id, [
                'lookup_key' => $lookupKey,
                'ciphertext' => $respondent->nik_ciphertext,
                'profile' => $profile,
                'sources' => $sources,
                'status' => $status,
                'manual_allowed' => $manual,
            ]);

            return $this->public($status, $missing, $manual, $generation, 'database', $this->masked($profile), $retryAt?->utc()->toIso8601String());
        }

        $result = $this->provider->lookup($nik);
        [$profile, $sources, $status, $manual] = $this->fromProvider($result);
        $origin = $result->status === PopulationLookupStatus::Found ? 'api' : 'none';
        $generation = $this->contexts->put($vault, $configuration->id, [
            'lookup_key' => $lookupKey,
            'ciphertext' => $vault->encrypt($nik),
            'profile' => $profile,
            'sources' => $sources,
            'status' => $status,
            'manual_allowed' => $manual,
        ]);

        return $this->public($status, $this->missing($profile), $manual, $generation, $origin, $this->masked($profile));
    }

    /**
     * @param  list<string>  $missing
     * @param  array<string, string>  $masked
     * @return array{status: string, proof: string, missing: list<string>, manual_allowed: bool, generation: int|null, origin: string, masked: array<string, string>, retry_at: string|null}
     */
    private function public(string $status, array $missing, bool $manual, ?int $generation, string $origin, array $masked, ?string $retryAt = null): array
    {
        return [
            'status' => $status,
            'proof' => 'tidak_dibuktikan',
            'missing' => $missing,
            'manual_allowed' => $manual,
            'generation' => $generation,
            'origin' => $origin,
            'masked' => $masked,
            'retry_at' => $retryAt,
        ];
    }

    /**
     * @param  array<string, mixed>  $profile
     * @return array<string, string>
     */
    private function masked(array $profile): array
    {
        $masked = $this->emptyMask();

        foreach (array_keys($masked) as $field) {
            $value = $profile[$field] ?? null;

            if ($value === null || $value === '') {
                continue;
            }

            $masked[$field] = in_array($field, ['full_name', 'phone', 'address'], true)
                ? $this->maskText((string) $value)
                : '••••';
        }

        return $masked;
    }

    /**
     * @return array<string, string>
     */
    private function emptyMask(): array
    {
        return [
            'full_name' => '',
            'phone' => '',
            'address' => '',
            'education' => '',
            'occupation' => '',
            'sex' => '',
            'age' => '',
            'rt' => '',
            'rw' => '',
            'province_code' => '',
            'regency_code' => '',
            'district_code' => '',
            'village_code' => '',
        ];
    }

    private function domicile(string $value, string $kind): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        return DomicileArea::query()->where('code', $value)->where('kind', $kind)->exists() ? $value : null;
    }

    private function maskText(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            return '';
        }

        return mb_substr($value, 0, 1).str_repeat('•', 4);
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    private function fromDatabase(NikVault $vault, Respondent $respondent): array
    {
        $stored = $respondent->profile;
        $profile = [
            'full_name' => $this->decrypt($vault, $stored?->full_name_ciphertext),
            'phone' => $this->decrypt($vault, $stored?->phone_ciphertext),
            'address' => $this->decrypt($vault, $stored?->address_ciphertext),
            'education' => $stored?->education,
            'occupation' => $stored?->occupation,
            'sex' => $stored?->sex,
            'age' => $stored?->age,
            'rt' => $stored?->rt,
            'rw' => $stored?->rw,
            'province_code' => $stored?->province_code,
            'regency_code' => $stored?->regency_code,
            'district_code' => $stored?->district_code,
            'village_code' => $stored?->village_code,
        ];
        $sources = is_array($stored?->field_sources) ? $stored->field_sources : [];

        foreach ($profile as $field => $value) {
            if ($value !== null && $value !== '') {
                $sources[$field] = 'database';
            }
        }

        return [$profile, $sources];
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<string, string>, 2: string, 3: bool}
     */
    private function fromProvider(PopulationLookupResult $result): array
    {
        if ($result->status === PopulationLookupStatus::NotFound) {
            return [[], [], 'not_found', true];
        }

        if ($result->status === PopulationLookupStatus::Timeout) {
            return [[], [], 'timeout', false];
        }

        if ($result->status === PopulationLookupStatus::Unauthorized) {
            return [[], [], 'unauthorized', true];
        }

        if ($result->status === PopulationLookupStatus::InvalidResponse) {
            return [[], [], 'unavailable', false];
        }

        if ($result->status !== PopulationLookupStatus::Found) {
            return [[], [], 'unavailable', $result->source === 'unconfirmed'];
        }

        $profile = [];
        $sources = [];

        foreach ($result->fields as $field => $mapped) {
            if (! $mapped instanceof MappedPopulationField) {
                continue;
            }

            $value = $this->accepted($field, $mapped->value);

            if ($value === null) {
                continue;
            }

            $profile[$field] = $value;
            $sources[$field] = 'smartkampung';
        }

        return [$profile, $sources, $this->completeness($profile), true];
    }

    private function accepted(string $field, string $value): mixed
    {
        return match ($field) {
            'full_name' => trim($value) !== '' && mb_strlen(trim($value)) <= RespondentProfileRules::NAME_MAX_LENGTH ? trim($value) : null,
            'education' => RespondentCatalog::allowsEducation($value) ? $value : null,
            'occupation' => RespondentCatalog::allowsOccupation($value) ? $value : null,
            'sex' => array_key_exists($value, RespondentProfileRules::SEX_OPTIONS) ? $value : null,
            'age' => ctype_digit($value) && (int) $value >= RespondentProfileRules::AGE_MIN && (int) $value <= RespondentProfileRules::AGE_MAX ? (int) $value : null,
            'phone' => RespondentProfileRules::validPhone($value) ? RespondentProfileRules::normalizePhone($value) : null,
            'address' => trim($value) !== '' && mb_strlen(trim($value)) <= RespondentProfileRules::ADDRESS_MAX_LENGTH ? trim($value) : null,
            'rt', 'rw' => RespondentProfileRules::validAreaCode($value) ? $value : null,
            'province_code' => $this->domicile($value, 'provinsi'),
            'regency_code' => $this->domicile($value, 'kabupaten'),
            'district_code' => $this->domicile($value, 'kecamatan'),
            'village_code' => $this->domicile($value, 'desa'),
            default => null,
        };
    }

    /**
     * @param  array<string, mixed>  $profile
     */
    private function completeness(array $profile): string
    {
        return $this->missing($profile) === [] ? 'found_complete' : 'found_partial';
    }

    /**
     * @param  array<string, mixed>  $profile
     * @return list<string>
     */
    private function missing(array $profile): array
    {
        $missing = [];

        foreach (self::REQUIRED as $field) {
            $value = $profile[$field] ?? null;

            if ($value === null || $value === '') {
                $missing[] = $field;
            }
        }

        return $missing;
    }

    private function cooldownUntil(SurveyConfiguration $configuration, int $respondentId): ?CarbonInterface
    {
        $guard = SurveyParticipationGuard::query()
            ->where('survey_configuration_id', $configuration->id)
            ->where('respondent_id', $respondentId)
            ->first();

        if ($guard?->last_submitted_at === null) {
            return null;
        }

        $until = $guard->last_submitted_at->copy()->addHours((int) $configuration->cooldown_hours);

        return now()->lt($until) ? $until : null;
    }

    private function decrypt(NikVault $vault, ?string $payload): ?string
    {
        if ($payload === null || $payload === '') {
            return null;
        }

        return $vault->decrypt($payload);
    }
}
