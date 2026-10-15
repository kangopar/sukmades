<?php

declare(strict_types=1);

namespace App\Domain\Identity;

enum PopulationLookupStatus: string
{
    case Found = 'found';
    case NotFound = 'not_found';
    case Timeout = 'timeout';
    case Unavailable = 'unavailable';
    case Unauthorized = 'unauthorized';
    case InvalidResponse = 'invalid_response';
}
