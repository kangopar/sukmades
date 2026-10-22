<?php

use App\Domain\Instrument\InstrumentPackageCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $tables = config('permission.table_names');
        $permissionIds = DB::table($tables['permissions'])
            ->whereIn('name', [
                'instruments.view',
                'instruments.create',
                'instruments.update',
                'instruments.review',
                'instruments.activate',
                'instruments.archive',
                'territories.view',
            ])
            ->pluck('id');
        $roleIds = DB::table($tables['roles'])->where('name', '!=', 'super_admin')->pluck('id');

        if ($permissionIds->isNotEmpty() && $roleIds->isNotEmpty()) {
            DB::table($tables['role_has_permissions'])
                ->whereIn('permission_id', $permissionIds)
                ->whereIn('role_id', $roleIds)
                ->delete();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        app(InstrumentPackageCatalog::class)->widenAnchorPackages();
    }

    public function down(): void
    {
        // Izin instrumen tidak dikembalikan. Paket yang sudah memuat SPKP dan SPAK tidak disempitkan.
    }
};
