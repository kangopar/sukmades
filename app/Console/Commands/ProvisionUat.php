<?php

namespace App\Console\Commands;

use App\Domain\Instrument\EqualElementWeights;
use App\Domain\Instrument\InstrumentCatalog;
use App\Domain\Instrument\InstrumentPackageCatalog;
use App\Models\AccessAssignment;
use App\Models\Instrument;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\StandardRevision;
use App\Models\SurveyConfiguration;
use App\Models\SurveyConfigurationService;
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
        $kecamatanA = Territory::query()->updateOrCreate(
            ['code' => 'UAT-KEC-A'],
            ['kind' => 'kecamatan', 'parent_id' => $kabupaten->id, 'name' => 'Kecamatan A UAT', 'source' => 'internal'],
        );
        $kecamatanB = Territory::query()->updateOrCreate(
            ['code' => 'UAT-KEC-B'],
            ['kind' => 'kecamatan', 'parent_id' => $kabupaten->id, 'name' => 'Kecamatan B UAT', 'source' => 'internal'],
        );
        $desaA1 = Territory::query()->updateOrCreate(
            ['code' => 'UAT-DES-A1'],
            ['kind' => 'desa', 'parent_id' => $kecamatanA->id, 'name' => 'Desa A1 UAT', 'source' => 'internal'],
        );
        Territory::query()->updateOrCreate(
            ['code' => 'UAT-DES-A2'],
            ['kind' => 'desa', 'parent_id' => $kecamatanA->id, 'name' => 'Desa A2 UAT', 'source' => 'internal'],
        );
        $kelurahanA3 = Territory::query()->updateOrCreate(
            ['code' => 'UAT-KEL-A3'],
            ['kind' => 'kelurahan', 'parent_id' => $kecamatanA->id, 'name' => 'Kelurahan A3 UAT', 'source' => 'internal'],
        );
        $desaB1 = Territory::query()->updateOrCreate(
            ['code' => 'UAT-DES-B1'],
            ['kind' => 'desa', 'parent_id' => $kecamatanB->id, 'name' => 'Desa B1 UAT', 'source' => 'internal'],
        );

        $password = Str::password(24, symbols: false);
        $accounts = [
            ['uat.super', 'Super Admin UAT', 'super_admin', $kabupaten->id],
            ['uat.kecamatan', 'Admin Kecamatan UAT', 'admin_kecamatan', $kecamatanA->id],
            ['uat.desa', 'Admin Desa UAT', 'admin_desa', $desaA1->id],
            ['uat.kelurahan', 'Admin Kelurahan UAT', 'admin_desa', $kelurahanA3->id],
            ['uat.reviewer', 'Reviewer UAT', 'reviewer', $kabupaten->id],
            ['uat.pimpinan', 'Pimpinan UAT', 'pimpinan', $kabupaten->id],
            ['uat.auditor', 'Auditor UAT', 'auditor', $kecamatanA->id],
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

        $combined = User::query()->updateOrCreate(
            ['username' => 'uat.ganda'],
            [
                'name' => 'Admin Desa A1 dan Reviewer B1 UAT',
                'email' => 'uat.ganda@uat.invalid',
                'password' => Hash::make($password),
            ],
        );
        $combined->forceFill(['email_verified_at' => now(), 'disabled_at' => null])->save();
        $this->assign($combined, 'admin_desa', (int) $desaA1->id);
        $this->assign($combined, 'reviewer', (int) $desaB1->id);
        $this->prepareSurvey((int) $desaA1->id);

        $path = storage_path('app/uat-secret.txt');
        file_put_contents($path, $password);
        $this->info('Akun UAT siap. Rahasia tidak dicetak.');

        return self::SUCCESS;
    }

    private function assign(User $user, string $role, int $territoryId): void
    {
        AccessAssignment::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'role_id' => Role::findByName($role, 'web')->id,
                'territory_id' => $territoryId,
            ],
            ['is_active' => true],
        );
    }

    private function prepareSurvey(int $territoryId): void
    {
        if ((int) DB::table('survey_configurations')->count() === 0
            && (int) DB::table('survey_submissions')->count() === 0) {
            InstrumentCatalog::replace();
        }

        foreach (Instrument::query()->whereIn('family', ['spkp', 'spak'])->get() as $instrument) {
            $version = $instrument->versions()->orderByDesc('number')->first();

            if ($version !== null && $instrument->verification_status !== 'verified') {
                EqualElementWeights::accept($instrument, $version, 'D-033. Data UAT sintetis.');
            }
        }

        if (SurveyConfiguration::query()->where('code', 'UAT-A1-AKTIF')->exists()) {
            return;
        }

        $version = Instrument::query()->where('family', 'spkp')->first()?->versions()->orderByDesc('number')->first();

        if ($version === null) {
            return;
        }

        $type = ServiceType::query()->updateOrCreate(
            ['code' => 'UAT-ADM'],
            ['name' => 'Administrasi UAT', 'is_active' => true],
        );
        $service = Service::query()->updateOrCreate(
            ['code' => 'UAT-LAY-A1'],
            [
                'territory_id' => $territoryId,
                'service_type_id' => $type->id,
                'name' => 'Layanan Desa A1 UAT',
                'status' => 'active',
            ],
        );
        $revision = StandardRevision::query()->firstOrCreate(
            ['service_id' => $service->id, 'number' => 1],
            ['status' => 'published', 'published_at' => now()],
        );
        $configuration = SurveyConfiguration::query()->create([
            'territory_id' => $territoryId,
            'instrument_version_id' => $version->id,
            'name' => 'Periode aktif Desa A1 UAT',
            'code' => 'UAT-A1-AKTIF',
            'starts_on' => '2026-01-01',
            'ends_on' => '2026-12-31',
            'starts_at' => '2025-12-31 17:00:00',
            'ends_exclusive_at' => '2026-12-31 17:00:00',
            'target_unique' => 1,
            'target_mode' => 'hard',
            'sampling_method' => 'kuota purposif',
            'cooldown_hours' => 168,
            'repeat_policy' => 'Data UAT. Bukan operasional.',
            'status' => 'published',
            'result_publication_status' => 'unpublished',
            'public_token' => Str::random(40),
            'published_at' => now(),
        ]);
        SurveyConfigurationService::query()->create([
            'survey_configuration_id' => $configuration->id,
            'service_id' => $service->id,
            'standard_revision_id' => $revision->id,
        ]);
        app(InstrumentPackageCatalog::class)->attachAnchor($configuration);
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
