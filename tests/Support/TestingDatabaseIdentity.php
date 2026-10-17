<?php

declare(strict_types=1);

namespace Tests\Support;

final class TestingDatabaseIdentity
{
    /**
     * @param  list<string>  $grants
     */
    public function __construct(
        public string $database,
        public string $currentUser,
        public array $grants,
    ) {}
}
