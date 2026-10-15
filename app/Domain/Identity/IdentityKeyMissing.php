<?php

declare(strict_types=1);

namespace App\Domain\Identity;

use RuntimeException;

final class IdentityKeyMissing extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Kunci identitas belum dikonfigurasi.');
    }
}
