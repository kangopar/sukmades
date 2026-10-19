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
                'permissions' => PermissionCatalog::names(),
            ],
            'admin_kecamatan' => [
                'label' => 'Admin Kecamatan',
                'kinds' => ['kecamatan'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'services.view',
                    'standards.view',
                    'instruments.view',
                    'reports.view',
                    'reports.export',
                    'followups.view',
                    'followups.create',
                    'followups.update',
                    'followups.reopen',
                    'feedback.view',
                    'feedback.triage',
                    'feedback.assign',
                    'survey_configs.view',
                    'analytics.view',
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
                    'instruments.view',
                    'standards.create',
                    'standards.update',
                    'standards.submit',
                    'survey_configs.view',
                    'survey_configs.create',
                    'reports.view',
                    'reports.export',
                    'followups.view',
                    'followups.manage',
                    'followups.update',
                    'feedback.view',
                    'feedback.triage',
                    'analytics.view',
                ],
            ],
            'reviewer' => [
                'label' => 'Reviewer',
                'kinds' => ['kabupaten', 'kecamatan', 'desa', 'kelurahan'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'standards.view',
                    'instruments.view',
                    'instruments.review',
                    'standards.review',
                    'survey_configs.view',
                    'survey_configs.review',
                    'feedback.view',
                    'followups.view',
                    'followups.verify',
                ],
            ],
            'pimpinan' => [
                'label' => 'Pimpinan',
                'kinds' => ['kabupaten', 'kecamatan', 'desa', 'kelurahan'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'services.view',
                    'standards.view',
                    'instruments.view',
                    'reports.view',
                    'reports.export',
                    'followups.view',
                    'feedback.view',
                    'survey_configs.view',
                    'analytics.view',
                ],
            ],
            'auditor' => [
                'label' => 'Auditor',
                'kinds' => ['kabupaten', 'kecamatan', 'desa', 'kelurahan'],
                'permissions' => [
                    'dashboard.view',
                    'territories.view',
                    'services.view',
                    'standards.view',
                    'instruments.view',
                    'reports.view',
                    'reports.export',
                    'followups.view',
                    'audits.view',
                    'audits.export',
                    'feedback.view',
                    'survey_configs.view',
                    'analytics.view',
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
