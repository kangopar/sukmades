export type FormOption = {
    id: string;
    label: string;
    group?: string;
    disabled?: boolean;
};

export type OptionQuery = {
    level: 'kecamatan' | 'desa';
    q: string;
    limit: number;
    cursor: string | null;
    parent: string | null;
};

export type OptionPage = {
    data: FormOption[];
    next_cursor: string | null;
};

export type UploadItem = {
    id: string;
    file: File;
    name: string;
    size: number;
    type: string;
    progress: number;
    error: string | null;
    previewUrl: string | null;
};

export type DemoFormModel = {
    nik: string;
    fullName: string;
    email: string;
    password: string;
    phone: string;
    address: string;
    rt: string;
    rw: string;
    maskedDate: string;
    search: string;
    url: string;
    notes: string;
    education: string | null;
    occupation: string | null;
    sex: string;
    services: string[];
    districtId: string | null;
    villageId: string | null;
    channels: string[];
    notify: boolean;
    visitDate: string;
    visitTime: string;
    visitAt: string;
    rangeStart: string;
    rangeEnd: string;
    color: string;
    score: number;
    rangeLow: number;
    rangeHigh: number;
    tags: string[];
    age: number | null;
    suggestion: string | null;
    contentHtml: string;
    attachment: UploadItem | null;
    files: UploadItem[];
    avatar: UploadItem | null;
};

export function emptyForm(): DemoFormModel {
    return {
        nik: '',
        fullName: '',
        email: '',
        password: '',
        phone: '',
        address: '',
        rt: '',
        rw: '',
        maskedDate: '',
        search: '',
        url: '',
        notes: '',
        education: null,
        occupation: null,
        sex: '',
        services: [],
        districtId: null,
        villageId: null,
        channels: [],
        notify: false,
        visitDate: '',
        visitTime: '',
        visitAt: '',
        rangeStart: '',
        rangeEnd: '',
        color: '#4b38b3',
        score: 3,
        rangeLow: 2,
        rangeHigh: 4,
        tags: [],
        age: null,
        suggestion: null,
        contentHtml: '',
        attachment: null,
        files: [],
        avatar: null,
    };
}

export function exampleForm(): DemoFormModel {
    return {
        ...emptyForm(),
        nik: '3201010101010001',
        fullName: 'Sari Wulandari',
        email: 'sari.demo@example.com',
        password: 'contoh-rahasia',
        phone: '081234567890',
        search: 'loket',
        url: 'https://example.com/demo',
        notes: 'Catatan admin demo, bukan teks instrumen resmi.',
        education: 'sma',
        occupation: 'swasta',
        sex: 'perempuan',
        services: ['surat', 'domisili'],
        districtId: 'DEMO-KEC-SUMBEREJO',
        villageId: null,
        channels: ['email'],
        notify: true,
        visitDate: '2026-10-20',
        visitTime: '09:30',
        visitAt: '2026-10-20T09:30',
        rangeStart: '2026-10-01',
        rangeEnd: '2026-10-31',
        color: '#0ab39c',
        score: 4,
        rangeLow: 2,
        rangeHigh: 5,
        tags: ['demo', 'standar'],
        age: 34,
        suggestion: 'loket',
        contentHtml: '<p>Contoh <strong>standar pelayanan</strong> demo.</p>',
    };
}
