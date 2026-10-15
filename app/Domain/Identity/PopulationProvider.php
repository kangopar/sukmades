<?php

declare(strict_types=1);

namespace App\Domain\Identity;

interface PopulationProvider
{
    public function lookup(string $nik): PopulationLookupResult;
}
