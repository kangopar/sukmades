<?php

declare(strict_types=1);

namespace Tests\Support;

use Illuminate\Contracts\Foundation\Application;

/**
 * Menolak refresh skema sebelum SQL destruktif dijalankan.
 * Nama yang hanya mengandung "testing" tidak cukup.
 */
final class TestingDatabaseGuard
{
    public const DATABASE = 'sukmades_testing';

    public const USERNAME = 'sukmades_testing';

    public const CACHE_BASENAME = 'config-testing.php';

    /**
     * @param  array{
     *     environment: string,
     *     config_cache_path: string,
     *     shared_config_cache_present: bool,
     *     driver: string,
     *     host: string,
     *     port: string,
     *     database: string,
     *     username: string,
     *     url_present: bool
     * }  $configured
     */
    public function assertSafe(array $configured, TestingDatabaseProbe $probe): void
    {
        $reason = $this->configuredRefusal($configured);

        if ($reason !== null) {
            throw new TestingDatabaseRefused($reason);
        }

        $identity = $probe->inspect();
        $reason = $this->identityRefusal($identity);

        if ($reason !== null) {
            throw new TestingDatabaseRefused($reason);
        }
    }

    public function assertApplication(Application $app): void
    {
        $this->assertSafe($this->configured($app), new LaravelTestingDatabaseProbe($app));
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
    public function configured(Application $app): array
    {
        $default = (string) $app['config']->get('database.default');
        $connection = $app['config']->get('database.connections.'.$default);
        $connection = is_array($connection) ? $connection : [];

        return [
            'environment' => (string) $app->environment(),
            'config_cache_path' => (string) $app->getCachedConfigPath(),
            'shared_config_cache_present' => is_file($app->bootstrapPath('cache/config.php')),
            'driver' => (string) ($connection['driver'] ?? ''),
            'host' => (string) ($connection['host'] ?? ''),
            'port' => (string) ($connection['port'] ?? ''),
            'database' => (string) ($connection['database'] ?? ''),
            'username' => (string) ($connection['username'] ?? ''),
            'url_present' => filled($connection['url'] ?? null),
        ];
    }

    /**
     * @param  array{
     *     environment: string,
     *     config_cache_path: string,
     *     shared_config_cache_present: bool,
     *     driver: string,
     *     host: string,
     *     port: string,
     *     database: string,
     *     username: string,
     *     url_present: bool
     * }  $configured
     */
    public function configuredRefusal(array $configured): ?string
    {
        if ($configured['environment'] !== 'testing') {
            return 'Lingkungan aplikasi bukan testing. Migrasi uji tidak dijalankan.';
        }

        if ($configured['shared_config_cache_present']) {
            return 'Cache konfigurasi bersama bootstrap/cache/config.php ada. Hapus berkas itu. Tes memakai cache terpisah dan tidak dijalankan.';
        }

        $cacheName = basename(str_replace('\\', '/', $configured['config_cache_path']));

        if ($cacheName !== self::CACHE_BASENAME) {
            return 'Cache konfigurasi tes belum dipisah ke config-testing.php. Migrasi uji tidak dijalankan.';
        }

        if ($configured['url_present']) {
            return 'URL koneksi basis data mengalahkan host dan nama yang diperiksa. Migrasi uji tidak dijalankan.';
        }

        if ($configured['driver'] !== 'mysql') {
            return 'Driver basis data uji bukan mysql. Migrasi uji tidak dijalankan.';
        }

        if (! in_array($configured['host'], ['127.0.0.1', 'localhost'], true)) {
            return 'Host basis data uji tidak ada pada daftar yang diizinkan. Migrasi uji tidak dijalankan.';
        }

        if ($configured['port'] !== '3306') {
            return 'Port basis data uji tidak diizinkan. Migrasi uji tidak dijalankan.';
        }

        if ($configured['database'] !== self::DATABASE) {
            return 'Nama basis data bukan sukmades_testing. Target operasional atau tidak dikenal ditolak sebelum migrasi.';
        }

        if ($configured['username'] !== self::USERNAME) {
            return 'Pengguna basis data uji bukan akun yang hanya untuk basis uji. Migrasi uji tidak dijalankan.';
        }

        return null;
    }

    public function identityRefusal(TestingDatabaseIdentity $identity): ?string
    {
        if ($identity->database !== self::DATABASE) {
            return 'Identitas koneksi efektif bukan sukmades_testing. Migrasi uji tidak dijalankan.';
        }

        $user = strtolower($identity->currentUser);

        if (! str_starts_with($user, self::USERNAME.'@')) {
            return 'Pengguna koneksi efektif bukan akun basis uji. Migrasi uji tidak dijalankan.';
        }

        foreach ($identity->grants as $grant) {
            if (! $this->grantIsLimited($grant)) {
                return 'Hak pengguna uji menjangkau basis data di luar sukmades_testing. Migrasi uji tidak dijalankan.';
            }
        }

        if ($identity->grants === []) {
            return 'Hak pengguna uji tidak terbaca. Migrasi uji tidak dijalankan.';
        }

        return null;
    }

    private function grantIsLimited(string $grant): bool
    {
        $plain = str_replace('`', '', $grant);

        if (preg_match('/^GRANT USAGE ON \*\.\* TO /i', $plain) === 1) {
            return true;
        }

        if (preg_match('/ ON \*\.\*/i', $plain) === 1) {
            return false;
        }

        if (preg_match('/ ON ([A-Za-z0-9_]+)\.\*/', $plain, $match) !== 1) {
            return false;
        }

        return $match[1] === self::DATABASE;
    }
}
