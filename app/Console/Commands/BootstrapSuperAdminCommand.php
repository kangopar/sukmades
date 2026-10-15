<?php

namespace App\Console\Commands;

use App\Domain\Access\AccessAuditor;
use App\Models\AccessAssignment;
use App\Models\Territory;
use App\Models\User;
use Database\Seeders\AccessCatalogSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class BootstrapSuperAdminCommand extends Command
{
    protected $signature = 'access:bootstrap-super-admin {email} {--name=Super Admin Kabupaten} {--username=} {--code=} {--territory-name=}';

    protected $description = 'Membuat atau memulihkan satu Super Admin Kabupaten. Password hanya dibaca dari environment.';

    public function handle(): int
    {
        $password = config('access.bootstrap_password');

        if (! is_string($password) || $password === '') {
            $this->error('SUKMADES_BOOTSTRAP_PASSWORD kosong. Password tidak dibaca dari repository.');

            return self::FAILURE;
        }

        $this->callSilent('db:seed', ['--class' => AccessCatalogSeeder::class, '--force' => true]);

        $code = (string) $this->option('code');
        $territoryName = (string) $this->option('territory-name');

        if ($code === '' || $territoryName === '') {
            $this->error('Kode dan nama wilayah kabupaten wajib diisi. Password tidak dibaca dari repository.');

            return self::FAILURE;
        }

        $territory = Territory::query()->firstOrCreate(
            ['source' => 'internal', 'kind' => 'kabupaten', 'code' => $code],
            ['name' => $territoryName, 'parent_id' => null],
        );

        if ($territory->kind !== 'kabupaten') {
            $this->error('Kode wilayah itu bukan kabupaten.');

            return self::FAILURE;
        }

        $email = (string) $this->argument('email');
        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $username = strtolower((string) ($this->option('username') ?: Str::of(Str::before($email, '@'))->replaceMatches('/[^a-z0-9_]/', '')));
            $user = User::query()->create([
                'name' => (string) $this->option('name'),
                'username' => $username === '' ? 'superadmin' : $username,
                'email' => $email,
                'password' => $password,
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $role = Role::findByName('super_admin', 'web');

        AccessAssignment::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'role_id' => $role->id,
                'territory_id' => $territory->id,
            ],
            [
                'is_active' => true,
                'revoked_at' => null,
            ],
        );

        app(AccessAuditor::class)->record(null, 'assignment.granted', $user, null, $territory, [
            'role' => 'super_admin',
            'source' => 'bootstrap',
        ]);

        $this->info('Super Admin Kabupaten siap untuk '.$email.'.');

        return self::SUCCESS;
    }
}
