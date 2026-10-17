<?php

declare(strict_types=1);

namespace Tests\Support;

interface TestingDatabaseProbe
{
    public function inspect(): TestingDatabaseIdentity;
}
