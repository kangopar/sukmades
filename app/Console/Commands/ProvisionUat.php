<?php

namespace App\Console\Commands;

use App\Models\AccessAssignment;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;
use Spatie\Permission\Models\Role;

class ProvisionUat extends Command
{
    protected $signature = 'uat:provision';

    protected $description = 'Menyediakan wilayah dan akun sintetis hanya pada sukmades_testing.';

    public function handle(): int
    {
        $this->guard();
        $this->call('db:seed', ['--class' => AccessCatalogSeeder::class, '--force' => true]);

        $kabupaten = Territory::query()->updateOrCreate(
            ['code' => 'UAT-KAB'],
            ['kind' => 'kabupaten', 'name' => 'Kabupaten UAT', 'source' => 'internal'],
        );
        $utara = Territory::query()->updateOrCreate(
            ['code' => 'UAT-KEC-U'],
            ['kind' => 'kecamatan', 'parent_id' => $kabupaten->id, 'name' => 'Kecamatan Utara UAT', 'source' => 'internal'],
        );
        $selatan = Territory::query()->updateOrCreate(
            ['code' => 'UAT-KEC-S'],
            ['kind' => 'kecamatan', 'parent_id' => $kabupaten->id, 'name' => 'Kecamatan Selatan UAT', 'source' => 'internal'],
        );
        Territory::query()->updateOrCreate(
            ['code' => 'UAT-DES-U'],
            ['kind' => 'desa', 'parent_id' => $utara->id, 'name' => 'Desa Utara UAT', 'source' => 'internal'],
        );
        Territory::query()->updateOrCreate(
            ['code' => 'UAT-DES-S'],
            ['kind' => 'desa', 'parent_id' => $selatan->id, 'name' => 'Desa Selatan UAT', 'source' => 'internal'],
        );
        $kelurahan = Territory::query()->updateOrCreate(
            ['code' => 'UAT-KEL-U'],
            ['kind' => 'kelurahan', 'parent_id' => $utara->id, 'name' => 'Kelurahan Utara UAT', 'source' => 'internal'],
        );

        $password = Str::password(24, symbols: false);
        $accounts = [
            ['uat.super', 'Super Admin UAT', 'super_admin', $kabupaten->id],
            ['uat.kecamatan', 'Admin Kecamatan UAT', 'admin_kecamatan', $utara->id],
            ['uat.desa', 'Admin Desa UAT', 'admin_desa', Territory::query()->where('code', 'UAT-DES-U')->value('id')],
            ['uat.kelurahan', 'Admin Kelurahan UAT', 'admin_desa', $kelurahan->id],
            ['uat.reviewer', 'Reviewer UAT', 'reviewer', $kabupaten->id],
            ['uat.pimpinan', 'Pimpinan UAT', 'pimpinan', $kabupaten->id],
            ['uat.auditor', 'Auditor UAT', 'auditor', $utara->id],
        ];

        foreach ($accounts as [$username, $name, $role, $territoryId]) {
            $user = User::query()->updateOrCreate(
                ['username' => $username],
                [
                    'name' => $name,
                    'email' => $username.'@uat.invalid',
                    'password' => Hash::make($password),
                ],
            );
            $user->forceFill(['email_verified_at' => now(), 'disabled_at' => null])->save();
            $roleId = Role::findByName($role, 'web')->id;
            AccessAssignment::query()->updateOrCreate(
                ['user_id' => $user->id, 'role_id' => $roleId, 'territory_id' => $territoryId],
                ['is_active' => true],
            );
        }

        $path = storage_path('app/uat-secret.txt');
        file_put_contents($path, $password);
        $this->info('Akun UAT siap. Rahasia tidak dicetak.');

        return self::SUCCESS;
    }

    private function guard(): void
    {
        $database = (string) DB::scalar('SELECT DATABASE()');
        $user = strtolower((string) DB::scalar('SELECT CURRENT_USER()'));

        if ($database !== 'sukmades_testing' || ! str_starts_with($user, 'sukmades_testing@')) {
            throw new RuntimeException('Provision UAT ditolak karena koneksi bukan basis uji.');
        }
    }
}
