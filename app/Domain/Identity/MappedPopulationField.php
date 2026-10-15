<?php

declare(strict_types=1);

namespace App\Domain\Identity;

final class MappedPopulationField
{
    public function __construct(
        public readonly string $value,
        public readonly string $source,
    ) {}
}
