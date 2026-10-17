export type InstrumentFamily = 'skm' | 'spkp' | 'spak';

export type ScoreDirection = 'higher_is_better' | 'lower_is_better';

export type FaceTone = 'sangat-tidak' | 'kurang' | 'puas' | 'sangat';

export type SurveyChoice = {
    id: string;
    score: number;
    label: string;
    normalizedScore?: string;
    isNotApplicable?: boolean;
};

export type SurveyQuestion = {
    id: string;
    family: InstrumentFamily;
    order: number;
    title: string;
    prompt: string;
    draft: boolean;
    direction: ScoreDirection;
    choices: readonly SurveyChoice[];
};

/** Batas aplikasi untuk alasan skor terendah. Bukan batas naskah resmi. */
export const REASON_MAX_LENGTH = 500;

/** Batas aplikasi untuk kritik dan saran. Bukan batas naskah resmi. */
export const COMMENT_MAX_LENGTH = 1000;

const satisfaction: readonly SurveyChoice[] = [
    { id: 'tidak-baik', score: 1, label: 'Tidak baik' },
    { id: 'kurang-baik', score: 2, label: 'Kurang baik' },
    { id: 'baik', score: 3, label: 'Baik' },
    { id: 'sangat-baik', score: 4, label: 'Sangat baik' },
];

const timeChoices: readonly SurveyChoice[] = [
    { id: 'sangat-lambat', score: 1, label: 'Sangat lambat' },
    { id: 'lambat', score: 2, label: 'Lambat' },
    { id: 'cepat', score: 3, label: 'Cepat' },
    { id: 'sangat-cepat', score: 4, label: 'Sangat cepat' },
];

const costChoices: readonly SurveyChoice[] = [
    { id: 'sangat-tidak-sesuai', score: 1, label: 'Sangat tidak sesuai' },
    { id: 'kurang-sesuai', score: 2, label: 'Kurang sesuai' },
    { id: 'sesuai', score: 3, label: 'Sesuai' },
    { id: 'sangat-sesuai', score: 4, label: 'Sangat sesuai' },
];

const clarityChoices: readonly SurveyChoice[] = [
    { id: 'sangat-tidak-jelas', score: 1, label: 'Sangat tidak jelas' },
    { id: 'kurang-jelas', score: 2, label: 'Kurang jelas' },
    { id: 'jelas', score: 3, label: 'Jelas' },
    { id: 'sangat-jelas', score: 4, label: 'Sangat jelas' },
];

const fairnessChoices: readonly SurveyChoice[] = [
    { id: 'sangat-tidak-adil', score: 1, label: 'Sangat tidak adil' },
    { id: 'kurang-adil', score: 2, label: 'Kurang adil' },
    { id: 'adil', score: 3, label: 'Adil' },
    { id: 'sangat-adil', score: 4, label: 'Sangat adil' },
];

/** Skor mentah naik berarti kejadian yang dinilai makin sering. Arah metadata membalik normalisasi sekali. */
const frequencyChoices: readonly SurveyChoice[] = [
    { id: 'tidak-pernah', score: 1, label: 'Tidak pernah' },
    { id: 'jarang', score: 2, label: 'Jarang' },
    { id: 'sering', score: 3, label: 'Sering' },
    { id: 'sangat-sering', score: 4, label: 'Sangat sering' },
];

const draftPrompt = (subject: string): string =>
    `Simulasi draft: bagaimana penilaian Anda tentang ${subject}? Teks ini belum diverifikasi sebagai instrumen resmi.`;

export const surveyQuestions: readonly SurveyQuestion[] = [
    {
        id: 'skm-persyaratan',
        family: 'skm',
        order: 1,
        title: 'Persyaratan',
        prompt: draftPrompt('persyaratan layanan'),
        draft: true,
        direction: 'higher_is_better',
        choices: satisfaction,
    },
    {
        id: 'skm-prosedur',
        family: 'skm',
        order: 2,
        title: 'Sistem, mekanisme, dan prosedur',
        prompt: draftPrompt('prosedur layanan'),
        draft: true,
        direction: 'higher_is_better',
        choices: satisfaction,
    },
    {
        id: 'skm-waktu',
        family: 'skm',
        order: 3,
        title: 'Waktu penyelesaian',
        prompt: draftPrompt('waktu penyelesaian'),
        draft: true,
        direction: 'higher_is_better',
        choices: timeChoices,
    },
    {
        id: 'skm-biaya',
        family: 'skm',
        order: 4,
        title: 'Biaya/tarif',
        prompt: draftPrompt('kesesuaian biaya atau tarif'),
        draft: true,
        direction: 'higher_is_better',
        choices: costChoices,
    },
    {
        id: 'skm-produk',
        family: 'skm',
        order: 5,
        title: 'Produk spesifikasi jenis pelayanan',
        prompt: draftPrompt('produk layanan'),
        draft: true,
        direction: 'higher_is_better',
        choices: satisfaction,
    },
    {
        id: 'skm-kompetensi',
        family: 'skm',
        order: 6,
        title: 'Kompetensi pelaksana',
        prompt: draftPrompt('kompetensi pelaksana'),
        draft: true,
        direction: 'higher_is_better',
        choices: satisfaction,
    },
    {
        id: 'skm-perilaku',
        family: 'skm',
        order: 7,
        title: 'Perilaku pelaksana',
        prompt: draftPrompt('perilaku pelaksana'),
        draft: true,
        direction: 'higher_is_better',
        choices: satisfaction,
    },
    {
        id: 'skm-pengaduan',
        family: 'skm',
        order: 8,
        title: 'Penanganan pengaduan, saran, dan masukan',
        prompt: draftPrompt('penanganan pengaduan'),
        draft: true,
        direction: 'higher_is_better',
        choices: satisfaction,
    },
    {
        id: 'skm-sarana',
        family: 'skm',
        order: 9,
        title: 'Sarana dan prasarana',
        prompt: draftPrompt('sarana dan prasarana'),
        draft: true,
        direction: 'higher_is_better',
        choices: satisfaction,
    },
    {
        id: 'spkp-kejelasan',
        family: 'spkp',
        order: 1,
        title: 'Kejelasan informasi layanan',
        prompt: draftPrompt(
            'kejelasan informasi. Contoh SPKP, bukan teks SE PANRB',
        ),
        draft: true,
        direction: 'higher_is_better',
        choices: clarityChoices,
    },
    {
        id: 'spkp-keadilan',
        family: 'spkp',
        order: 2,
        title: 'Keadilan perlakuan',
        prompt: draftPrompt('keadilan perlakuan. Contoh SPKP, bukan teks SE PANRB'),
        draft: true,
        direction: 'higher_is_better',
        choices: fairnessChoices,
    },
    {
        id: 'spak-imbalan',
        family: 'spak',
        order: 1,
        title: 'Permintaan imbalan',
        prompt: draftPrompt(
            'seberapa sering ada permintaan imbalan. Contoh SPAK, bukan teks SE PANRB',
        ),
        draft: true,
        direction: 'lower_is_better',
        choices: frequencyChoices,
    },
    {
        id: 'spak-pembedaan',
        family: 'spak',
        order: 2,
        title: 'Perlakuan berbeda karena imbalan',
        prompt: draftPrompt(
            'seberapa sering perlakuan berbeda karena imbalan. Contoh SPAK, bukan teks SE PANRB',
        ),
        draft: true,
        direction: 'lower_is_better',
        choices: frequencyChoices,
    },
];

export type FamilyFlags = Record<InstrumentFamily, boolean>;

export function questionsForFamilies(
    flags: FamilyFlags,
): SurveyQuestion[] {
    return surveyQuestions.filter((question) => flags[question.family]);
}

export function familyLabel(family: InstrumentFamily): string {
    if (family === 'spkp') {
        return 'SPKP';
    }

    if (family === 'spak') {
        return 'SPAK';
    }

    return 'SKM';
}
