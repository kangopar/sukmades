<?php

declare(strict_types=1);

namespace App\Domain\Master;

use App\Domain\Access\AccessAuditor;
use App\Models\AccessAssignment;
use App\Models\DomicileArea;
use App\Models\Territory;
use App\Models\TerritorySourceCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class BanyuwangiAccountImporter
{
    /**
     * @param  list<array{name: string, units: list<array{name: string, kind: string}>}>  $districts
     * @return array{kecamatan: int, desa: int, kelurahan: int, akun_baru: int, kode_bps: int}
     */
    public function import(array $districts, string $password): array
    {
        $regency = Territory::query()->updateOrCreate(
            ['source' => 'internal', 'kind' => 'kabupaten', 'code' => 'KAB-BANYUWANGI'],
            ['name' => 'Kabupaten Banyuwangi', 'parent_id' => null],
        );
        $this->sourceCode($regency, 'kabupaten', '3510');

        $bpsDistricts = DomicileArea::query()
            ->where('parent_code', '3510')
            ->where('kind', 'kecamatan')
            ->get()
            ->keyBy(fn (DomicileArea $area): string => $this->key($area->name));

        $districtRole = Role::findByName('admin_kecamatan', 'web')->id;
        $villageRole = Role::findByName('admin_desa', 'web')->id;
        $created = 0;
        $matched = 1;
        $desa = 0;
        $kelurahan = 0;

        DB::transaction(function () use ($districts, $password, $regency, $bpsDistricts, $districtRole, $villageRole, &$created, &$matched, &$desa, &$kelurahan): void {
            foreach ($districts as $district) {
                $territory = Territory::query()->updateOrCreate(
                    ['source' => 'internal', 'kind' => 'kecamatan', 'code' => $this->code('BWI-KEC', $district['name'])],
                    ['name' => $district['name'], 'parent_id' => $regency->id],
                );
                $bps = $bpsDistricts->get($this->key($district['name']));

                if ($bps instanceof DomicileArea) {
                    $this->sourceCode($territory, 'kecamatan', $bps->code);
                    $matched++;
                }

                $created += $this->account(
                    $this->username('kec', $district['name']),
                    'Admin Kecamatan '.$district['name'],
                    $password,
                    $districtRole,
                    $territory,
                );

                $villages = $bps instanceof DomicileArea
                    ? DomicileArea::query()->where('parent_code', $bps->code)->where('kind', 'desa')->get()->keyBy(fn (DomicileArea $area): string => $this->key($area->name))
                    : collect();

                foreach ($district['units'] as $unit) {
                    $kind = $unit['kind'] === 'kelurahan' ? 'kelurahan' : 'desa';
                    $prefix = $kind === 'kelurahan' ? 'BWI-KEL' : 'BWI-DES';
                    $child = Territory::query()->updateOrCreate(
                        ['source' => 'internal', 'kind' => $kind, 'code' => $this->code($prefix, $district['name'], $unit['name'])],
                        ['name' => $unit['name'], 'parent_id' => $territory->id],
                    );
                    $bpsVillage = $villages->get($this->key($unit['name']))
                        ?? $villages->get($this->aliases()[$this->key($unit['name'])] ?? '');

                    if ($bpsVillage instanceof DomicileArea) {
                        $this->sourceCode($child, $kind, $bpsVillage->code);
                        $matched++;
                    }

                    $accountPrefix = $kind === 'kelurahan' ? 'kel' : 'desa';
                    $label = $kind === 'kelurahan' ? 'Admin Kelurahan ' : 'Admin Desa ';
                    $created += $this->account(
                        $this->username($accountPrefix, $district['name'], $unit['name']),
                        $label.$unit['name'],
                        $password,
                        $villageRole,
                        $child,
                    );

                    if ($kind === 'kelurahan') {
                        $kelurahan++;
                    } else {
                        $desa++;
                    }
                }
            }
        });

        $superAdmin = User::query()->where('username', 'superadmin')->first();

        if ($superAdmin !== null) {
            AccessAssignment::query()->updateOrCreate(
                [
                    'user_id' => $superAdmin->id,
                    'role_id' => Role::findByName('super_admin', 'web')->id,
                    'territory_id' => $regency->id,
                ],
                ['is_active' => true, 'revoked_at' => null],
            );
            app(AccessAuditor::class)->record($superAdmin, 'banyuwangi.accounts.ready', null, null, $regency, [
                'kecamatan' => count($districts),
                'desa' => $desa,
                'kelurahan' => $kelurahan,
                'akun_baru' => $created,
            ]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return [
            'kecamatan' => count($districts),
            'desa' => $desa,
            'kelurahan' => $kelurahan,
            'akun_baru' => $created,
            'kode_bps' => $matched,
        ];
    }

    private function account(string $username, string $name, string $password, int $roleId, Territory $territory): int
    {
        $user = User::query()->where('username', $username)->first();
        $created = 0;

        if ($user === null) {
            $user = User::query()->create([
                'name' => $name,
                'username' => $username,
                'email' => $username.'@sukmades.test',
                'password' => $password,
            ]);
            $created = 1;
        }

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        AccessAssignment::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'role_id' => $roleId,
                'territory_id' => $territory->id,
            ],
            ['is_active' => true, 'revoked_at' => null],
        );

        return $created;
    }

    private function sourceCode(Territory $territory, string $kind, string $code): void
    {
        TerritorySourceCode::query()->updateOrCreate(
            ['source' => 'bps', 'kind' => $kind, 'source_code' => $code],
            ['territory_id' => $territory->id],
        );
    }

    private function code(string $prefix, string ...$parts): string
    {
        $slug = strtoupper(implode('-', array_map(
            fn (string $part): string => str_replace('_', '-', Str::slug($part, '-')),
            $parts,
        )));
        $code = $prefix.'-'.$slug;

        if (strlen($code) <= 64) {
            return $code;
        }

        return substr($code, 0, 55).'-'.substr(hash('sha256', $code), 0, 8);
    }

    private function username(string $prefix, string ...$parts): string
    {
        $slug = $prefix.'_'.implode('_', array_map(
            fn (string $part): string => str_replace('-', '_', Str::slug($part, '_')),
            $parts,
        ));
        $slug = preg_replace('/[^a-z0-9_]/', '', $slug) ?? $prefix;

        if (strlen($slug) < 3) {
            $slug .= '_unit';
        }

        if (strlen($slug) <= 50) {
            return $slug;
        }

        return substr($slug, 0, 41).'_'.substr(hash('sha256', $slug), 0, 8);
    }

    /**
     * @return array<string, string>
     */
    private function aliases(): array
    {
        return [
            'kalipahit' => 'kalipait',
            'kemendung' => 'kumendung',
            'pengantigan' => 'pengatigan',
            'seneporejo' => 'sineporejo',
            'stail' => 'setail',
            'sumberbuluh' => 'sumberbulu',
        ];
    }

    private function key(string $name): string
    {
        $name = Str::ascii(mb_strtolower($name));

        return preg_replace('/[^a-z0-9]+/', '', $name) ?? '';
    }
}
