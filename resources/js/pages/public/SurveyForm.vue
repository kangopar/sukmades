<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, reactive, ref, watch } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SurveyQuestionCard from '@/components/survey/SurveyQuestionCard.vue';
import DemoLoad from '@/components/public/DemoLoad.vue';
import { useSurveyFlow } from '@/composables/useSurveyFlow';
import {
    districts,
    districtByCode,
    educationOptions,
    formatDate,
    identityByNik,
    occupationOptions,
    provinces,
    regenciesFor,
    serviceByCode,
    sexOptions,
    statusLabel,
    surveyByToken,
    unitLabel,
    unitPath,
    villages,
    wait,
    type DemoIdentity,
    type FieldSource,
} from '@/data/demo';
import {
    emptyProfile,
    sourceLabel,
    validateProfile,
    type FieldErrors,
    type ProfileInput,
} from '@/data/demoValidation';
import {
    commentForPayload,
    lookupStillCurrent,
    profileEntryAllowed,
    reasonRequired,
    scenarioSource,
    type LookupSource,
} from '@/data/surveyFlow';
import {
    COMMENT_MAX_LENGTH,
    questionsForFamilies,
    type FamilyFlags,
    type InstrumentFamily,
} from '@/data/surveyQuestions';

const props = defineProps<{ token: string }>();
const educationChoices = educationOptions.map((option) => ({
    id: option.value,
    label: option.label,
}));
const occupationChoices = occupationOptions.map((option) => ({
    id: option.value,
    label: option.label,
}));
const sexChoices = sexOptions.map((option) => ({
    id: option.value,
    label: option.label,
}));

const survey = computed(() => surveyByToken(props.token));
const village = computed(() =>
    survey.value
        ? villages.find((item) => item.code === survey.value?.villageCode)
        : undefined,
);
const district = computed(() =>
    village.value ? districtByCode(village.value.districtCode) : undefined,
);
const serviceChoices = computed(() =>
    (survey.value?.serviceCodes ?? [])
        .map((code) => serviceByCode(code))
        .filter((item) => item !== undefined),
);

const selectedService = ref('');
const acknowledged = ref(false);
const nik = ref('');
const sourcePhase = ref<LookupSource>('idle');
const profile = reactive<ProfileInput>(emptyProfile());
const lookedUp = ref<DemoIdentity | null>(null);
const families = reactive<FamilyFlags>({
    skm: true,
    spkp: false,
    spak: false,
});
const activeQuestions = computed(() => questionsForFamilies(families));
const flow = useSurveyFlow(activeQuestions);
const comment = ref('');
const errors = ref<FieldErrors>({});
const submitting = ref(false);
const submitted = ref(false);
const lockedNik = ref('');
const pendingNik = ref('');
const idempotencyKey = ref<string | null>(null);
let lookupGeneration = 0;

const regencyChoices = computed(() => regenciesFor(profile.provinceId));
const domicileDistricts = computed(() => (profile.regencyId ? districts : []));
const domicileVillages = computed(() =>
    villages.filter((item) => item.districtCode === profile.districtId),
);
const domicileLabel = computed(() => {
    const selected = villages.find((item) => item.code === profile.villageId);

    return selected ? unitLabel(selected.kind) : 'Desa atau kelurahan';
});

const profileErrors = computed(() => {
    if (!profileEntryAllowed(sourcePhase.value)) {
        return {};
    }

    return validateProfile({ ...profile, nik: nik.value });
});

const profileReady = computed(
    () => Object.keys(profileErrors.value).length === 0,
);

const questionsOpen = computed(
    () => profileEntryAllowed(sourcePhase.value) && profileReady.value,
);

const lookupSettled = computed(() =>
    ['found_complete', 'found_partial', 'not_found', 'unavailable', 'cooldown'].includes(
        sourcePhase.value,
    ),
);

const sourcedFields = computed(() => {
    const labels: Partial<Record<keyof ProfileInput, string>> = {
        nik: 'NIK',
        fullName: 'Nama',
        phone: 'Telepon',
        education: 'Pendidikan',
        occupation: 'Pekerjaan',
        sex: 'Jenis kelamin',
        age: 'Usia',
        address: 'Alamat',
        rt: 'RT',
        rw: 'RW',
        provinceId: 'Provinsi',
        regencyId: 'Kabupaten/kota',
        districtId: 'Kecamatan',
        villageId: 'Desa atau kelurahan',
    };

    return (Object.keys(labels) as (keyof ProfileInput)[])
        .map((key) => {
            const source = fieldSource(key);

            return source
                ? { key, label: labels[key] ?? key, source }
                : null;
        })
        .filter((item) => item !== null);
});

const steps = computed(() => [
    { label: 'Layanan dan periode', done: selectedService.value !== '' },
    { label: 'Pemberitahuan data', done: acknowledged.value },
    { label: 'NIK', done: lookupSettled.value },
    { label: 'Profil', done: questionsOpen.value },
    {
        label: 'Pertanyaan',
        done: questionsOpen.value && flow.allComplete.value,
    },
    {
        label: 'Kritik dan saran',
        done: questionsOpen.value && flow.allComplete.value,
    },
    { label: 'Kirim', done: submitted.value },
]);

const completedSteps = computed(
    () => steps.value.filter((step) => step.done).length,
);

function sourceText(source: LookupSource): string {
    switch (source) {
        case 'found_complete':
            return 'Ditemukan lengkap pada basis data demo';
        case 'found_partial':
            return 'Ditemukan sebagian pada mock';
        case 'not_found':
            return 'Tidak ditemukan. Profil diisi manual';
        case 'unavailable':
            return 'Sumber data tidak tersedia';
        case 'cooldown':
            return 'Masih dalam jeda 168 jam';
        case 'invalid_nik':
            return 'NIK tidak valid';
        case 'loading':
            return 'Sedang diperiksa';
        default:
            return 'Belum diperiksa';
    }
}

function clearSession(): void {
    Object.assign(profile, emptyProfile());
    lookedUp.value = null;
    flow.reset();
    comment.value = '';
    errors.value = {};
    submitted.value = false;
    submitting.value = false;
    idempotencyKey.value = null;
    lockedNik.value = '';
    pendingNik.value = '';
}

function presentValue(value: string | number | undefined): string | null {
    if (value === undefined || value === '') {
        return null;
    }

    return String(value);
}

function applyIdentity(
    identity: DemoIdentity | undefined,
    source: LookupSource,
    requestedNik: string,
): void {
    Object.assign(profile, emptyProfile());
    profile.nik = requestedNik;
    lookedUp.value = null;

    if (
        !identity ||
        source === 'not_found' ||
        source === 'unavailable' ||
        source === 'cooldown'
    ) {
        return;
    }

    const fields: (keyof ProfileInput)[] = [
        'fullName',
        'phone',
        'education',
        'occupation',
        'sex',
        'age',
        'address',
        'rt',
        'rw',
        'provinceId',
        'regencyId',
        'districtId',
        'villageId',
    ];

    for (const field of fields) {
        const value = presentValue(identity[field as keyof DemoIdentity] as
            | string
            | number
            | undefined);

        if (value !== null) {
            profile[field] = value;
        }
    }

    lookedUp.value = identity;
}

function fieldSource(field: keyof ProfileInput): FieldSource | null {
    if (!profileEntryAllowed(sourcePhase.value)) {
        return null;
    }

    const identity = lookedUp.value;
    const current = profile[field];
    const raw = identity ? identity[field as keyof DemoIdentity] : undefined;
    const original =
        raw === undefined || typeof raw === 'object' ? '' : String(raw);

    if (
        identity &&
        original !== '' &&
        original === current &&
        sourcePhase.value === 'found_complete'
    ) {
        return 'database';
    }

    if (
        identity &&
        original !== '' &&
        original === current &&
        sourcePhase.value === 'found_partial'
    ) {
        return 'smartkampung_mock';
    }

    if (field === 'nik' && identity && identity.nik === current) {
        return sourcePhase.value === 'found_complete'
            ? 'database'
            : 'smartkampung_mock';
    }

    if (current.trim() !== '') {
        return 'manual';
    }

    return null;
}

function reasonError(questionId: string): string {
    const question = activeQuestions.value.find((item) => item.id === questionId);
    const answer = flow.answers[questionId];

    if (!question || !answer || !reasonRequired(question, answer.choiceId)) {
        return '';
    }

    if (answer.reason.trim() === '') {
        return 'Alasan wajib diisi dan tidak boleh hanya spasi.';
    }

    if (answer.reason.trim().length > 500) {
        return 'Alasan paling panjang 500 karakter.';
    }

    return '';
}

function focusQuestion(questionId: string): void {
    const root = document.getElementById(`pertanyaan-${questionId}`);
    root?.querySelector<HTMLElement>('[role="radio"]')?.focus();
}

function toggleFamily(family: InstrumentFamily): void {
    families[family] = !families[family];
}

watch(questionsOpen, (open, wasOpen) => {
    if (open && !wasOpen) {
        flow.announcement.value =
            'Pertanyaan pertama terbuka. Fokus tidak dipindahkan.';
    } else if (!open && wasOpen) {
        flow.announcement.value = 'Pertanyaan disembunyikan.';
    }
});

watch(nik, (value) => {
    if (value === lockedNik.value || value === pendingNik.value) {
        return;
    }

    lookupGeneration += 1;
    pendingNik.value = '';
    clearSession();
    sourcePhase.value = 'idle';
});

async function lookup(): Promise<void> {
    const requested = nik.value;

    if (!/^\d{16}$/.test(requested)) {
        errors.value = { nik: 'NIK harus 16 digit.' };
        sourcePhase.value = 'invalid_nik';

        return;
    }

    const requestId = ++lookupGeneration;
    pendingNik.value = requested;
    sourcePhase.value = 'loading';
    errors.value = {};
    submitted.value = false;
    await wait(800);

    if (!lookupStillCurrent(requestId, lookupGeneration, requested, nik.value)) {
        return;
    }

    pendingNik.value = '';

    flow.reset();
    comment.value = '';
    idempotencyKey.value = null;
    submitted.value = false;
    const identity = identityByNik(requested);
    const source = scenarioSource(identity?.scenario);
    sourcePhase.value = source;
    applyIdentity(identity, source, requested);
    lockedNik.value = requested;
}

async function submit(): Promise<void> {
    if (
        !survey.value ||
        survey.value.status !== 'active' ||
        sourcePhase.value === 'cooldown' ||
        sourcePhase.value === 'unavailable' ||
        submitting.value
    ) {
        return;
    }

    if (idempotencyKey.value !== null) {
        submitted.value = true;

        return;
    }

    const next: FieldErrors = {};

    if (selectedService.value === '') {
        next.service = 'Pilih layanan yang dinilai.';
    }

    if (!acknowledged.value) {
        next.notice = 'Baca pemberitahuan data dan centang persetujuan demo.';
    }

    if (!questionsOpen.value || flow.payload.value === null) {
        next.nik = 'Lengkapi profil dan seluruh pertanyaan yang terbuka.';
    }

    const commentResult = commentForPayload(comment.value);

    if (!commentResult.ok) {
        next.comment = commentResult.error;
    }

    Object.assign(next, profileErrors.value);
    errors.value = next;

    if (Object.keys(next).length > 0) {
        return;
    }

    const requestNik = lockedNik.value;
    const key = crypto.randomUUID();
    idempotencyKey.value = key;
    submitting.value = true;
    await wait(400);

    if (lockedNik.value !== requestNik || nik.value !== requestNik) {
        idempotencyKey.value = null;
        submitting.value = false;

        return;
    }

    submitting.value = false;
    submitted.value = true;
}

function statusBody(): string {
    switch (survey.value?.status) {
        case 'not_started':
            return `Survei belum mulai. Penerimaan jawaban dibuka pada ${formatDate(survey.value.startDate)} WIB.`;
        case 'finished':
            return `Survei selesai. Hari terakhir adalah ${formatDate(survey.value.endDate)} WIB, termasuk sehari penuh.`;
        case 'paused':
            return 'Survei dijeda. Jawaban tidak diterima. Tautan ini tetap ada.';
        case 'quota_full':
            return 'Kuota keras responden unik sudah tercapai. Responden baru tidak diterima. Pengiriman ulang setelah jeda 168 jam tetap dapat diterima pada sistem yang sudah berjalan; mock ini hanya menampilkan status kuota.';
        default:
            return '';
    }
}
</script>

<template>
    <Head :title="survey?.name ?? 'Survei'" />
    <DemoLoad>
        <p
            v-if="!survey || !village"
            class="rounded-xl border border-red-700 bg-red-50 p-6 text-red-800"
            role="alert"
        >
            Survei demo tidak ditemukan.
        </p>
        <template v-else>
            <p class="text-sm">
                <Link href="/survei" class="text-[#14532D] underline"
                    >Daftar survei</Link
                >
                /
                <Link :href="unitPath(village)" class="text-[#14532D] underline"
                    >{{ unitLabel(village.kind) }} {{ village.name }}</Link
                >
            </p>
            <p class="mt-3 text-sm font-medium text-[#0F766E]">
                {{ statusLabel(survey.status) }} · DEMO
            </p>
            <h1 class="mt-1 text-3xl font-semibold">{{ survey.name }}</h1>

            <section
                v-if="submitted"
                class="mt-6 rounded-xl border border-[#14532D] bg-white p-6"
                role="status"
            >
                <h2 class="text-2xl font-semibold">Pengiriman demo berhasil</h2>
                <p class="mt-2 text-sm leading-6">
                    Jawaban hanya ditampilkan di halaman ini dan tidak disimpan
                    di server. Identitas tidak masuk tautan, browser storage,
                    atau log. Kunci idempotency hanya ada di memori halaman ini
                    dan hilang jika NIK diubah atau halaman dimuat ulang.
                    Mengirim ulang tampilan ini tidak menambah angka.
                </p>
            </section>

            <section
                v-else-if="survey.status !== 'active'"
                class="mt-6 rounded-xl border border-amber-700 bg-amber-50 p-6"
                role="status"
            >
                <h2 class="text-2xl font-semibold">
                    {{ statusLabel(survey.status) }}
                </h2>
                <p class="mt-2 text-sm leading-6">{{ statusBody() }}</p>
                <p v-if="district" class="mt-2 text-sm">{{ district.name }}</p>
            </section>

            <form
                v-else
                class="mt-6 space-y-6"
                novalidate
                @submit.prevent="submit"
            >
                <ol
                    class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4"
                    aria-label="Kemajuan pengisian"
                >
                    <li
                        v-for="(step, index) in steps"
                        :key="step.label"
                        class="rounded-lg border px-3 py-2 text-sm"
                        :class="
                            step.done
                                ? 'border-[#14532D] bg-white'
                                : 'border-slate-200 bg-white'
                        "
                    >
                        <span class="font-medium"
                            >{{ index + 1 }}. {{ step.label }}</span
                        >
                    </li>
                </ol>
                <p class="text-sm">
                    {{ completedSteps }} dari {{ steps.length }} bagian terisi.
                </p>
                <p v-if="questionsOpen" class="text-sm" aria-live="polite">
                    {{ flow.completedCount.value }} dari {{ flow.total.value }}
                    pertanyaan lengkap.
                </p>
                <p class="sr-only" aria-live="polite">
                    {{ flow.announcement.value }}
                </p>

                <section
                    class="rounded-xl border border-slate-200 bg-white p-5"
                >
                    <h2 class="text-xl font-semibold">Layanan dan periode</h2>
                    <p class="mt-2 text-sm leading-6">
                        Satu pengiriman menilai satu layanan pada
                        {{ unitLabel(village.kind) }} {{ village.name }}.
                        Periode {{ formatDate(survey.startDate) }} sampai
                        {{ formatDate(survey.endDate) }} WIB, termasuk hari
                        terakhir. Target unik {{ survey.uniqueTarget }} bersifat
                        pemantauan dan tidak menutup survei.
                    </p>
                    <fieldset class="mt-4">
                        <legend class="text-sm font-medium">
                            Layanan yang dinilai
                        </legend>
                        <label
                            v-for="service in serviceChoices"
                            :key="service.code"
                            class="mt-2 flex min-h-11 items-center gap-3"
                        >
                            <input
                                v-model="selectedService"
                                type="radio"
                                name="layanan"
                                :value="service.code"
                            />
                            {{ service.name }}
                        </label>
                    </fieldset>
                    <p
                        v-if="errors.service"
                        class="mt-2 text-sm text-red-800"
                        role="alert"
                    >
                        {{ errors.service }}
                    </p>
                </section>

                <section
                    class="rounded-xl border border-slate-200 bg-white p-5"
                >
                    <h2 class="text-xl font-semibold">Pemberitahuan data</h2>
                    <ul class="mt-2 list-disc space-y-2 pl-5 text-sm leading-6">
                        <li>
                            NIK tidak ditulis di alamat halaman, dan identitas
                            demo tidak dikirim ke API produksi.
                        </li>
                        <li>
                            Hasil pencarian menunjukkan sumber data, bukan bukti
                            bahwa Anda pemilik NIK.
                        </li>
                        <li>
                            Domisili pada profil tidak mengubah desa atau
                            kelurahan layanan yang dinilai.
                        </li>
                    </ul>
                    <label class="mt-4 flex min-h-11 items-start gap-3 text-sm">
                        <input
                            v-model="acknowledged"
                            type="checkbox"
                            class="mt-1"
                        />
                        Saya memahami pemberitahuan di atas.
                    </label>
                    <p
                        v-if="errors.notice"
                        class="mt-2 text-sm text-red-800"
                        role="alert"
                    >
                        {{ errors.notice }}
                    </p>
                </section>

                <section
                    class="rounded-xl border border-slate-200 bg-white p-5"
                >
                    <h2 class="text-xl font-semibold">Profil responden</h2>
                    <details class="mt-2 rounded-lg bg-amber-50 p-3 text-sm">
                        <summary class="min-h-11 cursor-pointer font-medium">
                            Petunjuk NIK demo
                        </summary>
                        <ul class="mt-2 space-y-1">
                            <li
                                v-for="item in [
                                    '3200000000000001 basis data',
                                    '3200000000000002 mock API sebagian',
                                    '3200000000000003 tidak ditemukan',
                                    '3200000000000004 waktu habis',
                                    '3200000000000005 jeda 168 jam',
                                ]"
                                :key="item"
                            >
                                {{ item }}
                            </li>
                        </ul>
                    </details>
                    <label class="mt-4 block text-sm font-medium" for="nik"
                        >NIK</label
                    >
                    <input
                        id="nik"
                        v-model="nik"
                        inputmode="numeric"
                        autocomplete="off"
                        maxlength="16"
                        class="mt-1 min-h-11 w-full rounded-md border border-slate-300 px-3"
                        :aria-invalid="Boolean(errors.nik)"
                    />
                    <p
                        v-if="errors.nik"
                        class="mt-2 text-sm text-red-800"
                        role="alert"
                    >
                        {{ errors.nik }}
                    </p>
                    <button
                        type="button"
                        class="mt-3 inline-flex min-h-11 items-center rounded-md bg-[#0F766E] px-4 font-medium text-white"
                        @click="lookup"
                    >
                        {{
                            sourcePhase === 'loading'
                                ? 'Memeriksa...'
                                : 'Periksa NIK'
                        }}
                    </button>
                    <p
                        v-if="sourcePhase === 'loading'"
                        class="mt-2 text-sm"
                        role="status"
                        aria-busy="true"
                    >
                        Sedang memeriksa data demo.
                    </p>
                    <div
                        v-else-if="lookupSettled || sourcePhase === 'invalid_nik'"
                        class="mt-3 space-y-2 text-sm"
                    >
                        <p>Status sumber data: {{ sourceText(sourcePhase) }}.</p>
                        <p v-if="profileEntryAllowed(sourcePhase)">
                            Status profil:
                            {{ profileReady ? 'valid' : 'belum lengkap' }}.
                        </p>
                        <p>Status pembuktian identitas: tidak dibuktikan.</p>
                    </div>
                    <p
                        v-if="sourcePhase === 'unavailable'"
                        class="mt-3 rounded-lg border border-red-700 bg-red-50 p-3 text-sm text-red-800"
                        role="alert"
                    >
                        Pencarian habis waktu atau sumber tidak tersedia. Ini
                        bukan tanda bahwa data tidak ada. Isian manual tidak
                        dibuka.
                    </p>
                    <p
                        v-else-if="sourcePhase === 'cooldown'"
                        class="mt-3 rounded-lg border border-amber-700 bg-amber-50 p-3 text-sm"
                        role="status"
                    >
                        Masih dalam jeda 168 jam sejak pengiriman berhasil
                        terakhir pada konfigurasi ini. Jawaban tidak diterima
                        dan jeda tidak bergeser.
                    </p>
                    <p
                        v-else-if="sourcePhase === 'found_partial'"
                        class="mt-3 text-sm"
                    >
                        Mock hanya mengisi field yang tersedia. Field kosong
                        bukan data API. Lengkapi yang wajib. Isian manual belum
                        terverifikasi.
                    </p>
                    <p
                        v-else-if="sourcePhase === 'not_found'"
                        class="mt-3 text-sm"
                    >
                        Data tidak ditemukan pada mock. Lengkapi profil secara
                        manual. Isian ini belum terverifikasi.
                    </p>
                </section>

                <section
                    v-if="profileEntryAllowed(sourcePhase)"
                    class="rounded-xl border border-slate-200 bg-white p-5"
                >
                    <h3 class="text-lg font-semibold">Kelengkapan profil</h3>
                    <p class="mt-2 text-sm">
                        Pertanyaan dibuka setelah field wajib valid. Telepon,
                        alamat, dan wilayah tetap opsional. Label tetap
                        terlihat.
                    </p>
                    <ul
                        v-if="sourcedFields.length > 0"
                        class="mt-3 space-y-1 text-sm text-slate-600"
                    >
                        <li v-for="field in sourcedFields" :key="field.key">
                            {{ field.label }}: {{ sourceLabel(field.source) }}
                        </li>
                    </ul>
                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-12">
                        <label class="block text-sm font-medium md:col-span-4"
                            >NIK
                            <input
                                v-model="profile.nik"
                                readonly
                                class="mt-1 min-h-11 w-full rounded-md border border-slate-300 bg-slate-50 px-3"
                            />
                            <span
                                v-if="fieldSource('nik')"
                                class="mt-1 block font-normal text-slate-600"
                                >{{ sourceLabel(fieldSource('nik')!) }}</span
                            >
                        </label>
                        <label class="block text-sm font-medium md:col-span-4"
                            >Nama lengkap
                            <input
                                v-model="profile.fullName"
                                class="mt-1 min-h-11 w-full rounded-md border border-slate-300 px-3"
                                :aria-invalid="Boolean(profileErrors.fullName)"
                            />
                            <span
                                v-if="profileErrors.fullName"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.fullName }}</span
                            >
                        </label>
                        <label class="block text-sm font-medium md:col-span-4"
                            >Nomor telepon
                            <input
                                v-model="profile.phone"
                                class="mt-1 min-h-11 w-full rounded-md border border-slate-300 px-3"
                                :aria-invalid="Boolean(profileErrors.phone)"
                            />
                            <span
                                v-if="profileErrors.phone"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.phone }}</span
                            >
                        </label>
                        <div class="block text-sm font-medium md:col-span-3">
                            <span>Pendidikan</span>
                            <SukCombobox
                                class="mt-1"
                                :model-value="profile.education || null"
                                :options="educationChoices"
                                label="Pendidikan"
                                clearable
                                placeholder="Pilih"
                                @update:model-value="
                                    profile.education =
                                        typeof $event === 'string' ? $event : ''
                                "
                            />
                            <span
                                v-if="profileErrors.education"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.education }}</span
                            >
                        </div>
                        <div class="block text-sm font-medium md:col-span-3">
                            <span>Pekerjaan</span>
                            <SukCombobox
                                class="mt-1"
                                :model-value="profile.occupation || null"
                                :options="occupationChoices"
                                label="Pekerjaan"
                                clearable
                                placeholder="Pilih"
                                @update:model-value="
                                    profile.occupation =
                                        typeof $event === 'string' ? $event : ''
                                "
                            />
                            <span
                                v-if="profileErrors.occupation"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.occupation }}</span
                            >
                        </div>
                        <div class="block text-sm font-medium md:col-span-3">
                            <span>Jenis kelamin</span>
                            <SukCombobox
                                class="mt-1"
                                :model-value="profile.sex || null"
                                :options="sexChoices"
                                label="Jenis kelamin"
                                clearable
                                placeholder="Pilih"
                                @update:model-value="
                                    profile.sex =
                                        typeof $event === 'string' ? $event : ''
                                "
                            />
                            <span
                                v-if="profileErrors.sex"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.sex }}</span
                            >
                        </div>
                        <label class="block text-sm font-medium md:col-span-3"
                            >Usia
                            <input
                                v-model="profile.age"
                                inputmode="numeric"
                                class="mt-1 min-h-11 w-full rounded-md border border-slate-300 px-3"
                                :aria-invalid="Boolean(profileErrors.age)"
                            />
                            <span
                                v-if="profileErrors.age"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.age }}</span
                            >
                        </label>
                        <label class="block text-sm font-medium md:col-span-6"
                            >Alamat
                            <input
                                v-model="profile.address"
                                class="mt-1 min-h-11 w-full rounded-md border border-slate-300 px-3"
                            />
                            <span
                                v-if="profileErrors.address"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.address }}</span
                            >
                        </label>
                        <label class="block text-sm font-medium md:col-span-3"
                            >RT
                            <input
                                v-model="profile.rt"
                                class="mt-1 min-h-11 w-full rounded-md border border-slate-300 px-3"
                            />
                            <span
                                v-if="profileErrors.rt"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.rt }}</span
                            >
                        </label>
                        <label class="block text-sm font-medium md:col-span-3"
                            >RW
                            <input
                                v-model="profile.rw"
                                class="mt-1 min-h-11 w-full rounded-md border border-slate-300 px-3"
                            />
                            <span
                                v-if="profileErrors.rw"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.rw }}</span
                            >
                        </label>
                        <div class="block text-sm font-medium md:col-span-3">
                            <span>Provinsi</span>
                            <SukCombobox
                                class="mt-1"
                                :model-value="profile.provinceId || null"
                                :options="
                                    provinces.map((option) => ({
                                        id: option.id,
                                        label: option.name,
                                    }))
                                "
                                label="Provinsi"
                                clearable
                                placeholder="Pilih"
                                @update:model-value="
                                    profile.provinceId =
                                        typeof $event === 'string' ? $event : '';
                                    profile.regencyId = '';
                                    profile.districtId = '';
                                    profile.villageId = '';
                                "
                            />
                        </div>
                        <div class="block text-sm font-medium md:col-span-3">
                            <span>Kabupaten/kota</span>
                            <SukCombobox
                                class="mt-1"
                                :model-value="profile.regencyId || null"
                                :options="
                                    regencyChoices.map((option) => ({
                                        id: option.id,
                                        label: option.name,
                                    }))
                                "
                                label="Kabupaten atau kota"
                                clearable
                                placeholder="Pilih"
                                @update:model-value="
                                    profile.regencyId =
                                        typeof $event === 'string' ? $event : '';
                                    profile.districtId = '';
                                    profile.villageId = '';
                                "
                            />
                            <span
                                v-if="profileErrors.regencyId"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.regencyId }}</span
                            >
                        </div>
                        <div class="block text-sm font-medium md:col-span-3">
                            <span>Kecamatan</span>
                            <SukCombobox
                                class="mt-1"
                                :model-value="profile.districtId || null"
                                :options="
                                    domicileDistricts.map((option) => ({
                                        id: option.code,
                                        label: option.name,
                                    }))
                                "
                                label="Kecamatan"
                                clearable
                                placeholder="Pilih"
                                @update:model-value="
                                    profile.districtId =
                                        typeof $event === 'string' ? $event : '';
                                    profile.villageId = '';
                                "
                            />
                            <span
                                v-if="profileErrors.districtId"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.districtId }}</span
                            >
                        </div>
                        <div class="block text-sm font-medium md:col-span-3">
                            <span>{{ domicileLabel }} domisili</span>
                            <SukCombobox
                                class="mt-1"
                                :model-value="profile.villageId || null"
                                :options="
                                    domicileVillages.map((option) => ({
                                        id: option.code,
                                        label: `${unitLabel(option.kind)} ${option.name}`,
                                    }))
                                "
                                :label="`${domicileLabel} domisili`"
                                clearable
                                placeholder="Pilih"
                                @update:model-value="
                                    profile.villageId =
                                        typeof $event === 'string' ? $event : ''
                                "
                            />
                            <span
                                v-if="profileErrors.villageId"
                                class="mt-1 block font-normal text-red-800"
                                role="alert"
                                >{{ profileErrors.villageId }}</span
                            >
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-slate-600">
                        Pendidikan dan pekerjaan memakai katalog aplikasi, belum
                        dicocokkan ke lampiran kuesioner.
                    </p>
                </section>

                <section v-if="questionsOpen" class="space-y-4">
                    <div
                        class="rounded-xl border border-amber-700 bg-amber-50 p-4 text-sm"
                    >
                        Pertanyaan berstatus draft/simulasi. Teks ini belum
                        dicocokkan ke naskah resmi. Kelompok SPKP dan SPAK hanya
                        contoh dan tidak memakai lampiran SE PANRB.
                    </div>
                    <fieldset>
                        <legend class="text-sm font-medium">
                            Simulasi kelompok instrumen yang aktif
                        </legend>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center rounded-md border px-3 text-sm"
                                :aria-pressed="families.skm"
                                @click="toggleFamily('skm')"
                            >
                                SKM {{ families.skm ? 'aktif' : 'nonaktif' }}
                            </button>
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center rounded-md border px-3 text-sm"
                                :aria-pressed="families.spkp"
                                @click="toggleFamily('spkp')"
                            >
                                SPKP {{ families.spkp ? 'aktif' : 'nonaktif' }}
                            </button>
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center rounded-md border px-3 text-sm"
                                :aria-pressed="families.spak"
                                @click="toggleFamily('spak')"
                            >
                                SPAK {{ families.spak ? 'aktif' : 'nonaktif' }}
                            </button>
                        </div>
                    </fieldset>
                    <p
                        v-if="flow.total.value === 0"
                        class="text-sm"
                        role="status"
                    >
                        Pilih minimal satu kelompok instrumen demo.
                    </p>
                    <SurveyQuestionCard
                        v-for="(question, index) in flow.visible.value"
                        :key="question.id"
                        :question="question"
                        :choice-id="flow.answers[question.id]?.choiceId ?? ''"
                        :reason="flow.answers[question.id]?.reason ?? ''"
                        :reason-error="reasonError(question.id)"
                        :can-continue="
                            flow.complete(question) &&
                            index < flow.visible.value.length - 1
                        "
                        @update:choice-id="flow.selectChoice(question.id, $event)"
                        @update:reason="flow.setReason(question.id, $event)"
                        @continue="
                            focusQuestion(flow.visible.value[index + 1].id)
                        "
                    />
                    <section
                        v-if="flow.allComplete.value"
                        class="rounded-xl border border-slate-200 bg-white p-5"
                    >
                        <h2 class="text-xl font-semibold">Kritik dan saran</h2>
                        <label
                            class="mt-3 block text-sm font-medium"
                            for="saran"
                            >Saran setelah seluruh pertanyaan</label
                        >
                        <textarea
                            id="saran"
                            v-model="comment"
                            rows="4"
                            :maxlength="COMMENT_MAX_LENGTH"
                            class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2"
                            :aria-invalid="Boolean(errors.comment)"
                        />
                        <span class="mt-1 block text-xs text-slate-600">
                            Opsional. {{ comment.trim().length }} /
                            {{ COMMENT_MAX_LENGTH }}
                        </span>
                        <span
                            v-if="errors.comment"
                            class="mt-1 block text-sm text-red-800"
                            role="alert"
                            >{{ errors.comment }}</span
                        >
                    </section>
                    <button
                        v-if="flow.allComplete.value"
                        type="submit"
                        class="inline-flex min-h-11 items-center rounded-md bg-[#14532D] px-5 font-medium text-white disabled:opacity-60"
                        :disabled="submitting"
                    >
                        {{ submitting ? 'Mengirim...' : 'Kirim jawaban demo' }}
                    </button>
                </section>
            </form>
        </template>
    </DemoLoad>
</template>
