<?php

declare(strict_types=1);

namespace App\Domain\Identity;

final class PopulationLookupResult
{
    /**
     * @param array<string, MappedPopulationField> $fields
     */
    public function __construct(
        public readonly PopulationLookupStatus $status,
        public readonly array $fields = [],
        public readonly string $source = 'unspecified',
    ) {}

    public function allowsManualCompletion(): bool
    {
        return $this->status === PopulationLookupStatus::NotFound
            || $this->status === PopulationLookupStatus::Found;
    }
}
