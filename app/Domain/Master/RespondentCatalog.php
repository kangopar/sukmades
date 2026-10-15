<?php

declare(strict_types=1);

namespace App\Domain\Master;

use App\Domain\Identity\RespondentProfileRules;
use App\Models\RespondentEducation;
use App\Models\RespondentOccupation;

final class RespondentCatalog
{
    /**
     * @return array<string, string>
     */
    public static function educationOptions(): array
    {
        $options = self::rows(RespondentEducation::class);

        return $options === [] ? RespondentProfileRules::EDUCATION_OPTIONS : $options;
    }

    /**
     * @return array<string, string>
     */
    public static function occupationOptions(): array
    {
        $options = self::rows(RespondentOccupation::class);

        return $options === [] ? RespondentProfileRules::OCCUPATION_OPTIONS : $options;
    }

    public static function allowsEducation(string $value): bool
    {
        return array_key_exists($value, RespondentProfileRules::EDUCATION_OPTIONS)
            || array_key_exists($value, self::rows(RespondentEducation::class));
    }

    public static function allowsOccupation(string $value): bool
    {
        return array_key_exists($value, RespondentProfileRules::OCCUPATION_OPTIONS)
            || array_key_exists($value, self::rows(RespondentOccupation::class));
    }

    /**
     * @param  class-string<RespondentEducation|RespondentOccupation>  $model
     * @return array<string, string>
     */
    private static function rows(string $model): array
    {
        return $model::query()->orderBy('sort_order')->pluck('name', 'code')->all();
    }
}
