<?php

declare(strict_types=1);

namespace Tests\Support;

use Illuminate\Contracts\Foundation\Application;
use Throwable;

final class LaravelTestingDatabaseProbe implements TestingDatabaseProbe
{
    public function __construct(private Application $app) {}

    public function inspect(): TestingDatabaseIdentity
    {
        try {
            $connection = $this->app->make('db')->connection();
            $row = $connection->selectOne('select database() as database_name, current_user() as account_name');
            $grants = $connection->select('show grants for current_user()');
        } catch (Throwable) {
            throw new TestingDatabaseRefused('Koneksi basis data uji gagal. Migrasi uji tidak dijalankan.');
        }

        $grantLines = [];

        foreach ($grants as $grant) {
            $values = array_values(get_object_vars($grant));
            $grantLines[] = (string) ($values[0] ?? '');
        }

        return new TestingDatabaseIdentity(
            database: (string) ($row->database_name ?? ''),
            currentUser: (string) ($row->account_name ?? ''),
            grants: $grantLines,
        );
    }
}
