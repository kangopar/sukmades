<?php

declare(strict_types=1);

namespace App\Domain\Identity;

final class MockPopulationProvider implements PopulationProvider
{
    /**
     * @param array<string, PopulationLookupResult> $scripted
     */
    public function __construct(
        private readonly array $scripted = [],
        private readonly PopulationLookupStatus $defaultStatus = PopulationLookupStatus::NotFound,
    ) {}

    public function lookup(string $nik): PopulationLookupResult
    {
        return $this->scripted[$nik] ?? new PopulationLookupResult($this->defaultStatus, [], 'mock');
    }
}
