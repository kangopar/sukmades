<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, nextTick, onUnmounted, reactive, ref, watch } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import CelebrationMark from '@/components/survey/CelebrationMark.vue';
import SurveyQuestionCard from '@/components/survey/SurveyQuestionCard.vue';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { useSurveyFlow } from '@/composables/useSurveyFlow';
import { notify, type ToastTone } from '@/lib/notify';
import type { FormOption } from '@/components/form/types';
import type { SurveyQuestion } from '@/data/surveyQuestions';
import { apiUnavailableFields, manualRequiredFields } from '@/data/surveyProfileContract';

type LookupPhase =
    | 'idle'
    | 'invalid_nik'
    | 'loading'
    | 'found_complete'
    | 'found_partial'
    | 'not_found'
    | 'unavailable'
    | 'unauthorized'
    | 'timeout'
    | 'cooldown';

type LookupOrigin = 'none' | 'database' | 'api';

type ProfileKey =
    | 'full_name'
    | 'education'
    | 'occupation'
    | 'sex'
    | 'age'
    | 'phone'
    | 'address'
    | 'rt'
    | 'rw'
    | 'province_code'
    | 'regency_code'
    | 'district_code'
    | 'village_code';

const props = defineProps<{
    token: string;
    title: string;
    unit: string;
    unitKind: string;
    district: string;
    regency: string;
    availability: 'open' | 'paused' | 'closed';
    integrationReady: boolean;
    services: FormOption[];
    questions: SurveyQuestion[];
    catalogs: {
        education: FormOption[];
        occupation: FormOption[];
        sex: FormOption[];
        provinces: FormOption[];
    };
    proof: string;
}>();

const questions = computed(() => props.questions);
const unitLabel = computed(() => {
    const prefix = props.unitKind === 'kelurahan' ? 'Kelurahan' : 'Desa';

    return props.unit.toLocaleLowerCase('id').startsWith(prefix.toLocaleLowerCase('id'))
        ? props.unit
        : `${prefix} ${props.unit}`;
});
const flow = useSurveyFlow(questions);
const nik = ref('');
const phase = ref<LookupPhase>('idle');
const origin = ref<LookupOrigin>('none');
const missing = ref<string[]>([]);
const generation = ref<number | null>(null);
const manualAllowed = ref(false);
const serviceId = ref(props.services[0]?.id ?? '');
const comment = ref('');
const notice = ref('');
const receipt = ref('');
const thankYouOpen = ref(false);
const submitting = ref(false);
const idempotencyKey = ref(crypto.randomUUID());
const profile = reactive({
    full_name: '',
    education: '',
    occupation: '',
    sex: '',
    age: '',
    phone: '',
    address: '',
    rt: '',
    rw: '',
    province_code: '',
    regency_code: '',
    district_code: '',
    village_code: '',
});
const masked = reactive({
    full_name: '',
    phone: '',
    address: '',
    education: '',
    occupation: '',
    sex: '',
    age: '',
    rt: '',
    rw: '',
    province_code: '',
    regency_code: '',
    district_code: '',
    village_code: '',
});
const regencies = ref<FormOption[]>([]);
const districts = ref<FormOption[]>([]);
const villages = ref<FormOption[]>([]);
const questionStart = ref<HTMLElement | null>(null);
const retryAt = ref<number | null>(null);
const nowMs = ref(Date.now());
let lookupGeneration = 0;
let cooldownClock: number | undefined;
let thankYouTimer: number | undefined;

function stopCooldownClock(): void {
    if (cooldownClock !== undefined) {
        window.clearInterval(cooldownClock);
        cooldownClock = undefined;
    }
}

function startCooldownClock(): void {
    stopCooldownClock();
    nowMs.value = Date.now();
    cooldownClock = window.setInterval(() => {
        nowMs.value = Date.now();

        if (phase.value === 'cooldown' && retryAt.value !== null && nowMs.value >= retryAt.value) {
            stopCooldownClock();
            void lookup();
        }
    }, 1000);
}

function stopThankYouTimer(): void {
    if (thankYouTimer !== undefined) {
        window.clearTimeout(thankYouTimer);
        thankYouTimer = undefined;
    }
}

function keepThankYouOpen(event: Event): void {
    event.preventDefault();
}

onUnmounted(() => {
    stopCooldownClock();
    stopThankYouTimer();
});

const textFields = ['full_name', 'education', 'occupation', 'sex', 'age', 'phone', 'address', 'rt', 'rw', 'province_code', 'regency_code', 'district_code', 'village_code'] as const;

watch(
    () => flow.payload.value,
    () => {
        if (!submitting.value && receipt.value === '') {
            idempotencyKey.value = crypto.randomUUID();
        }
    },
);

function blankProfile(): void {
    profile.full_name = '';
    profile.education = '';
    profile.occupation = '';
    profile.sex = '';
    profile.age = '';
    profile.phone = '';
    profile.address = '';
    profile.rt = '';
    profile.rw = '';
    profile.province_code = '';
    profile.regency_code = '';
    profile.district_code = '';
    profile.village_code = '';
    regencies.value = [];
    districts.value = [];
    villages.value = [];
}

function blankMask(): void {
    for (const field of textFields) {
        masked[field] = '';
    }
}

watch(nik, (value) => {
    const digits = value.replace(/\D/g, '').slice(0, 16);

    if (digits !== value) {
        nik.value = digits;

        return;
    }

    lookupGeneration += 1;
    phase.value = 'idle';
    origin.value = 'none';
    generation.value = null;
    missing.value = [];
    manualAllowed.value = false;
    blankMask();
    blankProfile();
    flow.reset();
    receipt.value = '';
    notice.value = '';
    comment.value = '';
    retryAt.value = null;
    stopCooldownClock();

    if (digits.length === 16) {
        void lookup();
    }
});

async function loadAreas(parent: string): Promise<FormOption[]> {
    if (parent === '') {
        return [];
    }

    const response = await fetch(`/domisili?induk=${encodeURIComponent(parent)}`, {
        headers: { Accept: 'application/json' },
    });

    if (!response.ok) {
        return [];
    }

    const payload = (await response.json()) as { data?: FormOption[] };

    return payload.data ?? [];
}

watch(() => profile.province_code, async (value, previous) => {
    if (value === previous) {
        return;
    }

    profile.regency_code = '';
    profile.district_code = '';
    profile.village_code = '';
    districts.value = [];
    villages.value = [];
    regencies.value = await loadAreas(value);
});

watch(() => profile.regency_code, async (value, previous) => {
    if (value === previous) {
        return;
    }

    profile.district_code = '';
    profile.village_code = '';
    villages.value = [];
    districts.value = await loadAreas(value);
});

watch(() => profile.district_code, async (value, previous) => {
    if (value === previous) {
        return;
    }

    profile.village_code = '';
    villages.value = await loadAreas(value);
});

const areaFields: ProfileKey[] = ['province_code', 'regency_code', 'district_code', 'village_code'];

function indonesianPhone(value: string): boolean {
    return /^08\d{8,10}$/.test(value);
}

function phoneMessage(value: string): string {
    if (value === '') {
        return '';
    }

    if (/\D/.test(value)) {
        return 'Nomor telepon hanya boleh angka.';
    }

    if (!value.startsWith('08')) {
        return 'Nomor telepon diawali 08.';
    }

    if (value.length < 10 || value.length > 12) {
        return 'Nomor telepon berisi 10 sampai 12 digit.';
    }

    return '';
}

function ageMessage(value: string): string {
    if (value === '') {
        return '';
    }

    if (/\D/.test(value)) {
        return 'Usia hanya boleh angka.';
    }

    const age = Number(value);

    if (!Number.isInteger(age) || age < 15 || age > 122) {
        return 'Usia diisi dari 15 sampai 122 tahun.';
    }

    return '';
}

const manualEntry = computed(() =>
    manualAllowed.value && (phase.value === 'not_found' || phase.value === 'unavailable' || phase.value === 'unauthorized'),
);

function locked(field: ProfileKey): boolean {
    if (phase.value === 'cooldown' || phase.value === 'idle' || phase.value === 'loading' || phase.value === 'invalid_nik') {
        return true;
    }

    if (manualEntry.value) {
        return false;
    }

    if (areaFields.includes(field)) {
        return masked[field] !== '';
    }

    if (origin.value === 'api') {
        return field !== 'phone' && !missing.value.includes(field);
    }

    if (origin.value === 'database') {
        return !missing.value.includes(field);
    }

    return true;
}

function display(field: keyof typeof masked): string {
    if (locked(field) && masked[field] !== '') {
        return masked[field];
    }

    return profile[field];
}

function writeField(field: keyof typeof profile, value: string): void {
    if (!locked(field)) {
        profile[field] = value;
    }
}

function filled(field: keyof typeof profile): boolean {
    return String(profile[field] ?? '').trim() !== '';
}

function profileFieldReady(field: (typeof manualRequiredFields)[number] | (typeof apiUnavailableFields)[number]): boolean {
    if (field === 'phone') {
        return indonesianPhone(profile.phone);
    }

    if (field === 'age') {
        const age = Number(profile.age);

        return Number.isInteger(age) && age >= 15 && age <= 122;
    }

    if (field === 'rt' || field === 'rw') {
        return /^\d{1,3}$/.test(profile[field]);
    }

    return filled(field);
}

const manualReady = computed(() =>
    manualRequiredFields.every((field) => profileFieldReady(field)),
);

const openedFieldsReady = computed(() =>
    missing.value.every((field) => field in profile && profile[field as keyof typeof profile].trim() !== ''),
);

const questionsOpen = computed(() => {
    if (props.availability !== 'open' || serviceId.value === '' || phase.value === 'cooldown') {
        return false;
    }

    if (origin.value === 'database') {
        return phase.value === 'found_complete' || (phase.value === 'found_partial' && openedFieldsReady.value);
    }

    if (origin.value === 'api') {
        return apiUnavailableFields.every((field) => profileFieldReady(field)) && openedFieldsReady.value;
    }

    return manualEntry.value && manualReady.value;
});

watch(questionsOpen, async (open) => {
    if (!open) {
        return;
    }

    await nextTick();
    questionStart.value?.scrollIntoView({
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
        block: 'start',
    });
    questionStart.value?.focus();
});

const cooldownRemaining = computed(() => {
    if (retryAt.value === null) {
        return '';
    }

    const seconds = Math.max(0, Math.ceil((retryAt.value - nowMs.value) / 1000));
    const days = Math.floor(seconds / 86400);
    const hours = Math.floor((seconds % 86400) / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    const parts: string[] = [];

    if (days > 0) {
        parts.push(`${days} hari`);
    }

    if (hours > 0) {
        parts.push(`${hours} jam`);
    }

    if (minutes > 0) {
        parts.push(`${minutes} menit`);
    }

    parts.push(`${seconds % 60} detik`);

    return parts.join(' ');
});

const cooldownWhen = computed(() => {
    if (retryAt.value === null) {
        return '';
    }

    const formatted = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23',
    }).format(new Date(retryAt.value));

    return `${formatted} WIB`;
});

const availabilityText = computed(() => {
    if (props.availability === 'paused') {
        return 'Survei sedang dijeda. Jawaban tidak diterima.';
    }

    if (props.availability === 'closed') {
        return 'Survei berada di luar periode aktif.';
    }

    return '';
});

const inputClass = 'mt-1 w-full min-h-11 rounded-xl border border-slate-200 bg-white px-3 text-base text-slate-900 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500';

function xsrf(): string {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);

    return match ? decodeURIComponent(match[1]) : '';
}

async function postJson(path: string, body: Record<string, unknown>): Promise<Response> {
    return fetch(path, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-XSRF-TOKEN': xsrf(),
        },
        body: JSON.stringify(body),
        signal: AbortSignal.timeout(20000),
    });
}

async function lookup(): Promise<void> {
    const requestNik = nik.value;
    const requestId = ++lookupGeneration;
    phase.value = 'loading';
    notice.value = '';

    try {
        const response = await postJson(`/survei/${props.token}/profil`, { nik: requestNik });

        if (requestId !== lookupGeneration || requestNik !== nik.value) {
            return;
        }

        if (response.status === 419) {
            phase.value = 'idle';
            notice.value = 'Sesi berakhir. Muat ulang halaman, lalu tulis NIK lagi.';
            notify('warning', notice.value);

            return;
        }

        const payload = (await response.json()) as {
            status?: LookupPhase;
            missing?: string[];
            manual_allowed?: boolean;
            generation?: number | null;
            origin?: LookupOrigin;
            retry_at?: string | null;
            masked?: Partial<typeof masked>;
        };
        phase.value = payload.status ?? 'unavailable';
        missing.value = payload.missing ?? [];
        manualAllowed.value = payload.manual_allowed === true;
        generation.value = payload.generation ?? null;
        origin.value = payload.origin ?? 'none';
        const parsedRetry = typeof payload.retry_at === 'string' ? Date.parse(payload.retry_at) : Number.NaN;
        retryAt.value = Number.isFinite(parsedRetry) ? parsedRetry : null;
        blankMask();

        if (payload.masked) {
            for (const field of textFields) {
                const value = payload.masked[field];

                if (typeof value === 'string') {
                    masked[field] = value;
                }
            }
        }

        if (phase.value === 'cooldown' && retryAt.value !== null) {
            startCooldownClock();
        } else {
            stopCooldownClock();
        }

        announceLookup(phase.value);
    } catch (error) {
        if (requestId !== lookupGeneration || requestNik !== nik.value) {
            return;
        }

        phase.value = error instanceof DOMException && error.name === 'TimeoutError' ? 'timeout' : 'unavailable';
        notice.value = phase.value === 'timeout'
            ? 'Pencarian melebihi waktu. Data di halaman ini tetap ada.'
            : 'Koneksi pencarian gagal. Coba lagi.';
        notify(phase.value === 'timeout' ? 'warning' : 'error', notice.value);
    }
}

function announceLookup(status: LookupPhase): void {
    const messages: Partial<Record<LookupPhase, { type: ToastTone; message: string }>> = {
        found_complete: { type: 'success', message: 'Data kependudukan ditemukan.' },
        found_partial: { type: 'warning', message: 'Data kependudukan belum lengkap.' },
        not_found: { type: 'warning', message: 'Data tidak ditemukan. Lengkapi profil.' },
        unavailable: { type: 'warning', message: 'Layanan kependudukan belum dapat dipakai.' },
        unauthorized: { type: 'warning', message: 'Akses API kependudukan ditolak. Isi profil secara manual.' },
        timeout: { type: 'warning', message: 'Pencarian melebihi waktu. Data di halaman ini tetap ada.' },
        cooldown: { type: 'warning', message: 'NIK ini masih dalam jeda. Pertanyaan tampil lagi setelah hitungan mundur selesai.' },
        invalid_nik: { type: 'error', message: 'Nomor identitas tidak sesuai.' },
    };
    const item = messages[status];

    if (item) {
        notify(item.type, item.message);
    }
}

function submissionMessage(payload: {
    message?: string;
    errors?: Record<string, string | string[]>;
}): string {
    if (payload.errors) {
        for (const value of Object.values(payload.errors)) {
            const text = Array.isArray(value) ? value[0] : value;

            if (typeof text === 'string' && text !== '') {
                return text;
            }
        }
    }

    return payload.message ?? 'Pengiriman ditolak. Jawaban tetap di halaman ini.';
}

function warningSubmission(code: string | undefined): boolean {
    return ['cooldown', 'paused', 'closed', 'quota', 'unavailable', 'timeout', 'stale_lookup'].includes(code ?? '');
}

async function submit(): Promise<void> {
    if (!questionsOpen.value || flow.payload.value === null || submitting.value || receipt.value !== '') {
        return;
    }

    submitting.value = true;
    notice.value = '';

    try {
        const response = await postJson(`/survei/${props.token}/kirim`, {
            nik: nik.value,
            generation: generation.value,
            service_id: Number(serviceId.value),
            idempotency_key: idempotencyKey.value,
            comment: comment.value,
            profile: {
                full_name: locked('full_name') ? '' : profile.full_name,
                education: locked('education') ? '' : profile.education,
                occupation: locked('occupation') ? '' : profile.occupation,
                sex: locked('sex') ? '' : profile.sex,
                age: locked('age') || profile.age === '' ? null : Number(profile.age),
                phone: locked('phone') ? '' : profile.phone,
                address: locked('address') ? '' : profile.address,
                rt: locked('rt') ? '' : profile.rt,
                rw: locked('rw') ? '' : profile.rw,
                province_code: locked('province_code') ? '' : profile.province_code,
                regency_code: locked('regency_code') ? '' : profile.regency_code,
                district_code: locked('district_code') ? '' : profile.district_code,
                village_code: locked('village_code') ? '' : profile.village_code,
            },
            answers: flow.payload.value.map((answer) => ({
                question_id: Number(answer.questionId),
                option_id: Number(answer.choiceId),
                reason: answer.reason ?? '',
            })),
        });

        if (response.status === 419) {
            notice.value = 'Sesi berakhir. Muat ulang halaman. Jawaban di memori halaman ini belum dikirim.';
            notify('warning', notice.value);

            return;
        }

        const payload = (await response.json()) as {
            receipt?: string;
            message?: string;
            error?: string;
            errors?: Record<string, string | string[]>;
        };

        if (response.ok && payload.receipt) {
            receipt.value = payload.receipt;
            thankYouOpen.value = true;
            stopThankYouTimer();
            thankYouTimer = window.setTimeout(() => {
                lookupGeneration += 1;
                nik.value = '';
                idempotencyKey.value = crypto.randomUUID();
                router.visit('/', { replace: true });
            }, 3000);
            return;
        }

        notice.value = submissionMessage(payload);
        notify(warningSubmission(payload.error) ? 'warning' : 'error', notice.value);
    } catch (error) {
        notice.value = error instanceof DOMException && error.name === 'TimeoutError'
            ? 'Waktu kirim habis. Jawaban tetap di halaman ini. Kirim lagi memakai kunci yang sama.'
            : 'Koneksi gagal. Jawaban tetap di halaman ini. Kirim lagi.';
        notify(error instanceof DOMException && error.name === 'TimeoutError' ? 'warning' : 'error', notice.value);
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <Head :title="title" />
    <main class="survey-sheet mx-auto w-full max-w-3xl px-4 py-8">
        <header class="mb-6 text-center">
            <p class="text-sm font-medium tracking-wide text-[#405189]">Kabupaten {{ regency.replace(/^Kabupaten\s+/i, '') }}</p>
            <h1 class="mt-2 text-2xl font-semibold tracking-wide text-slate-900 sm:text-3xl">SURVEI KEPUASAN MASYARAKAT</h1>
            <p v-if="district" class="mt-2 text-lg text-slate-700">{{ district }}</p>
            <p class="mt-1 text-base text-slate-800">{{ services.length === 1 ? services[0].label : title }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ unitLabel }}</p>
        </header>

        <p v-if="availabilityText" class="mb-4 rounded-2xl bg-amber-50 px-4 py-3 text-sm text-amber-950" role="status">{{ availabilityText }}</p>
        <p v-if="!integrationReady" class="mb-4 rounded-2xl bg-white px-4 py-3 text-sm text-slate-600 shadow-sm">
            Integrasi kependudukan produksi belum siap. Pencarian di luar basis data tidak memanggil API.
        </p>
        <p v-if="notice" class="mb-4 rounded-2xl bg-white px-4 py-3 text-sm shadow-sm" role="alert">{{ notice }}</p>
        <p v-if="receipt" class="mb-4 rounded-2xl bg-emerald-50 px-4 py-3 text-sm text-emerald-950">Tanda terima {{ receipt }}</p>

        <section class="rounded-3xl border border-slate-200 border-t-4 border-t-[#f97316] bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-xl font-semibold text-slate-900">Profil responden</h2>
            <p class="mt-1 text-sm text-slate-500">Isi NIK 16 digit. Pencarian berjalan sendiri. Bidang lain terkunci sampai hasil pencarian diketahui.</p>
            <p class="mt-1 text-sm text-slate-500">Status pembuktian pemilik NIK: {{ proof.replaceAll('_', ' ') }}.</p>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium text-slate-700 sm:col-span-2">
                    NIK
                    <input v-model="nik" :class="inputClass" inputmode="numeric" maxlength="16" autocomplete="off" placeholder="16 digit" />
                </label>
                <p v-if="phase === 'loading'" class="text-sm text-[#405189] sm:col-span-2" role="status">Mencari data kependudukan...</p>
                <p v-else-if="phase === 'cooldown'" class="rounded-xl bg-amber-50 px-3 py-3 text-sm text-amber-950 sm:col-span-2" role="status">
                    NIK ini masih dalam jeda. Pertanyaan belum dapat diisi.
                    <span class="mt-1 block text-base font-semibold tabular-nums">Dapat diisi lagi dalam {{ cooldownRemaining }}.</span>
                    <span v-if="cooldownWhen" class="mt-1 block">Pada {{ cooldownWhen }}.</span>
                </p>
                <p v-else-if="origin === 'database'" class="text-sm text-emerald-800 sm:col-span-2">Data ada di basis data. Isian dikunci dan ditampilkan tersensor.</p>
                <p v-else-if="origin === 'api'" class="text-sm text-emerald-800 sm:col-span-2">Data ada di kependudukan. Isi nomor telepon Indonesia yang valid agar pertanyaan pertama tampil.</p>
                <p v-else-if="phase === 'not_found'" class="text-sm text-amber-900 sm:col-span-2">Data tidak ditemukan. Isi seluruh profil. Isian manual belum terverifikasi.</p>
                <p v-else-if="phase === 'unauthorized' && manualAllowed" class="text-sm text-amber-900 sm:col-span-2">Akses API kependudukan ditolak. Isi profil secara manual. Isian ini belum terverifikasi.</p>
                <p v-else-if="phase === 'unavailable' && manualAllowed" class="text-sm text-amber-900 sm:col-span-2">Kependudukan belum dapat dicek. Isi profil secara manual. Isian ini belum terverifikasi.</p>
                <p v-else-if="phase === 'unavailable' || phase === 'timeout'" class="text-sm text-amber-900 sm:col-span-2">Lookup kependudukan tidak tersedia. Bidang lain tetap terkunci dan jawaban belum dapat disimpan.</p>

                <label class="block text-sm font-medium text-slate-700">
                    Nama lengkap
                    <input :class="inputClass" :value="display('full_name')" :disabled="locked('full_name')" maxlength="150" @input="writeField('full_name', ($event.target as HTMLInputElement).value)" />
                </label>
                <label class="block text-sm font-medium text-slate-700">
                    Nomor telepon
                    <input :class="inputClass" :value="display('phone')" :disabled="locked('phone')" inputmode="numeric" maxlength="12" placeholder="08xxxxxxxxxx" :aria-invalid="phoneMessage(profile.phone) !== ''" @input="writeField('phone', ($event.target as HTMLInputElement).value)" />
                    <span v-if="!locked('phone') && phoneMessage(profile.phone) !== ''" class="mt-1 block text-sm text-red-700" role="alert">{{ phoneMessage(profile.phone) }}</span>
                </label>
                <SukCombobox v-if="!locked('education')" v-model="profile.education" :options="catalogs.education" label="Pendidikan" show-label light />
                <label v-else class="block text-sm font-medium text-slate-700">
                    Pendidikan
                    <input :class="inputClass" :value="display('education')" disabled />
                </label>
                <SukCombobox v-if="!locked('occupation')" v-model="profile.occupation" :options="catalogs.occupation" label="Pekerjaan" show-label light />
                <label v-else class="block text-sm font-medium text-slate-700">
                    Pekerjaan
                    <input :class="inputClass" :value="display('occupation')" disabled />
                </label>
                <SukCombobox v-if="!locked('sex')" v-model="profile.sex" :options="catalogs.sex" label="Jenis kelamin" show-label light />
                <label v-else class="block text-sm font-medium text-slate-700">
                    Jenis kelamin
                    <input :class="inputClass" :value="display('sex')" disabled />
                </label>
                <label class="block text-sm font-medium text-slate-700">
                    Usia
                    <input :class="inputClass" :value="display('age')" :disabled="locked('age')" inputmode="numeric" maxlength="3" :aria-invalid="ageMessage(profile.age) !== ''" @input="writeField('age', ($event.target as HTMLInputElement).value)" />
                    <span v-if="!locked('age') && ageMessage(profile.age) !== ''" class="mt-1 block text-sm text-red-700" role="alert">{{ ageMessage(profile.age) }}</span>
                </label>
                <label class="block text-sm font-medium text-slate-700 sm:col-span-2">
                    Alamat
                    <input :class="inputClass" :value="display('address')" :disabled="locked('address')" maxlength="255" @input="writeField('address', ($event.target as HTMLInputElement).value)" />
                </label>
                <label class="block text-sm font-medium text-slate-700">
                    RT
                    <input :class="inputClass" :value="display('rt')" :disabled="locked('rt')" maxlength="3" @input="writeField('rt', ($event.target as HTMLInputElement).value)" />
                </label>
                <label class="block text-sm font-medium text-slate-700">
                    RW
                    <input :class="inputClass" :value="display('rw')" :disabled="locked('rw')" maxlength="3" @input="writeField('rw', ($event.target as HTMLInputElement).value)" />
                </label>
                <template v-if="!locked('province_code')">
                    <SukCombobox v-model="profile.province_code" :options="catalogs.provinces" label="Provinsi" show-label light />
                    <SukCombobox v-model="profile.regency_code" :options="regencies" label="Kabupaten/Kota" show-label light />
                    <SukCombobox v-model="profile.district_code" :options="districts" label="Kecamatan" show-label light />
                    <SukCombobox v-model="profile.village_code" :options="villages" :label="unitKind === 'kelurahan' ? 'Kelurahan' : 'Desa'" show-label light />
                </template>
                <template v-else>
                    <label class="block text-sm font-medium text-slate-700">
                        Provinsi
                        <input :class="inputClass" :value="masked.province_code" disabled />
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Kabupaten
                        <input :class="inputClass" :value="masked.regency_code" disabled />
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Kecamatan
                        <input :class="inputClass" :value="masked.district_code" disabled />
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Desa
                        <input :class="inputClass" :value="masked.village_code" disabled />
                    </label>
                </template>
                <SukCombobox v-if="services.length > 1" v-model="serviceId" :options="services" label="Layanan yang dinilai" show-label light />
            </div>
        </section>

        <section v-if="questionsOpen" class="mt-6 space-y-4">
            <h2 ref="questionStart" class="text-xl font-semibold text-slate-900" tabindex="-1">Pendapat tentang pelayanan</h2>
            <p class="text-sm leading-6 text-slate-600">
                Sembilan pertanyaan pertama mengikuti contoh kuesioner Lampiran III PermenPANRB Nomor 14 Tahun 2017 pada instrumen SPKP.
                Lima pertanyaan berikutnya adalah pernyataan SPAK yang ditetapkan sebagai pertanyaan resmi.
            </p>
            <SurveyQuestionCard
                v-for="question in questions"
                :key="question.id"
                :question="question"
                :choice-id="flow.answerFor(question.id).choiceId"
                :reason="flow.answerFor(question.id).reason"
                reason-error=""
                :can-continue="false"
                :simulated="false"
                @update:choice-id="flow.selectChoice(question.id, $event)"
                @update:reason="flow.setReason(question.id, $event)"
            />
            <label class="block rounded-2xl border border-slate-200 bg-white p-5 text-sm font-medium text-slate-700">
                Kritik dan saran
                <textarea v-model="comment" :class="inputClass" rows="4" maxlength="1000" />
            </label>
            <button
                class="inline-flex min-h-12 items-center rounded-xl bg-[#405189] px-6 text-base font-medium text-white disabled:opacity-50"
                type="button"
                :disabled="flow.payload.value === null || submitting || receipt !== ''"
                @click="submit"
            >
                {{ submitting ? 'Menyimpan' : 'Kirim survei' }}
            </button>
        </section>
    </main>
    <Dialog :open="thankYouOpen">
        <DialogContent
            class="is-thanks"
            :show-close-button="false"
            @escape-key-down="keepThankYouOpen"
            @interact-outside="keepThankYouOpen"
            @pointer-down-outside="keepThankYouOpen"
        >
            <div class="suk-thanks">
                <CelebrationMark />
                <DialogTitle>Terima kasih!</DialogTitle>
                <DialogDescription>Survei sudah tersimpan. Beranda akan terbuka sebentar lagi.</DialogDescription>
            </div>
        </DialogContent>
    </Dialog>
</template>
