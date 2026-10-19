<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukEditor from '@/components/form/SukEditor.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import SukTextarea from '@/components/form/SukTextarea.vue';
import type { FormOption } from '@/components/form/types';
import { pageLoading } from '@/lib/pageLoading';

type Option = {
    position: number;
    label: string;
    icon_key: string;
    normalized_score: string;
    is_not_applicable: boolean;
};
type Question = { id: string; prompt: string; direction: string; options: Option[] };
type Element = { id: string; position: number; label: string; weight: string | null; questions: Question[] };
type Version = {
    id: string;
    number: number;
    family: string;
    name: string;
    status: string;
    status_label: string;
    verification: string;
    source_verification: string;
    source_label: string;
    source_note: string;
    review_note: string | null;
    scoring_policy: string;
    cloned_from_id: string | null;
    lowest_score_requires_reason: boolean;
    reason_max_length: number;
    irrelevant_policy: string;
    weight: string | null;
    elements: Element[];
};
type Snapshot = {
    id: string;
    number: number;
    status: string;
    elements: { label: string; weight: string | null; questions: { prompt: string; options: { label: string; not_applicable: boolean }[] }[] }[];
};

const props = defineProps<{
    version: Version;
    peers: FormOption[];
    comparison: { left: Snapshot; right: Snapshot } | null;
    emotes: FormOption[];
    canEdit: boolean;
    canCreate: boolean;
    canReview: boolean;
    canActivate: boolean;
    canArchive: boolean;
    canDelete: boolean;
}>();

const directions: FormOption[] = [
    { id: 'higher_is_better', label: 'Semakin tinggi semakin baik' },
    { id: 'lower_is_better', label: 'Semakin rendah semakin baik' },
];
const elements = ref(props.version.elements.map((element) => ({
    id: Number(element.id),
    label: element.label,
    weight: element.weight ?? '',
})));
const selectedQuestion = ref(props.version.elements[0]?.questions[0]?.id ?? '');
const peer = ref('');
const questionForm = useForm({
    prompt: '',
    direction: 'higher_is_better',
    options: [] as { label: string; icon_key: string; normalized_score: string; is_not_applicable: boolean }[],
});
const page = usePage();
const policyForm = useForm({
    lowest_score_requires_reason: props.version.lowest_score_requires_reason,
    reason_max_length: String(props.version.reason_max_length),
});
const reviewForm = useForm({
    decision: 'revision',
    review_note: '',
});

const questions = computed(() => props.version.elements.flatMap((element) => element.questions.map((question) => ({
    ...question,
    element: element.label,
}))));
const current = computed(() => questions.value.find((question) => question.id === selectedQuestion.value) ?? null);

function loadQuestion(question: Question | null): void {
    questionForm.prompt = question?.prompt ?? '';
    questionForm.direction = question?.direction ?? 'higher_is_better';
    questionForm.options = (question?.options ?? []).map((option) => ({
        label: option.label,
        icon_key: option.icon_key,
        normalized_score: option.normalized_score,
        is_not_applicable: option.is_not_applicable,
    }));
    questionForm.clearErrors();
}

watch(() => props.version.id, () => {
    elements.value = props.version.elements.map((element) => ({
        id: Number(element.id),
        label: element.label,
        weight: element.weight ?? '',
    }));
    selectedQuestion.value = props.version.elements[0]?.questions[0]?.id ?? '';
    policyForm.lowest_score_requires_reason = props.version.lowest_score_requires_reason;
    policyForm.reason_max_length = String(props.version.reason_max_length);
    loadQuestion(questions.value[0] ?? null);
}, { immediate: true });

watch(selectedQuestion, () => loadQuestion(current.value));

function move(index: number, delta: number): void {
    const next = index + delta;

    if (next < 0 || next >= elements.value.length) {
        return;
    }

    const copy = [...elements.value];
    const [row] = copy.splice(index, 1);
    copy.splice(next, 0, row);
    elements.value = copy;
}

function saveElements(): void {
    router.post(`/admin/instrumen/${props.version.id}/unsur`, {
        elements: elements.value.map((element) => ({
            id: element.id,
            label: element.label,
            weight: element.weight === '' ? null : element.weight,
        })),
    });
}

function saveQuestion(): void {
    if (current.value === null) {
        return;
    }

    questionForm.put(`/admin/pertanyaan-instrumen/${current.value.id}`);
}
</script>

<template>
    <Head :title="`${version.family} versi ${version.number}`" />
    <Link href="/admin/instrumen" class="adm-back"><i class="ri-arrow-left-line" aria-hidden="true" /> Kembali</Link>
    <h1>{{ version.family }} versi {{ version.number }}</h1>
    <p>{{ version.name }}. {{ version.source_note }}</p>
    <p v-if="page.props.errors.status || page.props.errors.elements || page.props.errors.prompt" class="adm-alert" role="alert">
        {{ page.props.errors.status || page.props.errors.elements || page.props.errors.prompt }}
    </p>
    <p>
        Status {{ version.status_label }}. Verifikasi keluarga {{ version.verification }}.
        Sumber versi {{ version.source_label }}. Kebijakan skor {{ version.scoring_policy }}.
    </p>
    <p v-if="version.cloned_from_id">Revisi disalin dari versi {{ version.cloned_from_id }}.</p>
    <p v-if="version.review_note">Catatan tinjauan: {{ version.review_note }}</p>
    <p v-if="version.elements.length === 0">Versi ini belum memiliki unsur.</p>
    <div class="suk-inline">
        <Link class="adm-btn-soft" :href="`/admin/instrumen/${version.id}/pratinjau`">Pratinjau</Link>
        <button v-if="canCreate" class="adm-btn-soft" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/instrumen/${version.id}/klon`)">Buat revisi</button>
        <button v-if="canEdit" class="adm-btn-soft" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/instrumen/${version.id}/ajukan`)">Ajukan tinjauan</button>
        <button v-if="canActivate" class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/instrumen/${version.id}/aktifkan`)">Aktifkan</button>
        <button v-if="canArchive" class="adm-btn-soft" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/instrumen/${version.id}/arsip`)">Arsipkan</button>
        <button v-if="canDelete" class="adm-btn-soft" type="button" :disabled="pageLoading.mutating" @click="router.delete(`/admin/instrumen/${version.id}`)">Hapus draf</button>
    </div>

    <section v-if="canEdit">
        <h2>Unsur, bobot, dan urutan</h2>
        <p v-if="elements.length === 0">Belum ada unsur yang dapat diubah.</p>
        <div v-for="(element, index) in elements" :key="element.id" class="suk-form">
            <SukField :label="`Unsur ${index + 1}`" :field-id="`unsur-${element.id}`" required>
                <SukInput :id="`unsur-${element.id}`" v-model="element.label" :maxlength="150" />
            </SukField>
            <SukField label="Bobot" :field-id="`bobot-${element.id}`" hint="Kosongkan bila belum ditetapkan. Jumlah harus 1 saat diaktifkan.">
                <SukInput :id="`bobot-${element.id}`" v-model="element.weight" />
            </SukField>
            <button class="adm-btn-soft" type="button" :disabled="index === 0" @click="move(index, -1)">Naik</button>
            <button class="adm-btn-soft" type="button" :disabled="index === elements.length - 1" @click="move(index, 1)">Turun</button>
        </div>
        <button class="adm-btn" type="button" :disabled="pageLoading.mutating || elements.length === 0" @click="saveElements">Simpan unsur</button>
        <button class="adm-btn-soft" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/instrumen/${version.id}/unsur-baru`)">Tambah unsur</button>
    </section>

    <section>
        <h2>Pertanyaan</h2>
        <article v-for="element in version.elements" :key="element.id">
            <h3>{{ element.label }} <span v-if="element.weight">· bobot {{ element.weight }}</span></h3>
            <section v-for="question in element.questions" :key="question.id">
                <p>{{ question.prompt === '' ? 'Pertanyaan belum diisi.' : question.prompt }}</p>
                <p>Arah skor: {{ question.direction === 'higher_is_better' ? 'Semakin tinggi semakin baik' : 'Semakin rendah semakin baik' }}</p>
                <ol>
                    <li v-for="option in question.options" :key="option.position">
                        <i :class="option.icon_key" :aria-label="option.label" />
                        {{ option.label }}
                        <template v-if="option.is_not_applicable"> · tidak masuk penyebut</template>
                        <template v-else> · skor {{ option.normalized_score }}</template>
                    </li>
                </ol>
                <button v-if="canEdit" class="adm-btn-soft" type="button" @click="selectedQuestion = question.id">Ubah pertanyaan ini</button>
                <button
                    v-if="canEdit"
                    class="adm-btn-soft"
                    type="button"
                    :disabled="pageLoading.mutating"
                    @click="router.post(`/admin/unsur-instrumen/${element.id}/pertanyaan`)"
                >
                    Tambah pertanyaan pada unsur
                </button>
            </section>
        </article>
        <form v-if="canEdit && current" class="suk-form" @submit.prevent="saveQuestion">
            <h2>Ubah pertanyaan</h2>
            <SukField label="Pertanyaan" field-id="prompt" required :error="questionForm.errors.prompt">
                <SukTextarea id="prompt" v-model="questionForm.prompt" :maxlength="1000" :invalid="Boolean(questionForm.errors.prompt)" />
            </SukField>
            <SukField label="Arah skor" field-id="arah" :error="questionForm.errors.direction" hint="Arah selain semakin tinggi semakin baik belum dapat diaktifkan.">
                <SukCombobox v-model="questionForm.direction" :options="directions" label="Arah skor" />
            </SukField>
            <p v-if="questionForm.errors.options" role="alert">{{ questionForm.errors.options }}</p>
            <div v-for="(option, index) in questionForm.options" :key="index" class="suk-form">
                <SukField :label="`Label pilihan ${index + 1}`" :field-id="`opsi-${index}`" required>
                    <SukInput :id="`opsi-${index}`" v-model="option.label" :maxlength="150" />
                </SukField>
                <SukField label="Emote" :field-id="`emote-${index}`">
                    <SukCombobox v-model="option.icon_key" :options="emotes" label="Emote" />
                </SukField>
                <SukField label="Skor" :field-id="`skor-${index}`">
                    <SukInput :id="`skor-${index}`" v-model="option.normalized_score" :disabled="option.is_not_applicable" />
                </SukField>
                <label>
                    <input v-model="option.is_not_applicable" type="checkbox" />
                    Tidak relevan, tidak masuk penyebut
                </label>
            </div>
            <button
                class="adm-btn-soft"
                type="button"
                @click="questionForm.options.push({ label: '', icon_key: 'ri-emotion-line', normalized_score: '1', is_not_applicable: false })"
            >
                Tambah pilihan
            </button>
            <button class="adm-btn" type="submit" :disabled="questionForm.processing || pageLoading.mutating">Simpan pertanyaan</button>
        </form>
        <p v-else-if="!canEdit">Versi ini tidak dapat diubah dari halaman ini. Buat revisi bila masih perlu perubahan.</p>
    </section>

    <form v-if="canEdit" class="suk-form" @submit.prevent="policyForm.post(`/admin/instrumen/${version.id}/kebijakan`)">
        <h2>Kebijakan alasan</h2>
        <label>
            <input v-model="policyForm.lowest_score_requires_reason" type="checkbox" />
            Skor terendah mewajibkan alasan
        </label>
        <SukField label="Panjang alasan" field-id="panjang-alasan" :error="policyForm.errors.reason_max_length">
            <SukInput id="panjang-alasan" v-model="policyForm.reason_max_length" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="policyForm.processing || pageLoading.mutating">Simpan kebijakan</button>
    </form>

    <form v-if="canReview" class="suk-form" @submit.prevent="reviewForm.post(`/admin/instrumen/${version.id}/tinjau`)">
        <h2>Tinjauan</h2>
        <p>Menyetujui tidak menandai sumber regulator sebagai sudah dicocokkan.</p>
        <SukField label="Keputusan" field-id="keputusan">
            <SukCombobox
                v-model="reviewForm.decision"
                :options="[{ id: 'approved', label: 'Setujui' }, { id: 'revision', label: 'Perlu revisi' }]"
                label="Keputusan"
            />
        </SukField>
        <SukField label="Catatan" field-id="catatan" :error="reviewForm.errors.review_note">
            <SukEditor v-model="reviewForm.review_note" placeholder="Catatan tinjauan. Wajib bila perlu revisi." />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="reviewForm.processing || pageLoading.mutating">Simpan tinjauan</button>
    </form>

    <section>
        <h2>Bandingkan</h2>
        <SukField v-if="peers.length > 0" label="Versi pembanding" field-id="pembanding">
            <SukCombobox v-model="peer" :options="peers" label="Versi pembanding" />
        </SukField>
        <p v-else>Tidak ada versi lain pada keluarga ini.</p>
        <button
            v-if="peer"
            class="adm-btn-soft"
            type="button"
            @click="router.get(`/admin/instrumen/${version.id}`, { banding: peer }, { preserveState: true })"
        >
            Tampilkan perbandingan
        </button>
        <div v-if="comparison" class="suk-inline">
            <article>
                <h3>Versi {{ comparison.left.number }}</h3>
                <p v-for="element in comparison.left.elements" :key="element.label">{{ element.label }} · {{ element.questions.map((item) => item.prompt).join(' / ') }}</p>
            </article>
            <article>
                <h3>Versi {{ comparison.right.number }}</h3>
                <p v-for="element in comparison.right.elements" :key="element.label">{{ element.label }} · {{ element.questions.map((item) => item.prompt).join(' / ') }}</p>
            </article>
        </div>
    </section>
</template>
