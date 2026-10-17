<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Tests\Support\TestingDatabaseGuard;
use Tests\Support\TestingDatabaseIdentity;
use Tests\Support\TestingDatabaseProbe;
use Tests\Support\TestingDatabaseRefused;

class TestingDatabaseGuardTest extends TestCase
{
    public function test_operational_database_is_refused_before_any_connection(): void
    {
        $probe = new RecordingProbe;

        $this->expectException(TestingDatabaseRefused::class);
        $this->expectExceptionMessage('sukmades_testing');

        try {
            (new TestingDatabaseGuard)->assertSafe($this->facts(database: 'sukmades'), $probe);
        } finally {
            $this->assertSame([], $probe->calls);
        }
    }

    public function test_unknown_database_name_is_refused_before_any_connection(): void
    {
        $probe = new RecordingProbe;

        $this->expectException(TestingDatabaseRefused::class);

        try {
            (new TestingDatabaseGuard)->assertSafe($this->facts(database: 'testing'), $probe);
        } finally {
            $this->assertSame([], $probe->calls);
        }
    }

    public function test_name_that_only_contains_testing_is_refused(): void
    {
        $probe = new RecordingProbe;

        $this->expectException(TestingDatabaseRefused::class);

        try {
            (new TestingDatabaseGuard)->assertSafe($this->facts(database: 'sukmades_testing_backup'), $probe);
        } finally {
            $this->assertSame([], $probe->calls);
        }
    }

    public function test_root_user_is_refused_before_any_connection(): void
    {
        $probe = new RecordingProbe;

        $this->expectException(TestingDatabaseRefused::class);
        $this->expectExceptionMessage('akun');

        try {
            (new TestingDatabaseGuard)->assertSafe($this->facts(username: 'root'), $probe);
        } finally {
            $this->assertSame([], $probe->calls);
        }
    }

    public function test_shared_config_cache_is_refused_before_any_connection(): void
    {
        $probe = new RecordingProbe;

        $this->expectException(TestingDatabaseRefused::class);
        $this->expectExceptionMessage('config.php');

        try {
            (new TestingDatabaseGuard)->assertSafe($this->facts(sharedCache: true), $probe);
        } finally {
            $this->assertSame([], $probe->calls);
        }
    }

    public function test_non_local_host_is_refused_before_any_connection(): void
    {
        $probe = new RecordingProbe;

        $this->expectException(TestingDatabaseRefused::class);

        try {
            (new TestingDatabaseGuard)->assertSafe($this->facts(host: '10.1.1.8'), $probe);
        } finally {
            $this->assertSame([], $probe->calls);
        }
    }

    public function test_broad_grants_are_refused_without_migration_sql(): void
    {
        $probe = new RecordingProbe(new TestingDatabaseIdentity(
            'sukmades_testing',
            'sukmades_testing@127.0.0.1',
            ['GRANT ALL PRIVILEGES ON *.* TO `sukmades_testing`@`127.0.0.1`'],
        ));

        try {
            (new TestingDatabaseGuard)->assertSafe($this->facts(), $probe);
            $this->fail('Hak luas harus ditolak.');
        } catch (TestingDatabaseRefused $exception) {
            $this->assertStringNotContainsString('password', strtolower($exception->getMessage()));
            $this->assertStringNotContainsString('drop', strtolower($exception->getMessage()));
        }

        $this->assertSame(['inspect'], $probe->calls);
    }

    public function test_grant_on_operational_schema_is_refused(): void
    {
        $probe = new RecordingProbe(new TestingDatabaseIdentity(
            'sukmades_testing',
            'sukmades_testing@127.0.0.1',
            [
                'GRANT USAGE ON *.* TO `sukmades_testing`@`127.0.0.1`',
                'GRANT ALL PRIVILEGES ON `sukmades`.* TO `sukmades_testing`@`127.0.0.1`',
            ],
        ));

        $this->expectException(TestingDatabaseRefused::class);

        (new TestingDatabaseGuard)->assertSafe($this->facts(), $probe);
    }

    public function test_limited_local_identity_is_allowed_without_migration_sql(): void
    {
        $probe = new RecordingProbe(new TestingDatabaseIdentity(
            'sukmades_testing',
            'sukmades_testing@127.0.0.1',
            [
                'GRANT USAGE ON *.* TO `sukmades_testing`@`127.0.0.1`',
                'GRANT ALL PRIVILEGES ON `sukmades_testing`.* TO `sukmades_testing`@`127.0.0.1`',
            ],
        ));

        (new TestingDatabaseGuard)->assertSafe($this->facts(), $probe);

        $this->assertSame(['inspect'], $probe->calls);
    }

    public function test_effective_database_mismatch_is_refused(): void
    {
        $probe = new RecordingProbe(new TestingDatabaseIdentity(
            'sukmades',
            'sukmades_testing@127.0.0.1',
            ['GRANT ALL PRIVILEGES ON `sukmades_testing`.* TO `sukmades_testing`@`127.0.0.1`'],
        ));

        $this->expectException(TestingDatabaseRefused::class);
        $this->expectExceptionMessage('efektif');

        (new TestingDatabaseGuard)->assertSafe($this->facts(), $probe);
    }

    /**
     * @return array{
     *     environment: string,
     *     config_cache_path: string,
     *     shared_config_cache_present: bool,
     *     driver: string,
     *     host: string,
     *     port: string,
     *     database: string,
     *     username: string,
     *     url_present: bool
     * }
     */
    private function facts(
        string $database = 'sukmades_testing',
        string $username = 'sukmades_testing',
        string $host = '127.0.0.1',
        bool $sharedCache = false,
    ): array {
        return [
            'environment' => 'testing',
            'config_cache_path' => 'C:/laragon/www/2026/sukmades/bootstrap/cache/config-testing.php',
            'shared_config_cache_present' => $sharedCache,
            'driver' => 'mysql',
            'host' => $host,
            'port' => '3306',
            'database' => $database,
            'username' => $username,
            'url_present' => false,
        ];
    }
}

final class RecordingProbe implements TestingDatabaseProbe
{
    /** @var list<string> */
    public array $calls = [];

    public function __construct(private ?TestingDatabaseIdentity $identity = null) {}

    public function inspect(): TestingDatabaseIdentity
    {
        $this->calls[] = 'inspect';

        if ($this->identity === null) {
            throw new TestingDatabaseRefused('Probe tidak boleh dipanggil.');
        }

        return $this->identity;
    }
}
