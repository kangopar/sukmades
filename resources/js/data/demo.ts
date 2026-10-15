/**
 * Satu sumber data demo Tahap 2.
 * Identitas di sini sintetis. Jangan kirim ke API produksi atau Smartkampung.
 * Kode wilayah berawalan DEMO dan bukan kode resmi.
 */

export type UnitKind = 'desa' | 'kelurahan';

export type SurveyStatus =
    | 'active'
    | 'not_started'
    | 'finished'
    | 'paused'
    | 'quota_full';

export type LookupScenario =
    | 'database'
    | 'api_partial'
    | 'not_found'
    | 'timeout'
    | 'cooldown';

export type FieldSource = 'database' | 'smartkampung_mock' | 'manual';

export type District = {
    code: string;
    name: string;
};

export type Village = {
    code: string;
    name: string;
    kind: UnitKind;
    districtCode: string;
};

export type DemoService = {
    code: string;
    name: string;
    villageCode: string;
    summary: string;
    popular: boolean;
};

export type DemoSurvey = {
    token: string;
    name: string;
    villageCode: string;
    serviceCodes: string[];
    status: SurveyStatus;
    startDate: string;
    endDate: string;
    targetMode: 'monitoring' | 'hard_quota';
    uniqueTarget: number;
    uniqueCount: number;
};

export type DemoIdentity = {
    nik: string;
    scenario: LookupScenario;
    hint: string;
    fullName?: string;
    phone?: string;
    education?: string;
    occupation?: string;
    sex?: string;
    age?: number;
    address?: string;
    rt?: string;
    rw?: string;
    provinceId?: string;
    regencyId?: string;
    districtId?: string;
    villageId?: string;
};

export type StatuteComponent = {
    number: number;
    title: string;
    userFacing: boolean;
};

export const districts: District[] = [
    { code: 'DEMO-KEC-SUMBEREJO', name: 'Kecamatan Sumberejo' },
    { code: 'DEMO-KEC-KARANGANYAR', name: 'Kecamatan Karanganyar' },
    { code: 'DEMO-KEC-WATUAGUNG', name: 'Kecamatan Watuagung' },
];

export const villages: Village[] = [
    {
        code: 'DEMO-DES-MULYOSARI',
        name: 'Mulyosari',
        kind: 'desa',
        districtCode: 'DEMO-KEC-SUMBEREJO',
    },
    {
        code: 'DEMO-DES-SUKAMAJU',
        name: 'Sukamaju',
        kind: 'desa',
        districtCode: 'DEMO-KEC-SUMBEREJO',
    },
    {
        code: 'DEMO-KEL-KRAJAN',
        name: 'Krajan',
        kind: 'kelurahan',
        districtCode: 'DEMO-KEC-SUMBEREJO',
    },
    {
        code: 'DEMO-DES-TEGALREJO',
        name: 'Tegalrejo',
        kind: 'desa',
        districtCode: 'DEMO-KEC-KARANGANYAR',
    },
    {
        code: 'DEMO-DES-BANJARARUM',
        name: 'Banjararum',
        kind: 'desa',
        districtCode: 'DEMO-KEC-KARANGANYAR',
    },
    {
        code: 'DEMO-KEL-KALIPURO',
        name: 'Kalipuro',
        kind: 'kelurahan',
        districtCode: 'DEMO-KEC-KARANGANYAR',
    },
    {
        code: 'DEMO-DES-SUMBERAGUNG',
        name: 'Sumberagung',
        kind: 'desa',
        districtCode: 'DEMO-KEC-WATUAGUNG',
    },
    {
        code: 'DEMO-DES-RINGINAGUNG',
        name: 'Ringinagung',
        kind: 'desa',
        districtCode: 'DEMO-KEC-WATUAGUNG',
    },
    {
        code: 'DEMO-DES-GUMUKMAS',
        name: 'Gumukmas',
        kind: 'desa',
        districtCode: 'DEMO-KEC-WATUAGUNG',
    },
];

export const services: DemoService[] = [
    {
        code: 'DEMO-LAY-SKU',
        name: 'Surat keterangan usaha',
        villageCode: 'DEMO-DES-MULYOSARI',
        summary: 'Surat keterangan untuk usaha mikro di wilayah demo.',
        popular: true,
    },
    {
        code: 'DEMO-LAY-DOM',
        name: 'Surat keterangan domisili',
        villageCode: 'DEMO-DES-MULYOSARI',
        summary: 'Keterangan tempat tinggal untuk keperluan demo.',
        popular: true,
    },
    {
        code: 'DEMO-LAY-ADM',
        name: 'Administrasi kependudukan',
        villageCode: 'DEMO-KEL-KRAJAN',
        summary: 'Pengantar dokumen kependudukan pada kelurahan demo.',
        popular: true,
    },
    {
        code: 'DEMO-LAY-LEG',
        name: 'Legalisasi surat',
        villageCode: 'DEMO-DES-TEGALREJO',
        summary: 'Pengesahan salinan surat di balai desa demo.',
        popular: false,
    },
    {
        code: 'DEMO-LAY-NIKAH',
        name: 'Surat pengantar nikah',
        villageCode: 'DEMO-DES-SUMBERAGUNG',
        summary: 'Pengantar persyaratan nikah. Bukan pencatatan nikah.',
        popular: false,
    },
];

export const surveys: DemoSurvey[] = [
    {
        token: 'demo-7f3a9c-mulyosari',
        name: 'SKM layanan surat Desa Mulyosari',
        villageCode: 'DEMO-DES-MULYOSARI',
        serviceCodes: ['DEMO-LAY-SKU', 'DEMO-LAY-DOM'],
        status: 'active',
        startDate: '2026-10-01',
        endDate: '2026-10-31',
        targetMode: 'monitoring',
        uniqueTarget: 100,
        uniqueCount: 24,
    },
    {
        token: 'demo-1b6e20-sukamaju',
        name: 'SKM Desa Sukamaju',
        villageCode: 'DEMO-DES-SUKAMAJU',
        serviceCodes: [],
        status: 'not_started',
        startDate: '2026-11-01',
        endDate: '2026-11-30',
        targetMode: 'monitoring',
        uniqueTarget: 80,
        uniqueCount: 0,
    },
    {
        token: 'demo-9c4d11-krajan',
        name: 'SKM Kelurahan Krajan',
        villageCode: 'DEMO-KEL-KRAJAN',
        serviceCodes: ['DEMO-LAY-ADM'],
        status: 'finished',
        startDate: '2026-08-01',
        endDate: '2026-09-30',
        targetMode: 'monitoring',
        uniqueTarget: 60,
        uniqueCount: 41,
    },
    {
        token: 'demo-2a8f55-tegalrejo',
        name: 'SKM Desa Tegalrejo',
        villageCode: 'DEMO-DES-TEGALREJO',
        serviceCodes: ['DEMO-LAY-LEG'],
        status: 'paused',
        startDate: '2026-10-01',
        endDate: '2026-10-31',
        targetMode: 'monitoring',
        uniqueTarget: 50,
        uniqueCount: 11,
    },
    {
        token: 'demo-6e0b77-sumberagung',
        name: 'SKM Desa Sumberagung',
        villageCode: 'DEMO-DES-SUMBERAGUNG',
        serviceCodes: ['DEMO-LAY-NIKAH'],
        status: 'quota_full',
        startDate: '2026-10-01',
        endDate: '2026-10-31',
        targetMode: 'hard_quota',
        uniqueTarget: 30,
        uniqueCount: 30,
    },
];

export const identities: DemoIdentity[] = [
    {
        nik: '3200000000000001',
        scenario: 'database',
        hint: 'Ditemukan di basis data demo. API tidak dipanggil.',
        fullName: 'DEMO Sari Wulandari',
        phone: '080000000011',
        education: 'sma',
        occupation: 'swasta',
        sex: 'perempuan',
        age: 34,
        address: 'Jalan Melati Demo Nomor 1',
        rt: '001',
        rw: '002',
        provinceId: 'DEMO-PROV-JATIM',
        regencyId: 'DEMO-KAB-BWI',
        districtId: 'DEMO-KEC-KARANGANYAR',
        villageId: 'DEMO-DES-BANJARARUM',
    },
    {
        nik: '3200000000000002',
        scenario: 'api_partial',
        hint: 'Mock API menemukan sebagian field. Field kosong dilengkapi manual dan belum terverifikasi.',
        fullName: 'DEMO Budi Santoso',
        occupation: 'wiraswasta',
        sex: 'laki-laki',
        provinceId: 'DEMO-PROV-JATIM',
        regencyId: 'DEMO-KAB-BWI',
    },
    {
        nik: '3200000000000003',
        scenario: 'not_found',
        hint: 'Mock menyatakan tidak ditemukan. Profil diisi manual dan belum terverifikasi.',
    },
    {
        nik: '3200000000000004',
        scenario: 'timeout',
        hint: 'Waktu pencarian habis. Ini bukan tanda data tidak ada. Jalur manual tidak dibuka.',
    },
    {
        nik: '3200000000000005',
        scenario: 'cooldown',
        hint: 'Pengiriman berhasil terakhir masih di dalam 168 jam pada konfigurasi ini.',
        fullName: 'DEMO Rina Kusuma',
        education: 'diploma',
        occupation: 'pns',
        sex: 'perempuan',
        age: 41,
    },
];

/** Enam komponen yang langsung dipakai pengguna layanan. Nomor tetap mengikuti Pasal 21. */
export const statuteComponents: StatuteComponent[] = [
    { number: 1, title: 'Dasar hukum', userFacing: false },
    { number: 2, title: 'Persyaratan', userFacing: true },
    { number: 3, title: 'Sistem, mekanisme, dan prosedur', userFacing: true },
    { number: 4, title: 'Jangka waktu penyelesaian', userFacing: true },
    { number: 5, title: 'Biaya/tarif', userFacing: true },
    { number: 6, title: 'Produk pelayanan', userFacing: true },
    {
        number: 7,
        title: 'Sarana, prasarana, dan/atau fasilitas',
        userFacing: true,
    },
    { number: 8, title: 'Kompetensi pelaksana', userFacing: false },
    { number: 9, title: 'Pengawasan internal', userFacing: false },
    {
        number: 10,
        title: 'Penanganan pengaduan, saran, dan masukan',
        userFacing: false,
    },
    { number: 11, title: 'Jumlah pelaksana', userFacing: false },
    { number: 12, title: 'Jaminan pelayanan', userFacing: false },
    {
        number: 13,
        title: 'Jaminan keamanan dan keselamatan pelayanan',
        userFacing: false,
    },
    { number: 14, title: 'Evaluasi kinerja pelaksana', userFacing: false },
];

export const skmElements = [
    { id: 'persyaratan', number: 1, name: 'Persyaratan' },
    { id: 'prosedur', number: 2, name: 'Sistem, mekanisme, dan prosedur' },
    { id: 'waktu', number: 3, name: 'Waktu penyelesaian' },
    { id: 'biaya', number: 4, name: 'Biaya/tarif' },
    { id: 'produk', number: 5, name: 'Produk spesifikasi jenis pelayanan' },
    { id: 'kompetensi', number: 6, name: 'Kompetensi pelaksana' },
    { id: 'perilaku', number: 7, name: 'Perilaku pelaksana' },
    {
        id: 'pengaduan',
        number: 8,
        name: 'Penanganan pengaduan, saran, dan masukan',
    },
    { id: 'sarana', number: 9, name: 'Sarana dan prasarana' },
] as const;

export const scoreOptions = [
    { value: 1, label: 'Tidak baik' },
    { value: 2, label: 'Kurang baik' },
    { value: 3, label: 'Baik' },
    { value: 4, label: 'Sangat baik' },
] as const;

export const sexOptions = [
    { value: 'laki-laki', label: 'Laki-laki' },
    { value: 'perempuan', label: 'Perempuan' },
] as const;

export const educationOptions = [
    { value: 'tidak_sekolah', label: 'Tidak sekolah' },
    { value: 'sd', label: 'SD' },
    { value: 'smp', label: 'SMP' },
    { value: 'sma', label: 'SMA' },
    { value: 'diploma', label: 'Diploma' },
    { value: 'sarjana', label: 'Sarjana' },
    { value: 'pascasarjana', label: 'Pascasarjana' },
] as const;

export const occupationOptions = [
    { value: 'pns', label: 'PNS' },
    { value: 'tni_polri', label: 'TNI/Polri' },
    { value: 'swasta', label: 'Swasta' },
    { value: 'wiraswasta', label: 'Wiraswasta' },
    { value: 'pelajar_mahasiswa', label: 'Pelajar/Mahasiswa' },
    { value: 'tidak_bekerja', label: 'Tidak bekerja' },
    { value: 'lainnya', label: 'Lainnya' },
] as const;

export const provinces = [{ id: 'DEMO-PROV-JATIM', name: 'Jawa Timur' }];

export const regencies = [
    {
        id: 'DEMO-KAB-BWI',
        name: 'Kabupaten Banyuwangi',
        provinceId: 'DEMO-PROV-JATIM',
    },
];

export const demoResult = {
    villageCode: 'DEMO-DES-MULYOSARI',
    validSubmissions: 18,
    uniqueRespondents: 14,
    cancelled: 1,
    validAnswers: 18,
};

export const faqItems = [
    {
        question: 'Apakah angka pada beranda hasil resmi?',
        answer: 'Tidak. Angka itu demo. Hasil resmi hanya terbit setelah persetujuan publikasi yang terpisah, dan data DEMO tidak masuk laporan resmi.',
    },
    {
        question: 'Apakah 14 komponen standar sama dengan pertanyaan survei?',
        answer: 'Tidak. Empat belas komponen adalah isi standar pelayanan. Pertanyaan demo mengikuti sembilan unsur SKM dan ditandai belum berupa teks resmi.',
    },
    {
        question: 'Apakah lookup NIK membuktikan saya pemilik NIK?',
        answer: 'Tidak. Lookup hanya menunjukkan sumber data pada mock. Tidak ada pencarian publik yang membuka biodata lengkap.',
    },
    {
        question: 'Kapan saya boleh mengisi lagi?',
        answer: 'Pada mock ini, satu identitas demo dianggap masih dalam jeda 168 jam. Pengiriman sebelum jeda itu ditolak dan tidak menggeser waktu jeda.',
    },
    {
        question: 'Mengapa tautan survei yang sudah selesai tetap ada?',
        answer: 'URL tetap dibuka agar status terlihat. Formulir tidak disajikan seolah survei masih menerima jawaban.',
    },
];

export const guideSteps = [
    'Pilih kecamatan, lalu desa atau kelurahan.',
    'Baca standar pelayanan sebelum menilai.',
    'Isi survei yang statusnya sedang berjalan.',
];

export function districtByCode(code: string): District | undefined {
    return districts.find((item) => item.code === code);
}

export function villageByCode(code: string): Village | undefined {
    return villages.find((item) => item.code === code);
}

export function villagesInDistrict(code: string): Village[] {
    return villages.filter((item) => item.districtCode === code);
}

export function serviceByCode(code: string): DemoService | undefined {
    return services.find((item) => item.code === code);
}

export function servicesInVillage(code: string): DemoService[] {
    return services.filter((item) => item.villageCode === code);
}

export function surveyByToken(token: string): DemoSurvey | undefined {
    return surveys.find((item) => item.token === token);
}

export function surveysForVillage(code: string): DemoSurvey[] {
    return surveys.filter((item) => item.villageCode === code);
}

export function activeSurveys(): DemoSurvey[] {
    return surveys.filter((item) => item.status === 'active');
}

export function identityByNik(nik: string): DemoIdentity | undefined {
    return identities.find((item) => item.nik === nik);
}

export function unitLabel(kind: UnitKind): string {
    return kind === 'kelurahan' ? 'Kelurahan' : 'Desa';
}

export function unitPath(village: Village): string {
    const prefix = village.kind === 'kelurahan' ? '/kelurahan' : '/desa';

    return `${prefix}/${village.code}`;
}

export function servicePath(code: string): string {
    return `/layanan/${code}`;
}

export function surveyPath(token: string): string {
    return `/survei/${token}`;
}

export function districtPath(code: string): string {
    return `/kecamatan/${code}`;
}

export function formatDate(value: string): string {
    const [year, month, day] = value.split('-').map(Number);
    const date = new Date(Date.UTC(year, month - 1, day));

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        timeZone: 'UTC',
    }).format(date);
}

export function statusLabel(status: SurveyStatus): string {
    const labels: Record<SurveyStatus, string> = {
        active: 'Sedang berjalan',
        not_started: 'Belum mulai',
        finished: 'Selesai',
        paused: 'Dijeda',
        quota_full: 'Kuota penuh',
    };

    return labels[status];
}

export function componentBody(
    serviceName: string,
    component: StatuteComponent,
): string {
    const specific: Record<number, string> = {
        2: 'Pemohon demo membawa identitas dan mengisi formulir di balai. Daftar ini fiktif.',
        3: 'Permohonan dicatat, diperiksa petugas demo, lalu surat diserahkan atau ditolak dengan alasan.',
        4: 'Perkiran demo: tiga hari kerja setelah berkas dinyatakan lengkap.',
        5: 'Pada data demo, layanan ini tidak dipungut biaya.',
        6: `Produk demo berupa ${serviceName.toLowerCase()} dalam bentuk cetak.`,
        7: 'Ruang tunggu, meja layanan, dan papan informasi demo tersedia di balai.',
    };

    return (
        specific[component.number] ??
        `Uraian demo untuk komponen "${component.title}" pada ${serviceName}. Bukan kutipan naskah resmi.`
    );
}

export function orderedComponents(): StatuteComponent[] {
    const facing = statuteComponents.filter((item) => item.userFacing);
    const rest = statuteComponents.filter((item) => !item.userFacing);

    return [...facing, ...rest];
}

export function regenciesFor(provinceId: string) {
    return regencies.filter((item) => item.provinceId === provinceId);
}

export function wait(ms: number): Promise<void> {
    return new Promise((resolve) => {
        window.setTimeout(resolve, ms);
    });
}
