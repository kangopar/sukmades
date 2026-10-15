<?php

declare(strict_types=1);

namespace App\Domain\Identity;

/**
 * Kontrak wire D-015 belum lengkap. Provider ini tidak mengirim HTTP.
 */
final class UnconfirmedPopulationProvider implements PopulationProvider
{
    public function lookup(string $nik): PopulationLookupResult
    {
        return new PopulationLookupResult(PopulationLookupStatus::Unavailable, [], 'unconfirmed');
    }
}
