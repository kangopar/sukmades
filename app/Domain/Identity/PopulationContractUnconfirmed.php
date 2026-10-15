<?php

declare(strict_types=1);

namespace App\Domain\Identity;

use RuntimeException;

final class PopulationContractUnconfirmed extends RuntimeException
{
    /**
     * @param list<string> $missing
     */
    public function __construct(public readonly array $missing)
    {
        parent::__construct('Kontrak Smartkampung belum dikonfirmasi.');
    }
}
