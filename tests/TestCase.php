<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Fortify\Features;
use Tests\Support\TestingDatabaseGuard;
use Tests\Support\TestingDatabaseRefused;

abstract class TestCase extends BaseTestCase
{
    protected function setUpTraits()
    {
        $this->refuseUnsafeTestingDatabase();

        return parent::setUpTraits();
    }

    protected function beforeRefreshingDatabase()
    {
        $this->refuseUnsafeTestingDatabase();
    }

    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }

    private function refuseUnsafeTestingDatabase(): void
    {
        if (! $this->app) {
            throw new TestingDatabaseRefused('Aplikasi uji belum siap. Migrasi uji tidak dijalankan.');
        }

        (new TestingDatabaseGuard)->assertApplication($this->app);
    }
}
