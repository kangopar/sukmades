/**
 * Fixture dasbor admin. Tiga ratus baris dihitung di sini.
 * Tidak memuat NIK. Bukan data produksi dan bukan indeks resmi.
 */
import {
    type DemoService,
    type District,
    type Village,
    districts,
    services,
    skmElements,
    statuteComponents,
    villages,
    scoreOptions,
} from '@/data/demo';

export type DemoRoleId =
    | 'kabupaten'
    | 'kecamatan'
    | 'desa'
    | 'reviewer'
    | 'pimpinan'
    | 'auditor';

export type AdminPageId =
    | 'dashboard'
    | 'wilayah'
    | 'standar'
    | 'tinjauan'
    | 'konfigurasi'
    | 'instrumen'
    | 'respons'
    | 'laporan'
    | 'ekspor'
    | 'pengguna'
    | 'audit'
    | 'tindak'
    | 'komponen';

export type AdminFilters = {
    period: 'all' | '2026-09' | '2026-10';
    district: string;
    village: string;
    service: string;
    configuration: string;
};

export type DemoRole = {
    id: DemoRoleId;
    label: string;
    userId: string;
    userName: string;
    scopeLabel: string;
    districtCode: string | null;
    villageCode: string | null;
    identity: boolean;
    pages: AdminPageId[];
};

export type AdminConfiguration = {
    token: string;
    name: string;
    villageCode: string;
    serviceCodes: string[];
    review: 'draft' | 'diajukan' | 'disetujui' | 'perlu revisi';
    publication: 'belum' | 'dipublikasikan';
    paused: boolean;
    resultPublished: boolean;
    startDate: string;
    endDate: string;
    uniqueTarget: number;
    targetMode: 'monitoring' | 'hard_quota';
    sampling: string;
    skm: boolean;
    spkp: boolean;
    spak: boolean;
    instrumentState: 'draft';
};

export type AdminResponse = {
    id: string;
    configurationToken: string;
    serviceCode: string;
    villageCode: string;
    respondentCode: string;
    submittedAt: string;
    scores: number[];
    reasons: { elementIndex: number; text: string }[];
    cancelled: boolean;
    spkpScores: number[] | null;
    spakScores: number[] | null;
};

export type StandardRevision = {
    id: string;
    serviceCode: string;
    version: number;
    status:
        | 'draft'
        | 'diajukan'
        | 'disetujui'
        | 'perlu revisi'
        | 'dipublikasikan';
    submittedBy: string;
    fields: Record<number, string>;
    note: string;
};

const allPages: AdminPageId[] = [
    'dashboard',
    'wilayah',
    'standar',
    'tinjauan',
    'konfigurasi',
    'instrumen',
    'respons',
    'laporan',
    'ekspor',
    'pengguna',
    'audit',
    'tindak',
    'komponen',
];

export function canMutateDemo(roleId: DemoRoleId): boolean {
    return roleId === 'kabupaten' || roleId === 'kecamatan' || roleId === 'desa';
}

export const demoRoles: DemoRole[] = [
    {
        id: 'kabupaten',
        label: 'Admin Kabupaten',
        userId: 'demo-user-kab',
        userName: 'DEMO Admin Kabupaten',
        scopeLabel: 'Seluruh kabupaten demo',
        districtCode: null,
        villageCode: null,
        identity: true,
        pages: allPages,
    },
    {
        id: 'kecamatan',
        label: 'Admin Kecamatan',
        userId: 'demo-user-kec',
        userName: 'DEMO Admin Kecamatan',
        scopeLabel: 'Kecamatan Sumberejo',
        districtCode: 'DEMO-KEC-SUMBEREJO',
        villageCode: null,
        identity: false,
        pages: [
            'dashboard',
            'wilayah',
            'standar',
            'tinjauan',
            'konfigurasi',
            'instrumen',
            'respons',
            'laporan',
            'tindak',
            'komponen',
        ],
    },
    {
        id: 'desa',
        label: 'Admin Desa',
        userId: 'demo-user-desa',
        userName: 'DEMO Admin Desa',
        scopeLabel: 'Desa Mulyosari',
        districtCode: 'DEMO-KEC-SUMBEREJO',
        villageCode: 'DEMO-DES-MULYOSARI',
        identity: false,
        pages: [
            'dashboard',
            'wilayah',
            'standar',
            'tinjauan',
            'konfigurasi',
            'instrumen',
            'respons',
            'laporan',
            'tindak',
            'komponen',
        ],
    },
    {
        id: 'reviewer',
        label: 'Reviewer',
        userId: 'demo-user-rev',
        userName: 'DEMO Reviewer',
        scopeLabel: 'Tinjauan seluruh unit demo',
        districtCode: null,
        villageCode: null,
        identity: false,
        pages: ['dashboard', 'standar', 'tinjauan', 'instrumen', 'komponen'],
    },
    {
        id: 'pimpinan',
        label: 'Pimpinan',
        userId: 'demo-user-pim',
        userName: 'DEMO Pimpinan',
        scopeLabel: 'Laporan seluruh kabupaten demo',
        districtCode: null,
        villageCode: null,
        identity: false,
        pages: [
            'dashboard',
            'instrumen',
            'respons',
            'laporan',
            'ekspor',
            'tindak',
            'komponen',
        ],
    },
    {
        id: 'auditor',
        label: 'Auditor',
        userId: 'demo-user-aud',
        userName: 'DEMO Auditor',
        scopeLabel: 'Jejak audit dan laporan demo',
        districtCode: null,
        villageCode: null,
        identity: false,
        pages: ['dashboard', 'respons', 'laporan', 'audit', 'komponen'],
    },
];

export const adminConfigurations: AdminConfiguration[] = [
    {
        token: 'demo-7f3a9c-mulyosari',
        name: 'SKM layanan surat Desa Mulyosari',
        villageCode: 'DEMO-DES-MULYOSARI',
        serviceCodes: ['DEMO-LAY-SKU', 'DEMO-LAY-DOM'],
        review: 'disetujui',
        publication: 'dipublikasikan',
        paused: false,
        resultPublished: false,
        startDate: '2026-10-01',
        endDate: '2026-10-31',
        uniqueTarget: 100,
        targetMode: 'monitoring',
        sampling: 'Tautan publik. Bukan sampel acak.',
        skm: true,
        spkp: false,
        spak: false,
        instrumentState: 'draft',
    },
    {
        token: 'demo-1b6e20-sukamaju',
        name: 'SKM Desa Sukamaju',
        villageCode: 'DEMO-DES-SUKAMAJU',
        serviceCodes: [],
        review: 'draft',
        publication: 'belum',
        paused: false,
        resultPublished: false,
        startDate: '2026-11-01',
        endDate: '2026-11-30',
        uniqueTarget: 80,
        targetMode: 'monitoring',
        sampling: 'Metode belum ditetapkan.',
        skm: true,
        spkp: false,
        spak: false,
        instrumentState: 'draft',
    },
    {
        token: 'demo-9c4d11-krajan',
        name: 'SKM Kelurahan Krajan',
        villageCode: 'DEMO-KEL-KRAJAN',
        serviceCodes: ['DEMO-LAY-ADM'],
        review: 'disetujui',
        publication: 'dipublikasikan',
        paused: false,
        resultPublished: false,
        startDate: '2026-08-01',
        endDate: '2026-09-30',
        uniqueTarget: 60,
        targetMode: 'monitoring',
        sampling: 'Tautan publik. Bukan sampel acak.',
        skm: true,
        spkp: true,
        spak: true,
        instrumentState: 'draft',
    },
    {
        token: 'demo-2a8f55-tegalrejo',
        name: 'SKM Desa Tegalrejo',
        villageCode: 'DEMO-DES-TEGALREJO',
        serviceCodes: ['DEMO-LAY-LEG'],
        review: 'disetujui',
        publication: 'dipublikasikan',
        paused: true,
        resultPublished: false,
        startDate: '2026-10-01',
        endDate: '2026-10-31',
        uniqueTarget: 50,
        targetMode: 'monitoring',
        sampling: 'Tautan publik. Bukan sampel acak.',
        skm: true,
        spkp: false,
        spak: false,
        instrumentState: 'draft',
    },
    {
        token: 'demo-6e0b77-sumberagung',
        name: 'SKM Desa Sumberagung',
        villageCode: 'DEMO-DES-SUMBERAGUNG',
        serviceCodes: ['DEMO-LAY-NIKAH'],
        review: 'disetujui',
        publication: 'dipublikasikan',
        paused: false,
        resultPublished: false,
        startDate: '2026-10-01',
        endDate: '2026-10-31',
        uniqueTarget: 30,
        targetMode: 'hard_quota',
        sampling: 'Tautan publik. Kuota keras demo.',
        skm: true,
        spkp: false,
        spak: false,
        instrumentState: 'draft',
    },
];

export const aggregationAt = '2026-10-08T06:40:00.000Z';

export const spkpItems = [
    'Butir demo SPKP 1',
    'Butir demo SPKP 2',
    'Butir demo SPKP 3',
    'Butir demo SPKP 4',
];
export const spakItems = [
    'Butir demo SPAK 1',
    'Butir demo SPAK 2',
    'Butir demo SPAK 3',
    'Butir demo SPAK 4',
];

const reasonTexts = [
    'Antrean demo terlalu lama.',
    'Berkas demo diminta berulang.',
    'Penjelasan petugas demo kurang jelas.',
    'Ruang tunggu demo sempit.',
];

function stamp(month: number, day: number): string {
    return new Date(Date.UTC(2026, month - 1, day, 3, 0, 0)).toISOString();
}

function scoreAt(index: number, element: number): number {
    const roll = (index * 17 + element * 13) % 100;

    if (roll < 8) {
        return 1;
    }

    if (roll < 22) {
        return 2;
    }

    if (roll < 70) {
        return 3;
    }

    return 4;
}

function buildResponses(): AdminResponse[] {
    const plan = [
        {
            token: 'demo-7f3a9c-mulyosari',
            count: 140,
            month: 10,
            pool: 100,
            services: ['DEMO-LAY-SKU', 'DEMO-LAY-DOM'],
            zone: false,
        },
        {
            token: 'demo-9c4d11-krajan',
            count: 80,
            month: 9,
            pool: 55,
            services: ['DEMO-LAY-ADM'],
            zone: true,
        },
        {
            token: 'demo-6e0b77-sumberagung',
            count: 50,
            month: 10,
            pool: 30,
            services: ['DEMO-LAY-NIKAH'],
            zone: false,
        },
        {
            token: 'demo-2a8f55-tegalrejo',
            count: 30,
            month: 10,
            pool: 24,
            services: ['DEMO-LAY-LEG'],
            zone: false,
        },
    ];
    const rows: AdminResponse[] = [];
    let sequence = 1;

    for (const item of plan) {
        const villageCode =
            adminConfigurations.find((config) => config.token === item.token)
                ?.villageCode ?? '';

        for (let index = 0; index < item.count; index += 1) {
            const slot = index < item.pool ? index : index % item.pool;
            const day = (slot % 20) + 1;
            const repeat = index >= item.pool;
            const scores = skmElements.map((_, element) =>
                scoreAt(sequence, element),
            );
            const reasons = scores.flatMap((value, elementIndex) =>
                value === 1
                    ? [
                          {
                              elementIndex,
                              text: reasonTexts[
                                  (sequence + elementIndex) % reasonTexts.length
                              ],
                          },
                      ]
                    : [],
            );

            rows.push({
                id: `DEMO-RSP-${String(sequence).padStart(3, '0')}`,
                configurationToken: item.token,
                serviceCode: item.services[index % item.services.length],
                villageCode,
                respondentCode: `DEMO-R-${item.token.slice(5, 11)}-${String(slot + 1).padStart(3, '0')}`,
                submittedAt: stamp(item.month, repeat ? day + 8 : day),
                scores,
                reasons,
                cancelled: sequence % 17 === 0,
                spkpScores: item.zone
                    ? spkpItems.map((_, element) =>
                          scoreAt(sequence + 3, element),
                      )
                    : null,
                spakScores: item.zone
                    ? spakItems.map((_, element) =>
                          scoreAt(sequence + 5, element),
                      )
                    : null,
            });
            sequence += 1;
        }
    }

    return rows;
}

export const adminResponses = buildResponses();

if (adminResponses.length !== 300) {
    throw new Error(
        `Fixture admin harus 300 baris, didapat ${adminResponses.length}.`,
    );
}

export const emptyFilters: AdminFilters = {
    period: 'all',
    district: '',
    village: '',
    service: '',
    configuration: '',
};

export function roleById(id: DemoRoleId): DemoRole {
    const role = demoRoles.find((item) => item.id === id);

    if (!role) {
        return demoRoles[0];
    }

    return role;
}

export function canOpen(role: DemoRole, page: AdminPageId): boolean {
    return role.pages.includes(page);
}

export function visibleVillages(role: DemoRole): Village[] {
    if (role.villageCode) {
        return villages.filter((village) => village.code === role.villageCode);
    }

    if (role.districtCode) {
        return villages.filter(
            (village) => village.districtCode === role.districtCode,
        );
    }

    return villages;
}

export function visibleDistricts(role: DemoRole): District[] {
    const codes = new Set(
        visibleVillages(role).map((village) => village.districtCode),
    );

    return districts.filter((district) => codes.has(district.code));
}

export function visibleServices(
    role: DemoRole,
    villageCode = '',
): DemoService[] {
    const allowed = new Set(
        visibleVillages(role).map((village) => village.code),
    );

    return services.filter(
        (service) =>
            allowed.has(service.villageCode) &&
            (villageCode === '' || service.villageCode === villageCode),
    );
}

export function wibMonth(iso: string): string {
    const shifted = new Date(new Date(iso).getTime() + 7 * 60 * 60 * 1000);
    const month = String(shifted.getUTCMonth() + 1).padStart(2, '0');

    return `${shifted.getUTCFullYear()}-${month}`;
}

export function formatWib(iso: string): string {
    return new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(new Date(iso));
}

function periodOverlaps(
    config: AdminConfiguration,
    period: AdminFilters['period'],
): boolean {
    if (period === 'all') {
        return true;
    }

    return (
        config.startDate.slice(0, 7) <= period &&
        config.endDate.slice(0, 7) >= period
    );
}

export function matchingConfigurations(
    role: DemoRole,
    filters: AdminFilters,
    extra: AdminConfiguration[] = [],
): AdminConfiguration[] {
    const allowed = new Set(
        visibleVillages(role).map((village) => village.code),
    );

    return [...adminConfigurations, ...extra].filter((config) => {
        if (!allowed.has(config.villageCode)) {
            return false;
        }

        if (filters.village && config.villageCode !== filters.village) {
            return false;
        }

        if (filters.district) {
            const village = villages.find(
                (item) => item.code === config.villageCode,
            );

            if (village?.districtCode !== filters.district) {
                return false;
            }
        }

        if (filters.service && !config.serviceCodes.includes(filters.service)) {
            return false;
        }

        if (filters.configuration && config.token !== filters.configuration) {
            return false;
        }

        return periodOverlaps(config, filters.period);
    });
}

export function filterResponses(
    role: DemoRole,
    filters: AdminFilters,
    source: AdminResponse[] = adminResponses,
): AdminResponse[] {
    const allowed = new Set(
        visibleVillages(role).map((village) => village.code),
    );

    return source.filter((row) => {
        if (!allowed.has(row.villageCode)) {
            return false;
        }

        if (filters.village && row.villageCode !== filters.village) {
            return false;
        }

        if (filters.district) {
            const village = villages.find(
                (item) => item.code === row.villageCode,
            );

            if (village?.districtCode !== filters.district) {
                return false;
            }
        }

        if (filters.service && row.serviceCode !== filters.service) {
            return false;
        }

        if (
            filters.configuration &&
            row.configurationToken !== filters.configuration
        ) {
            return false;
        }

        if (
            filters.period !== 'all' &&
            wibMonth(row.submittedAt) !== filters.period
        ) {
            return false;
        }

        return true;
    });
}

export type ElementStat = {
    label: string;
    count: number;
    average: number;
};

export type AdminSummary = {
    submissions: number;
    valid: number;
    cancelled: number;
    unique: number;
    target: number;
    elements: ElementStat[];
    spkp: ElementStat[];
    spak: ElementStat[];
    trend: { label: string; value: number }[];
    reasons: { element: string; text: string; count: number }[];
};

function mean(values: number[]): number {
    if (values.length === 0) {
        return 0;
    }

    return values.reduce((total, value) => total + value, 0) / values.length;
}

function elementStats(labels: string[], series: number[][]): ElementStat[] {
    return labels.map((label, index) => {
        const values = series
            .map((row) => row[index])
            .filter((value) => Number.isFinite(value));

        return { label, count: values.length, average: mean(values) };
    });
}

export function summarize(
    rows: AdminResponse[],
    configs: AdminConfiguration[],
): AdminSummary {
    const valid = rows.filter((row) => !row.cancelled);
    const unique = new Set(valid.map((row) => row.respondentCode));
    const buckets = new Map<string, number>();

    for (const row of valid) {
        const month = wibMonth(row.submittedAt);
        const day = Number(
            new Date(new Date(row.submittedAt).getTime() + 7 * 60 * 60 * 1000)
                .toISOString()
                .slice(8, 10),
        );
        const week = Math.floor((day - 1) / 7) + 1;
        const label = `${month} pekan ${week}`;
        buckets.set(label, (buckets.get(label) ?? 0) + 1);
    }

    const reasonMap = new Map<
        string,
        { element: string; text: string; count: number }
    >();

    for (const row of valid) {
        for (const reason of row.reasons) {
            const element = skmElements[reason.elementIndex]?.name ?? 'Unsur';
            const key = `${element}|${reason.text}`;
            const current = reasonMap.get(key) ?? {
                element,
                text: reason.text,
                count: 0,
            };
            current.count += 1;
            reasonMap.set(key, current);
        }
    }

    return {
        submissions: rows.length,
        valid: valid.length,
        cancelled: rows.length - valid.length,
        unique: unique.size,
        target: configs.reduce(
            (total, config) => total + config.uniqueTarget,
            0,
        ),
        elements: elementStats(
            skmElements.map((element) => element.name),
            valid.map((row) => row.scores),
        ),
        spkp: elementStats(
            spkpItems,
            valid
                .filter((row) => row.spkpScores)
                .map((row) => row.spkpScores ?? []),
        ),
        spak: elementStats(
            spakItems,
            valid
                .filter((row) => row.spakScores)
                .map((row) => row.spakScores ?? []),
        ),
        trend: [...buckets.entries()].map(([label, value]) => ({
            label,
            value,
        })),
        reasons: [...reasonMap.values()].sort(
            (left, right) => right.count - left.count,
        ),
    };
}

export function trendSummary(
    trend: { label: string; value: number }[],
): string {
    if (trend.length === 0) {
        return 'Belum ada pengiriman valid pada saringan ini.';
    }

    const top = [...trend].sort((left, right) => right.value - left.value)[0];

    return `Pengiriman valid tertinggi pada ${top.label}: ${top.value} pengiriman. Angka ini agregat pengiriman, bukan rata-rata unik penduduk.`;
}

export function elementSummary(items: ElementStat[], family: string): string {
    if (items.every((item) => item.count === 0)) {
        return `${family} tidak aktif pada saringan ini.`;
    }

    const top = [...items].sort(
        (left, right) => right.average - left.average,
    )[0];
    const low = [...items].sort(
        (left, right) => left.average - right.average,
    )[0];

    return `${family}: rata-rata persepsi tertinggi pada ${top.label} (${top.average.toFixed(2)} dari ${top.count} jawaban). Terendah pada ${low.label} (${low.average.toFixed(2)}). Ini bukan indeks resmi.`;
}

export function maskedRespondent(code: string): string {
    return `R*** ${code.slice(-3)}`;
}

export function revealLabel(code: string): string {
    return `DEMO Responden ${code.slice(-3)}`;
}

function demoFields(prefix: string): Record<number, string> {
    return Object.fromEntries(
        statuteComponents.map((item) => [
            item.number,
            `${prefix} untuk ${item.title.toLowerCase()}. Naskah demo.`,
        ]),
    );
}

export function initialRevisions(): StandardRevision[] {
    const published: StandardRevision[] = services.map((service, index) => ({
        id: `demo-rev-${service.code}-1`,
        serviceCode: service.code,
        version: 1,
        status: 'dipublikasikan' as const,
        submittedBy: 'demo-user-kab',
        fields: demoFields(`Versi terbit ${index + 1}`),
        note: '',
    }));

    published.push({
        id: 'demo-rev-sku-2',
        serviceCode: 'DEMO-LAY-SKU',
        version: 2,
        status: 'diajukan',
        submittedBy: 'demo-user-desa',
        fields: demoFields('Usulan revisi'),
        note: '',
    });

    return published;
}

export function villageName(code: string): string {
    return villages.find((village) => village.code === code)?.name ?? code;
}

export function serviceName(code: string): string {
    return services.find((service) => service.code === code)?.name ?? code;
}

export { scoreOptions, services, skmElements, statuteComponents, villages };
