<?php

namespace App\Domain\Access;

final class RoleCatalog
{
    /**
     * Role adalah template izin. Cakupan wilayah tidak ada di sini.
     *
     * @return array<string, array{label: string, kinds: list<string>, permissions: list<string>}>
     */
    public static function definitions(): array
    {
        return [
            'super_admin' => [
                'label' => 'Super Admin Kabupaten',
                'kinds' => ['kabupaten'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'territories.manage',
                    'users.view',
                    'users.create',
                    'users.update',
                    'users.disable',
                    'access.manage',
                    'services.view',
                    'services.create',
                    'services.update',
                    'services.archive',
                    'service_categories.view',
                    'service_categories.manage',
                    'catalogs.view',
                    'catalogs.manage',
                    'standards.view',
                    'standards.create',
                    'standards.update',
                    'survey_configs.view',
                    'survey_configs.create',
                    'survey_configs.update',
                    'survey_configs.delete',
                    'responses.view',
                    'reports.view',
                    'followups.view',
                    'audits.view',
                    'components.view',
                    'integrations.manage',
                ],
            ],
            'admin_kecamatan' => [
                'label' => 'Admin Kecamatan',
                'kinds' => ['kecamatan'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'reports.view',
                    'reports.export',
                    'followups.view',
                    'survey_configs.view',
                ],
            ],
            'admin_desa' => [
                'label' => 'Admin Desa',
                'kinds' => ['desa', 'kelurahan'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'services.view',
                    'services.create',
                    'services.update',
                    'services.archive',
                    'standards.view',
                    'standards.create',
                    'standards.update',
                    'standards.submit',
                    'survey_configs.view',
                    'survey_configs.create',
                    'followups.view',
                    'followups.manage',
                ],
            ],
            'reviewer' => [
                'label' => 'Reviewer',
                'kinds' => ['kabupaten', 'kecamatan', 'desa', 'kelurahan'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'standards.view',
                    'standards.review',
                    'survey_configs.view',
                ],
            ],
            'pimpinan' => [
                'label' => 'Pimpinan',
                'kinds' => ['kabupaten', 'kecamatan', 'desa', 'kelurahan'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'reports.view',
                    'reports.export',
                    'followups.view',
                    'survey_configs.view',
                ],
            ],
            'auditor' => [
                'label' => 'Auditor',
                'kinds' => ['kabupaten', 'kecamatan', 'desa', 'kelurahan'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'reports.view',
                    'audits.view',
                    'survey_configs.view',
                ],
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function kinds(string $role): array
    {
        return self::definitions()[$role]['kinds'] ?? [];
    }

    public static function label(string $role): string
    {
        return self::definitions()[$role]['label'] ?? $role;
    }
}
