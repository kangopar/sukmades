import { formatCount, formatDecimal } from '@/data/analyticTypes';
import type {
    ElementMetric,
    SliceMetric,
    TargetMetric,
    TrendPoint,
    UnitMetric,
    VolumePoint,
} from '@/data/analyticTypes';

export { formatCount, formatDecimal };
export type {
    ElementMetric,
    SliceMetric,
    TargetMetric,
    TrendPoint,
    UnitMetric,
    VolumePoint,
};

export type Score = 1 | 2 | 3 | 4 | null;

export type AnalyticFamily = 'spkp' | 'spak';

export type AnalyticScenario =
    | 'lengkap'
    | 'kosong'
    | 'satu'
    | 'null'
    | 'sama'
    | 'pending'
    | 'error'
    | 'panjang'
    | 'banyak';

export type AnalyticSubmission = {
    id: string;
    date: string;
    service: string;
    configuration: string;
    configurationTarget: number;
    unit: string;
    district: string;
    respondent: string;
    cancelled: boolean;
    pending: boolean;
    spkp: Score[];
    spak: Score[] | null;
    education: string;
    ageBand: string;
    sex: AnalyticSex;
    occupation: string;
    respondentName: string;
    submittedAt: string;
};

export type AnalyticSex = 'Laki-laki' | 'Perempuan';

export type AnalyticPeriod = '' | 'tw1' | 'tw2' | 'tw3' | 'tw4';

export type VolumeGrain = 'harian' | 'mingguan' | 'bulanan';

export type AnalyticFilters = {
    year: string;
    period: AnalyticPeriod;
    district: string;
    unit: string;
    service: string;
    configuration: string;
};

export type AnalyticKpi = {
    key: string;
    label: string;
    value: string;
    hint: string;
};


export type GenderSlice = {
    label: AnalyticSex;
    count: number;
    percent: number;
};

export type RecentSubmission = {
    name: string;
    unit: string;
    service: string;
    at: string;
    ipkp: string;
    ipak: string;
};

export type AnalyticModel = {
    scenario: AnalyticScenario;
    error: boolean;
    empty: boolean;
    stale: boolean;
    contextId: string;
    freshnessLabel: string;
    freshnessNote: string;
    cutoffLabel: string;
    scopeLabel: string;
    periodLabel: string;
    versionLabel: string;
    filterLabel: string;
    serviceCaption: string;
    kpis: AnalyticKpi[];
    familyKpis: Record<AnalyticFamily, AnalyticKpi[]>;
    volume: Record<VolumeGrain, VolumePoint[]>;
    trend: Record<VolumeGrain, TrendPoint[]>;
    spanDays: number;
    sex: SliceMetric[];
    occupation: SliceMetric[];
    gender: GenderSlice[];
    topUnits: UnitMetric[];
    recent: RecentSubmission[];
    elements: Record<AnalyticFamily, ElementMetric[]>;
    services: SliceMetric[];
    targets: TargetMetric[];
    units: UnitMetric[];
    education: SliceMetric[];
    age: SliceMetric[];
    achievement: string;
    exportStatus: 'siap' | 'belum' | 'gagal';
};

export const SPKP_LABELS = [
    'Persyaratan',
    'Sistem, mekanisme, dan prosedur',
    'Waktu penyelesaian',
    'Biaya/tarif',
    'Produk spesifikasi jenis pelayanan',
    'Kompetensi pelaksana',
    'Perilaku pelaksana',
    'Sarana dan prasarana',
    'Penanganan pengaduan, saran, dan masukan',
] as const;

export const SPAK_LABELS = [
    'Diskriminasi Pelayanan',
    'Kecurangan Prosedur / Pelayanan di Luar Ketentuan',
    'Penerimaan Imbalan (Gratifikasi/Suap)',
    'Pungutan Liar (Pungli)',
    'Percaloan / Perantara Tidak Resmi',
] as const;

const SPKP_WEIGHT_UNITS = [1111, 1111, 1111, 1111, 1111, 1111, 1111, 1111, 1112];
const SPAK_WEIGHT_UNITS = [2000, 2000, 2000, 2000, 2000];
const WEIGHT_SCALE = 10000;

export const WINDOW_START = '2026-10-08';
export const WINDOW_END = '2026-10-14';

const MONTHS = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember',
];

const MONTHS_SHORT = [
    'Jan',
    'Feb',
    'Mar',
    'Apr',
    'Mei',
    'Jun',
    'Jul',
    'Agu',
    'Sep',
    'Okt',
    'Nov',
    'Des',
];

export const AGE_BANDS = ['17–24', '25–34', '35–44', '45–54', '55–64', '65+'] as const;
export const EDUCATION_BANDS = ['SD', 'SMP', 'SMA', 'Diploma', 'Sarjana'] as const;
export const SEX_BANDS = ['Laki-laki', 'Perempuan'] as const;
export const OCCUPATION_BANDS = [
    'Pelajar/Mahasiswa',
    'Pegawai Negeri Sipil (PNS)',
    'Petani/Pekebun',
    'Karyawan Swasta / Wiraswasta',
    'Mengurus Rumah Tangga',
    'Belum/Tidak Bekerja',
] as const;

export const YEAR_START = '2025-10-15';
export const YEAR_END = '2026-10-14';

export const ANALYTIC_YEARS = ['2026', '2025'] as const;

export const analyticPeriods: { id: AnalyticPeriod; label: string }[] = [
    { id: '', label: 'Semua' },
    { id: 'tw1', label: 'Triwulan I' },
    { id: 'tw2', label: 'Triwulan II' },
    { id: 'tw3', label: 'Triwulan III' },
    { id: 'tw4', label: 'Triwulan IV' },
];

const PERIOD_BOUNDS: Record<AnalyticPeriod, { start: string; end: string }> = {
    '': { start: '01-01', end: '12-31' },
    tw1: { start: '01-01', end: '03-31' },
    tw2: { start: '04-01', end: '06-30' },
    tw3: { start: '07-01', end: '09-30' },
    tw4: { start: '10-01', end: '12-31' },
};

const DEMO_GIVEN = [
    'Ayu',
    'Bagas',
    'Citra',
    'Dimas',
    'Eka',
    'Farhan',
    'Gita',
    'Hendra',
    'Intan',
    'Joko',
    'Kirana',
    'Lukman',
    'Maya',
    'Nanda',
    'Omar',
    'Putri',
    'Raka',
    'Sinta',
    'Taufik',
    'Wulan',
] as const;

const DEMO_FAMILY = [
    'Lestari',
    'Pratama',
    'Maharani',
    'Wijaya',
    'Nugraha',
    'Rahmawati',
    'Saputra',
    'Permata',
    'Susanto',
    'Anggraini',
    'Budiman',
    'Cahyani',
    'Darmawan',
    'Handayani',
    'Irawan',
    'Kusuma',
    'Mahendra',
    'Prasetyo',
] as const;

export function grainsForSpan(spanDays: number): VolumeGrain[] {
    if (spanDays > 120) {
        return ['bulanan', 'mingguan'];
    }

    if (spanDays > 45) {
        return ['mingguan', 'bulanan'];
    }

    return ['harian', 'mingguan'];
}

export const grainLabels: Record<VolumeGrain, string> = {
    harian: 'Harian',
    mingguan: 'Mingguan',
    bulanan: 'Bulanan',
};

export const analyticScenarios: { id: AnalyticScenario; label: string }[] = [
    { id: 'lengkap', label: 'Lengkap' },
    { id: 'kosong', label: 'Kosong' },
    { id: 'satu', label: 'Satu data' },
    { id: 'null', label: 'Nilai null' },
    { id: 'sama', label: 'Semua nilai sama' },
    { id: 'pending', label: 'Antrean tertunda' },
    { id: 'error', label: 'Gagal dimuat' },
    { id: 'panjang', label: 'Label panjang' },
    { id: 'banyak', label: 'Banyak unit' },
];

export const emptyAnalyticFilters = (): AnalyticFilters => ({
    year: '2026',
    period: '',
    district: '',
    unit: '',
    service: '',
    configuration: '',
});

function filled(value: Score, count: number): Score[] {
    return Array.from({ length: count }, () => value);
}

function profileFor(id: string): { sex: AnalyticSex; occupation: string } {
    const seed = Number(id.replace(/\D/g, '')) || 0;

    return {
        sex: seed % 5 < 2 ? 'Perempuan' : 'Laki-laki',
        occupation: OCCUPATION_BANDS[seed % OCCUPATION_BANDS.length] ?? OCCUPATION_BANDS[0],
    };
}

const assignedNames = new Map<string, string>();

function nameFor(respondent: string): string {
    const existing = assignedNames.get(respondent);

    if (existing) {
        return existing;
    }

    const index = assignedNames.size;
    const given = DEMO_GIVEN[index % DEMO_GIVEN.length] ?? DEMO_GIVEN[0];
    const family =
        DEMO_FAMILY[Math.floor(index / DEMO_GIVEN.length) % DEMO_FAMILY.length] ?? DEMO_FAMILY[0];
    const name = `${given} ${family}`;
    assignedNames.set(respondent, name);

    return name;
}

function submittedAtFor(id: string, date: string): string {
    const seed = Number(id.replace(/\D/g, '')) || 1;
    const hourWib = 8 + (seed % 9);
    const minute = (seed * 7) % 60;
    const utcHour = String(hourWib - 7).padStart(2, '0');
    const utcMinute = String(minute).padStart(2, '0');

    return `${date}T${utcHour}:${utcMinute}:00.000Z`;
}

function make(
    id: string,
    input: Omit<
        AnalyticSubmission,
        'id' | 'cancelled' | 'pending' | 'sex' | 'occupation' | 'respondentName' | 'submittedAt'
    > & {
        cancelled?: boolean;
        pending?: boolean;
        sex?: AnalyticSex;
        occupation?: string;
        respondentName?: string;
        submittedAt?: string;
    },
): AnalyticSubmission {
    const profile = profileFor(id);

    return {
        cancelled: false,
        pending: false,
        ...input,
        sex: input.sex ?? profile.sex,
        occupation: input.occupation ?? profile.occupation,
        respondentName: input.respondentName ?? nameFor(input.respondent),
        submittedAt: input.submittedAt ?? submittedAtFor(id, input.date),
        id,
    };
}

/**
 * Satu sumber sintetis. Kode responden fiktif, bukan NIK.
 * Seluruh grafik demo diturunkan dari larik ini.
 */
const octoberCore: AnalyticSubmission[] = [
    make('demo-an-01', {
        date: '2026-10-08',
        service: 'Surat Pengantar',
        configuration: 'Konfigurasi Mulyosari 2026',
        configurationTarget: 20,
        unit: 'Mulyosari',
        district: 'Sumberejo',
        respondent: 'DEMO-R-01',
        spkp: filled(4, 9),
        spak: filled(4, 5),
        education: 'SMA',
        ageBand: '25–34',
    }),
    make('demo-an-02', {
        date: '2026-10-08',
        service: 'Surat Pengantar',
        configuration: 'Konfigurasi Mulyosari 2026',
        configurationTarget: 20,
        unit: 'Mulyosari',
        district: 'Sumberejo',
        respondent: 'DEMO-R-02',
        spkp: filled(3, 9),
        spak: filled(3, 5),
        education: 'SMP',
        ageBand: '35–44',
    }),
    make('demo-an-03', {
        date: '2026-10-09',
        service: 'Surat Domisili',
        configuration: 'Konfigurasi Mulyosari 2026',
        configurationTarget: 20,
        unit: 'Mulyosari',
        district: 'Sumberejo',
        respondent: 'DEMO-R-01',
        spkp: filled(4, 9),
        spak: filled(3, 5),
        education: 'SMA',
        ageBand: '25–34',
    }),
    make('demo-an-04', {
        date: '2026-10-09',
        service: 'Surat Keterangan',
        configuration: 'Konfigurasi Krajan 2026',
        configurationTarget: 10,
        unit: 'Krajan',
        district: 'Sumberejo',
        respondent: 'DEMO-R-03',
        spkp: filled(2, 9),
        spak: filled(2, 5),
        education: 'SD',
        ageBand: '45–54',
    }),
    make('demo-an-05', {
        date: '2026-10-11',
        service: 'Surat Pengantar',
        configuration: 'Konfigurasi Glagah 2026',
        configurationTarget: 1,
        unit: 'Glagah',
        district: 'Glenmore',
        respondent: 'DEMO-R-04',
        spkp: filled(3, 9),
        spak: null,
        education: 'Diploma',
        ageBand: '17–24',
    }),
    make('demo-an-06', {
        date: '2026-10-12',
        service: 'Surat Pengantar',
        configuration: 'Konfigurasi Glagah 2026',
        configurationTarget: 1,
        unit: 'Glagah',
        district: 'Glenmore',
        respondent: 'DEMO-R-05',
        spkp: [...filled(3, 8), null],
        spak: filled(4, 5),
        education: 'SMA',
        ageBand: '35–44',
    }),
    make('demo-an-07', {
        date: '2026-10-12',
        service: 'Surat Domisili',
        configuration: 'Konfigurasi Mulyosari 2026',
        configurationTarget: 20,
        unit: 'Mulyosari',
        district: 'Sumberejo',
        respondent: 'DEMO-R-06',
        spkp: filled(4, 9),
        spak: filled(4, 5),
        education: 'Sarjana',
        ageBand: '25–34',
    }),
    make('demo-an-08', {
        date: '2026-10-13',
        service: 'Surat Pengantar',
        configuration: 'Konfigurasi Mulyosari 2026',
        configurationTarget: 20,
        unit: 'Mulyosari',
        district: 'Sumberejo',
        respondent: 'DEMO-R-07',
        cancelled: true,
        spkp: filled(1, 9),
        spak: filled(1, 5),
        education: 'SMA',
        ageBand: '25–34',
    }),
    make('demo-an-09', {
        date: '2026-10-13',
        service: 'Surat Keterangan',
        configuration: 'Konfigurasi Krajan 2026',
        configurationTarget: 10,
        unit: 'Krajan',
        district: 'Sumberejo',
        respondent: 'DEMO-R-08',
        pending: true,
        spkp: filled(2, 9),
        spak: filled(2, 5),
        education: 'SMP',
        ageBand: '55–64',
    }),
    make('demo-an-10', {
        date: '2026-10-14',
        service: 'Surat Keterangan',
        configuration: 'Konfigurasi Sumberagung 2026',
        configurationTarget: 0,
        unit: 'Sumberagung',
        district: 'Glenmore',
        respondent: 'DEMO-R-09',
        spkp: filled(1, 9),
        spak: filled(2, 5),
        education: 'SMA',
        ageBand: '65+',
    }),
    make('demo-an-11', {
        date: '2026-10-14',
        service: 'Surat Pengantar',
        configuration: 'Konfigurasi Krajan 2026',
        configurationTarget: 10,
        unit: 'Krajan',
        district: 'Sumberejo',
        respondent: 'DEMO-R-10',
        spkp: filled(3, 9),
        spak: filled(3, 5),
        education: 'SMP',
        ageBand: '55–64',
    }),
];

function yearPadding(): AnalyticSubmission[] {
    const units = [
        {
            unit: 'Mulyosari',
            district: 'Sumberejo',
            configuration: 'Konfigurasi Mulyosari 2026',
            configurationTarget: 20,
            score: 4 as Score,
        },
        {
            unit: 'Krajan',
            district: 'Sumberejo',
            configuration: 'Konfigurasi Krajan 2026',
            configurationTarget: 10,
            score: 4 as Score,
        },
        {
            unit: 'Glagah',
            district: 'Glenmore',
            configuration: 'Konfigurasi Glagah 2026',
            configurationTarget: 1,
            score: 3 as Score,
        },
        {
            unit: 'Sumberagung',
            district: 'Glenmore',
            configuration: 'Konfigurasi Sumberagung 2026',
            configurationTarget: 0,
            score: 3 as Score,
        },
        {
            unit: 'Kelurahan Kepatihan',
            district: 'Glenmore',
            configuration: 'Konfigurasi Kepatihan 2026',
            configurationTarget: 12,
            score: 2 as Score,
        },
        {
            unit: 'Alasmalang',
            district: 'Sumberejo',
            configuration: 'Konfigurasi Alasmalang 2026',
            configurationTarget: 15,
            score: 1 as Score,
        },
    ];
    const services = ['Surat Pengantar', 'Surat Domisili', 'Surat Keterangan'];
    const dates = [
        '2025-10-20',
        '2025-11-12',
        '2025-12-12',
        '2026-01-12',
        '2026-02-12',
        '2026-03-12',
        '2026-04-12',
        '2026-05-12',
        '2026-06-12',
        '2026-07-12',
        '2026-08-12',
        '2026-09-12',
    ];
    const rows: AnalyticSubmission[] = [];
    let sequence = 0;

    for (const date of dates) {
        for (const unit of units) {
            sequence += 1;
            rows.push(
                make(`demo-yr-${String(sequence).padStart(3, '0')}`, {
                    date,
                    service: services[sequence % services.length] ?? services[0],
                    configuration: unit.configuration,
                    configurationTarget: unit.configurationTarget,
                    unit: unit.unit,
                    district: unit.district,
                    respondent: `DEMO-Y-${String(sequence).padStart(3, '0')}`,
                    spkp: filled(unit.score, 9),
                    spak: filled(unit.score, 5),
                    education: EDUCATION_BANDS[sequence % EDUCATION_BANDS.length] ?? 'SMA',
                    ageBand: AGE_BANDS[sequence % AGE_BANDS.length] ?? '25–34',
                }),
            );
        }
    }

    return rows;
}

export const analyticFixture: AnalyticSubmission[] = [...octoberCore, ...yearPadding()];

function copyRow(row: AnalyticSubmission): AnalyticSubmission {
    return {
        ...row,
        spkp: [...row.spkp],
        spak: row.spak === null ? null : [...row.spak],
    };
}

function isValid(row: AnalyticSubmission): boolean {
    return !row.cancelled && !row.pending;
}

function eachDate(start: string, end: string): string[] {
    const dates: string[] = [];
    const cursor = new Date(`${start}T00:00:00Z`);
    const last = new Date(`${end}T00:00:00Z`);

    while (cursor.getTime() <= last.getTime()) {
        dates.push(cursor.toISOString().slice(0, 10));
        cursor.setUTCDate(cursor.getUTCDate() + 1);
    }

    return dates;
}

function manyRows(): AnalyticSubmission[] {
    const dates = eachDate(WINDOW_START, WINDOW_END);
    const services = [
        'Surat Pengantar',
        'Surat Domisili',
        'Surat Keterangan',
        'Kartu Keluarga',
        'Keterangan Usaha',
        'Keterangan Penghasilan',
        'Legalisasi',
        'Keterangan Tanah',
    ];
    const units = Array.from(
        { length: 12 },
        (_, index) => `Desa Contoh ${String(index + 1).padStart(2, '0')}`,
    );

    return Array.from({ length: 30 }, (_, index) => {
        const score = ((index % 4) + 1) as Score;

        return make(`demo-bn-${String(index + 1).padStart(2, '0')}`, {
            date: dates[index % dates.length] ?? WINDOW_START,
            service: services[index % services.length] ?? services[0],
            configuration: `Konfigurasi contoh ${(index % 4) + 1}`,
            configurationTarget: 10,
            unit: index < 8 ? units[0] : (units[index % 12] ?? units[0]),
            district: index % 2 === 0 ? 'Sumberejo' : 'Glenmore',
            respondent: `DEMO-B-${String(index + 1).padStart(2, '0')}`,
            pending: index === 29,
            spkp: filled(score, 9),
            spak: filled(score, 5),
            education: EDUCATION_BANDS[index % EDUCATION_BANDS.length] ?? 'SMA',
            ageBand: AGE_BANDS[index % AGE_BANDS.length] ?? '25–34',
        });
    });
}

export function scenarioRows(scenario: AnalyticScenario): AnalyticSubmission[] {
    if (scenario === 'kosong' || scenario === 'error') {
        return [];
    }

    if (scenario === 'banyak') {
        return manyRows();
    }

    const source = analyticFixture.map(copyRow);

    if (scenario === 'satu') {
        const first = source.find(isValid);

        return first ? [first] : [];
    }

    if (scenario === 'null') {
        return source.filter(isValid).map((row) => ({
            ...row,
            spkp: filled(null, 9),
            spak: filled(null, 5),
        }));
    }

    if (scenario === 'sama') {
        return source.map((row) => ({
            ...row,
            spkp: filled(3, 9),
            spak: filled(3, 5),
        }));
    }

    if (scenario === 'pending') {
        let marked = 0;

        return source.map((row) => {
            if (!row.cancelled && !row.pending && marked < 4) {
                marked += 1;

                return { ...row, pending: true };
            }

            return row;
        });
    }

    if (scenario === 'panjang') {
        return source.map((row) => ({
            ...row,
            service: `${row.service} untuk uji label sangat panjang pada sumbu grafik demo`,
            unit: `${row.unit} di kecamatan ${row.district} dengan nama unit demo yang melebihi lebar kartu`,
            configuration: `${row.configuration} dengan nama konfigurasi demo yang sangat panjang`,
        }));
    }

    return source;
}

export function applyAnalyticFilters(
    rows: AnalyticSubmission[],
    filters: AnalyticFilters,
): AnalyticSubmission[] {
    return rows.filter((row) => {
        const window = windowFor(filters);

        if (row.date < window.start || row.date > window.end) {
            return false;
        }

        if (filters.district && row.district !== filters.district) {
            return false;
        }

        if (filters.unit && row.unit !== filters.unit) {
            return false;
        }

        if (filters.service && row.service !== filters.service) {
            return false;
        }

        if (filters.configuration && row.configuration !== filters.configuration) {
            return false;
        }

        return true;
    });
}

export function filterChoices(scenario: AnalyticScenario): {
    districts: string[];
    units: string[];
    services: string[];
    configurations: string[];
} {
    const rows = scenarioRows(scenario);
    const unique = (values: string[]) =>
        [...new Set(values)].sort((left, right) => left.localeCompare(right, 'id'));

    return {
        districts: unique(rows.map((row) => row.district)),
        units: unique(rows.map((row) => row.unit)),
        services: unique(rows.map((row) => row.service)),
        configurations: unique(rows.map((row) => row.configuration)),
    };
}

export function weightLabel(units: number): string {
    return formatDecimal(units / WEIGHT_SCALE, 4);
}

function nrr(element: ElementMetric): number | null {
    if (element.valid === 0) {
        return null;
    }

    return element.sum / element.valid;
}

function contribution(element: ElementMetric): number | null {
    if (element.valid === 0) {
        return null;
    }

    return (element.weightUnits * element.sum) / (WEIGHT_SCALE * element.valid);
}

export function familyElements(
    rows: AnalyticSubmission[],
    family: AnalyticFamily,
): ElementMetric[] {
    const labels = family === 'spkp' ? SPKP_LABELS : SPAK_LABELS;
    const weights = family === 'spkp' ? SPKP_WEIGHT_UNITS : SPAK_WEIGHT_UNITS;

    return labels.map((label, index) => {
        const metric: ElementMetric = {
            label,
            weightUnits: weights[index] ?? 0,
            sum: 0,
            valid: 0,
            na: 0,
            dist: [0, 0, 0, 0],
        };

        for (const row of rows) {
            if (!isValid(row)) {
                continue;
            }

            const scores = family === 'spkp' ? row.spkp : row.spak;

            if (scores === null) {
                continue;
            }

            const score = scores[index];

            if (score === null || score === undefined) {
                metric.na += 1;
                continue;
            }

            metric.sum += score;
            metric.valid += 1;
            metric.dist[score - 1] += 1;
        }

        return metric;
    });
}

export function familyResult(elements: ElementMetric[]): {
    index: number | null;
    conversion: number | null;
} {
    if (elements.length === 0 || elements.some((item) => item.valid === 0)) {
        return { index: null, conversion: null };
    }

    const index = elements.reduce(
        (total, item) => total + (item.weightUnits * item.sum) / (WEIGHT_SCALE * item.valid),
        0,
    );

    return { index, conversion: index * 25 };
}

function validRows(rows: AnalyticSubmission[]): AnalyticSubmission[] {
    return rows.filter(isValid);
}

function familyCount(rows: AnalyticSubmission[], family: AnalyticFamily): number {
    return validRows(rows).filter((row) => (family === 'spkp' ? row.spkp : row.spak) !== null)
        .length;
}

function uniqueCount(rows: AnalyticSubmission[]): number {
    return new Set(validRows(rows).map((row) => row.respondent)).size;
}

function shortDate(iso: string): string {
    const [, month, day] = iso.split('-').map(Number);

    return `${day} ${MONTHS_SHORT[(month ?? 1) - 1]}`;
}

function fullDate(iso: string): string {
    const [year, month, day] = iso.split('-').map(Number);

    return `${day} ${MONTHS[(month ?? 1) - 1]} ${year}`;
}

function weekStart(iso: string): string {
    const date = new Date(`${iso}T00:00:00Z`);
    const day = date.getUTCDay();
    const diff = day === 0 ? 6 : day - 1;
    date.setUTCDate(date.getUTCDate() - diff);

    return date.toISOString().slice(0, 10);
}

function selectedYear(filters: AnalyticFilters): string {
    return ANALYTIC_YEARS.includes(filters.year as (typeof ANALYTIC_YEARS)[number])
        ? filters.year
        : '2026';
}

function windowFor(filters: AnalyticFilters): { start: string; end: string } {
    const year = selectedYear(filters);
    const bounds = PERIOD_BOUNDS[filters.period] ?? PERIOD_BOUNDS[''];
    let start = `${year}-${bounds.start}`;
    let end = `${year}-${bounds.end}`;

    if (start < YEAR_START) {
        start = YEAR_START;
    }

    if (end > YEAR_END) {
        end = YEAR_END;
    }

    return { start, end };
}

function spanOf(filters: AnalyticFilters): number {
    const { start, end } = windowFor(filters);

    if (start > end) {
        return 0;
    }

    const first = Date.parse(`${start}T00:00:00Z`);
    const last = Date.parse(`${end}T00:00:00Z`);

    return Math.round((last - first) / 86_400_000) + 1;
}

function buckets(
    filters: AnalyticFilters,
    grain: VolumeGrain,
): { label: string; full: string; dates: string[] }[] {
    const { start, end } = windowFor(filters);

    if (start > end) {
        return [];
    }

    const dates = eachDate(start, end);

    if (grain === 'harian') {
        return dates.map((date) => ({
            label: shortDate(date),
            full: fullDate(date),
            dates: [date],
        }));
    }

    if (grain === 'bulanan') {
        const months = new Map<string, string[]>();

        for (const date of dates) {
            const key = date.slice(0, 7);
            months.set(key, [...(months.get(key) ?? []), date]);
        }

        return [...months.entries()].map(([key, members]) => {
            const [year, month] = key.split('-').map(Number);
            const name = MONTHS[(month ?? 1) - 1] ?? 'Januari';

            return {
                label: `${MONTHS_SHORT[(month ?? 1) - 1]} ${year}`,
                full: `${name} ${year}`,
                dates: members,
            };
        });
    }

    const groups = new Map<string, string[]>();

    for (const date of dates) {
        const key = weekStart(date);
        groups.set(key, [...(groups.get(key) ?? []), date]);
    }

    return [...groups.entries()].map(([key, members]) => ({
        label: `Pekan ${shortDate(key)}`,
        full: `Pekan ${fullDate(key)}`,
        dates: members,
    }));
}

function volumeSeries(
    rows: AnalyticSubmission[],
    filters: AnalyticFilters,
    grain: VolumeGrain,
): VolumePoint[] {
    return buckets(filters, grain).map((bucket) => ({
        label: bucket.label,
        full: bucket.full,
        value: validRows(rows).filter((row) => bucket.dates.includes(row.date)).length,
    }));
}

function trendSeries(
    rows: AnalyticSubmission[],
    filters: AnalyticFilters,
    grain: VolumeGrain,
): TrendPoint[] {
    return buckets(filters, grain).map((bucket) => {
        const subset = rows.filter((row) => bucket.dates.includes(row.date));
        const ipkp = familyResult(familyElements(subset, 'spkp'));
        const ipak = familyResult(familyElements(subset, 'spak'));

        return {
            label: bucket.label,
            full: bucket.full,
            ipkp: ipkp.conversion,
            ipak: ipak.conversion,
        };
    });
}

function serviceSlices(rows: AnalyticSubmission[]): SliceMetric[] {
    const counts = new Map<string, number>();

    for (const row of validRows(rows)) {
        counts.set(row.service, (counts.get(row.service) ?? 0) + 1);
    }

    const sorted = [...counts.entries()].sort(
        (left, right) => right[1] - left[1] || left[0].localeCompare(right[0], 'id'),
    );
    const total = sorted.reduce((sum, item) => sum + item[1], 0);
    const toSlice = (name: string, value: number): SliceMetric => ({
        name,
        value,
        percent: total === 0 ? 0 : (value / total) * 100,
    });

    if (sorted.length <= 5) {
        return sorted.map(([name, value]) => toSlice(name, value));
    }

    const top = sorted.slice(0, 5);
    const rest = sorted.slice(5).reduce((sum, item) => sum + item[1], 0);

    return [...top.map(([name, value]) => toSlice(name, value)), toSlice('Lainnya', rest)];
}

function targetRows(rows: AnalyticSubmission[]): TargetMetric[] {
    const configs = new Map<string, { target: number; respondents: Set<string> }>();

    for (const row of rows) {
        const current = configs.get(row.configuration) ?? {
            target: row.configurationTarget,
            respondents: new Set<string>(),
        };
        current.target = row.configurationTarget;

        if (isValid(row)) {
            current.respondents.add(row.respondent);
        }

        configs.set(row.configuration, current);
    }

    return [...configs.entries()]
        .sort((left, right) => left[0].localeCompare(right[0], 'id'))
        .map(([name, item]) => ({
            name,
            unique: item.respondents.size,
            target: item.target,
            ratio: item.target === 0 ? null : item.respondents.size / item.target,
        }));
}

function achievementText(targets: TargetMetric[]): string {
    const available = targets.filter((item) => item.target > 0);

    if (available.length === 0) {
        return 'tidak tersedia';
    }

    const numerator = available.reduce((sum, item) => sum + item.unique, 0);
    const denominator = available.reduce((sum, item) => sum + item.target, 0);

    if (denominator === 0) {
        return 'tidak tersedia';
    }

    return `${formatCount(numerator)}/${formatCount(denominator)} (${formatDecimal((numerator / denominator) * 100, 2)}%)`;
}

function unitRows(rows: AnalyticSubmission[]): UnitMetric[] {
    const names = [...new Set(validRows(rows).map((row) => row.unit))].sort((left, right) =>
        left.localeCompare(right, 'id'),
    );

    return names.map((name) => {
        const subset = validRows(rows).filter((row) => row.unit === name);
        const ipkp = familyResult(familyElements(subset, 'spkp'));
        const ipak = familyResult(familyElements(subset, 'spak'));

        return {
            name,
            submissions: subset.length,
            unique: new Set(subset.map((row) => row.respondent)).size,
            ipkp: ipkp.conversion,
            ipak: ipak.conversion,
            small: subset.length < 5,
        };
    });
}

function composition(
    rows: AnalyticSubmission[],
    key: 'education' | 'ageBand' | 'sex' | 'occupation',
    order: readonly string[],
): SliceMetric[] {
    const valid = validRows(rows);
    const counts = new Map<string, number>();

    for (const band of order) {
        counts.set(band, 0);
    }

    for (const row of valid) {
        const name = row[key];
        counts.set(name, (counts.get(name) ?? 0) + 1);
    }

    const total = valid.length;

    return [...counts.entries()].map(([name, value]) => ({
        name,
        value,
        percent: total === 0 ? 0 : (value / total) * 100,
    }));
}

function genderSlices(rows: AnalyticSubmission[]): GenderSlice[] {
    const valid = validRows(rows);
    const total = valid.length;

    if (total === 0) {
        return [];
    }

    const counts = SEX_BANDS.map(
        (label) => valid.filter((row) => row.sex === label).length,
    );
    const raw = counts.map((count) => (count / total) * 100);
    const percents = raw.map((value) => Math.floor(value));
    let remainder = 100 - percents.reduce((sum, value) => sum + value, 0);
    const order = raw
        .map((value, index) => ({ index, fraction: value - Math.floor(value) }))
        .sort((left, right) => right.fraction - left.fraction);

    for (const item of order) {
        if (remainder <= 0) {
            break;
        }

        percents[item.index] = (percents[item.index] ?? 0) + 1;
        remainder -= 1;
    }

    return SEX_BANDS.map((label, index) => ({
        label,
        count: counts[index] ?? 0,
        percent: percents[index] ?? 0,
    }));
}

function rankedUnits(units: UnitMetric[]): UnitMetric[] {
    return [...units]
        .filter((unit) => unit.ipkp !== null)
        .sort(
            (left, right) =>
                (right.ipkp ?? 0) - (left.ipkp ?? 0) || left.name.localeCompare(right.name, 'id'),
        )
        .slice(0, 5);
}

function formatWib(iso: string): string {
    const formatted = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23',
    }).format(new Date(iso));

    return `${formatted} WIB`;
}

function rowScore(row: AnalyticSubmission, family: AnalyticFamily): string {
    const result = familyResult(familyElements([row], family));

    return result.conversion === null ? 'belum tersedia' : formatDecimal(result.conversion, 2);
}

function recentSubmissions(rows: AnalyticSubmission[]): RecentSubmission[] {
    return [...rows]
        .sort((left, right) => {
            if (left.submittedAt === right.submittedAt) {
                return right.id.localeCompare(left.id);
            }

            return left.submittedAt < right.submittedAt ? 1 : -1;
        })
        .slice(0, 15)
        .map((row) => ({
            name: row.respondentName,
            unit: row.unit,
            service: row.service,
            at: formatWib(row.submittedAt),
            ipkp: rowScore(row, 'spkp'),
            ipak: rowScore(row, 'spak'),
        }));
}

function indexHint(result: { index: number | null; conversion: number | null }): string {
    if (result.index === null) {
        return 'Indeks belum tersedia karena ada unsur tanpa jawaban valid.';
    }

    return `Indeks ${formatDecimal(result.index, 4)} × 25. Bukan skala bintang.`;
}

function kpi(
    key: string,
    label: string,
    value: string,
    hint: string,
): AnalyticKpi {
    return { key, label, value, hint };
}

function familyKpis(
    family: AnalyticFamily,
    rows: AnalyticSubmission[],
    elements: ElementMetric[],
    unique: number,
    cancelled: number,
    freshnessLabel: string,
): AnalyticKpi[] {
    const result = familyResult(elements);
    const name = family === 'spkp' ? 'IPKP' : 'IPAK';

    return [
        kpi(
            `${family}-index`,
            `Indeks ${name}`,
            result.index === null ? 'belum tersedia' : formatDecimal(result.index, 4),
            'Skala 1–4. Keluarga tidak digabung.',
        ),
        kpi(
            `${family}-conversion`,
            `Konversi ${name}`,
            result.conversion === null ? 'belum tersedia' : formatDecimal(result.conversion, 2),
            'Indeks × 25, skala 25–100.',
        ),
        kpi(
            `${family}-submissions`,
            'Pengiriman keluarga',
            formatCount(familyCount(rows, family)),
            family === 'spkp'
                ? 'Pengiriman valid yang mencakup SPKP.'
                : 'Pengiriman valid yang mencakup SPAK. SPKP tidak otomatis mengisi SPAK.',
        ),
        kpi(`${family}-unique`, 'Responden unik', formatCount(unique), 'Unik pada filter ini.'),
        kpi(
            `${family}-cancelled`,
            'Dibatalkan',
            formatCount(cancelled),
            'Pengiriman yang digugurkan, bukan penolakan atau jeda.',
        ),
        kpi(`${family}-status`, 'Status data', freshnessLabel, 'Bukan status publikasi.'),
    ];
}

export function buildAnalyticModel(
    scenario: AnalyticScenario,
    filters: AnalyticFilters,
): AnalyticModel {
    const rows = applyAnalyticFilters(scenarioRows(scenario), filters);
    const error = scenario === 'error';
    const empty = !error && rows.length === 0;
    const stale = scenario === 'pending';
    const valid = validRows(rows);
    const unique = uniqueCount(rows);
    const pending = rows.filter((row) => row.pending).length;
    const cancelled = rows.filter((row) => row.cancelled).length;
    const elements = {
        spkp: familyElements(rows, 'spkp'),
        spak: familyElements(rows, 'spak'),
    };
    const ipkp = familyResult(elements.spkp);
    const ipak = familyResult(elements.spak);
    const targets = targetRows(rows);
    const services = serviceSlices(rows);
    const scope = [filters.district, filters.unit, filters.service, filters.configuration].filter(
        Boolean,
    );
    const scopeLabel = scope.length === 0 ? 'Seluruh cakupan demo' : scope.join(' · ');
    const periodName = analyticPeriods.find((item) => item.id === filters.period)?.label ?? 'Semua';
    const periodLabel = `${selectedYear(filters)} · ${periodName}`;
    const days = spanOf(filters);
    const units = unitRows(rows);
    const filterLabel = `${periodLabel}; ${scopeLabel}`;
    const freshnessLabel = stale ? 'Tertunda' : 'Mutakhir';
    const cutoffLabel = '14 Oktober 2026, 17.00 WIB';
    const contextId = `demo:${scenario}:${selectedYear(filters)}:${filters.period}:${filters.district || '-'}:${filters.unit || '-'}:${filters.service || '-'}:${filters.configuration || '-'}`;

    return {
        scenario,
        error,
        empty,
        stale,
        contextId,
        freshnessLabel,
        freshnessNote: stale
            ? `Tertunda. Batas hitung demo ${cutoffLabel}. Angka dapat berubah setelah antrean diproses.`
            : `Mutakhir sampai ${cutoffLabel}.`,
        cutoffLabel,
        scopeLabel,
        periodLabel,
        versionLabel:
            'Versi demo SPKP dan SPAK. Bukan revisi instrumen resmi. Tidak ada pergantian versi pada kasus ini.',
        filterLabel,
        serviceCaption:
            services.length === 1 ? '1 layanan pada filter ini.' : `${services.length} kelompok layanan.`,
        kpis: [
            kpi(
                'valid',
                'Pengiriman valid',
                formatCount(valid.length),
                'Setiap pengiriman dihitung sekali, tidak dijumlah dari dua keluarga.',
            ),
            kpi(
                'unique',
                'Responden unik',
                formatCount(unique),
                'Unik pada filter, bukan jumlah unik harian.',
            ),
            kpi('ipkp', 'IPKP', ipkp.conversion === null ? 'belum tersedia' : formatDecimal(ipkp.conversion, 2), indexHint(ipkp)),
            kpi('ipak', 'IPAK', ipak.conversion === null ? 'belum tersedia' : formatDecimal(ipak.conversion, 2), indexHint(ipak)),
            kpi(
                'target',
                'Pencapaian target unik',
                achievementText(targets),
                'Agregat pasangan orang-konfigurasi pada target yang tersedia, bukan penduduk unik kabupaten.',
            ),
            kpi(
                'pending',
                'Menunggu pemrosesan',
                formatCount(pending),
                'Agregat antrean, tanpa identitas.',
            ),
        ],
        familyKpis: {
            spkp: familyKpis('spkp', rows, elements.spkp, unique, cancelled, freshnessLabel),
            spak: familyKpis('spak', rows, elements.spak, unique, cancelled, freshnessLabel),
        },
        volume: {
            harian: days > 45 ? [] : volumeSeries(rows, filters, 'harian'),
            mingguan: volumeSeries(rows, filters, 'mingguan'),
            bulanan: volumeSeries(rows, filters, 'bulanan'),
        },
        trend: {
            harian: days > 45 ? [] : trendSeries(rows, filters, 'harian'),
            mingguan: trendSeries(rows, filters, 'mingguan'),
            bulanan: trendSeries(rows, filters, 'bulanan'),
        },
        spanDays: days,
        elements,
        services,
        targets,
        units,
        education: composition(rows, 'education', EDUCATION_BANDS),
        age: composition(rows, 'ageBand', AGE_BANDS),
        sex: composition(rows, 'sex', SEX_BANDS),
        occupation: composition(rows, 'occupation', OCCUPATION_BANDS),
        gender: genderSlices(rows),
        topUnits: rankedUnits(units),
        recent: recentSubmissions(rows),
        achievement: achievementText(targets),
        exportStatus: error ? 'gagal' : empty ? 'belum' : 'siap',
    };
}

export function analyticFixtureProblems(): string[] {
    const problems: string[] = [];
    const lengkap = buildAnalyticModel('lengkap', emptyAnalyticFilters());
    const triwulan = buildAnalyticModel('lengkap', { ...emptyAnalyticFilters(), period: 'tw4' });
    const expect = (condition: boolean, message: string) => {
        if (!condition) {
            problems.push(message);
        }
    };

    expect(
        SPKP_WEIGHT_UNITS.reduce((sum, item) => sum + item, 0) === WEIGHT_SCALE,
        'Bobot SPKP tidak 1.',
    );
    expect(
        SPAK_WEIGHT_UNITS.reduce((sum, item) => sum + item, 0) === WEIGHT_SCALE,
        'Bobot SPAK tidak 1.',
    );
    expect(lengkap.periodLabel === '2026 · Semua', 'Periode bawaan bukan tahun 2026 semua.');
    expect(lengkap.volume.bulanan.length === 10, 'Tahun 2026 bukan 10 bulan.');
    expect(
        lengkap.recent.every(
            (item) =>
                item.name.length > 0 &&
                item.at.includes('WIB') &&
                item.ipkp.length > 0 &&
                item.ipak.length > 0 &&
                !/^\d{16}$/.test(item.name),
        ),
        'Survei terakhir kehilangan nama, waktu, atau skor.',
    );
    expect(lengkap.volume.harian.length === 0, 'Periode satu tahun membuat titik harian.');
    expect(lengkap.spanDays > 120, 'Jendela satu tahun terlalu pendek.');
    expect(lengkap.topUnits.length === 5, 'Lima unit terbaik tidak berjumlah lima.');
    expect(lengkap.recent.length === 15, 'Survei terakhir tidak berjumlah 15.');
    expect(
        lengkap.gender.reduce((sum, item) => sum + item.percent, 0) === 100,
        'Persen jenis kelamin tidak 100.',
    );
    expect(lengkap.occupation.length === OCCUPATION_BANDS.length, 'Pekerjaan tidak lengkap.');
    expect(lengkap.topUnits[0]?.name !== 'Alasmalang', 'Unit terendah masuk lima terbaik.');
    expect(triwulan.kpis[0]?.value === formatCount(9), 'Pengiriman valid triwulan IV bukan 9.');
    expect(triwulan.kpis[1]?.value === formatCount(8), 'Responden unik triwulan IV bukan 8.');
    expect(triwulan.kpis[5]?.value === formatCount(1), 'Antrean triwulan IV bukan 1.');
    expect(
        triwulan.volume.harian.map((item) => item.value).join(',') === '0,0,0,0,0,0,0,2,2,0,1,2,0,2',
        'Volume harian triwulan IV bergeser.',
    );
    expect(
        triwulan.trend.harian[9]?.ipkp === null && triwulan.trend.harian[10]?.ipak === null,
        'Celah indeks harian tidak null.',
    );
    expect(
        !triwulan.volume.harian.some((item) => item.full.includes('15 Oktober')),
        'Tanggal setelah batas hitung ikut diisi.',
    );
    expect(
        lengkap.targets.some((item) => item.target === 0 && item.ratio === null),
        'Target nol tidak berstatus kosong.',
    );
    expect(
        lengkap.targets.some((item) => item.ratio !== null && item.ratio > 1),
        'Pencapaian di atas 100% tidak tampil.',
    );
    expect(lengkap.services.length === 3, 'Donut lengkap bukan tiga layanan.');

    const sama = buildAnalyticModel('sama', emptyAnalyticFilters());
    expect(sama.kpis[2]?.value === formatDecimal(75, 2), 'Nilai sama tidak 75.');
    expect(sama.kpis[3]?.value === formatDecimal(75, 2), 'IPAK sama tidak 75.');

    const kosong = buildAnalyticModel('kosong', emptyAnalyticFilters());
    expect(kosong.empty && !kosong.error, 'Kasus kosong tidak kosong.');

    const nul = buildAnalyticModel('null', emptyAnalyticFilters());
    expect(
        nul.kpis[0]?.value === lengkap.kpis[0]?.value && nul.kpis[2]?.value === 'belum tersedia',
        'Kasus null kehilangan pengiriman atau mengisi indeks.',
    );

    const satu = buildAnalyticModel('satu', emptyAnalyticFilters());
    expect(satu.services.length === 1 && satu.kpis[0]?.value === formatCount(1), 'Kasus satu data meleset.');

    const pending = buildAnalyticModel('pending', emptyAnalyticFilters());
    expect(pending.stale && pending.kpis[5]?.value === formatCount(5), 'Antrean tertunda meleset.');

    const gagal = buildAnalyticModel('error', emptyAnalyticFilters());
    expect(gagal.error && gagal.exportStatus === 'gagal', 'Kasus gagal tidak error.');

    const banyak = buildAnalyticModel('banyak', emptyAnalyticFilters());
    expect(
        banyak.services.length === 6 && banyak.services.at(-1)?.name === 'Lainnya',
        'Banyak layanan tidak menjadi lima teratas dan Lainnya.',
    );
    expect(
        banyak.units.some((item) => item.small) && banyak.units.some((item) => !item.small),
        'Penanda basis kecil tidak muncul bersama unit yang cukup.',
    );

    const identifiers = scenarioRows('banyak')
        .concat(analyticFixture)
        .map((row) => row.respondent);
    expect(
        identifiers.every((item) => !/^\d{16}$/.test(item)),
        'Fixture memuat pola NIK.',
    );

    const nameOwners = new Map<string, string>();

    for (const row of scenarioRows('banyak').concat(analyticFixture)) {
        const owner = nameOwners.get(row.respondentName);

        if (owner && owner !== row.respondent) {
            problems.push(`Nama ${row.respondentName} dipakai ${owner} dan ${row.respondent}.`);
        } else {
            nameOwners.set(row.respondentName, row.respondent);
        }
    }

    return problems;
}
