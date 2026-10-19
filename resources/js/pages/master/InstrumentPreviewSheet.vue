<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

type Option = {
    label: string;
    readable_label: string;
    icon_key: string;
    score: string | null;
    not_applicable: boolean;
};
type Question = { element: string; prompt: string; options: Option[] };

const props = defineProps<{
    preview: {
        family: string;
        number: number;
        reason_required: boolean;
        reason_max_length: number;
        questions: Question[];
    };
    versionId: string;
}>();

const selected = ref<Record<number, number>>({});
const reasons = ref<Record<number, string>>({});

function lowest(question: Question): number | null {
    const scores = question.options
        .filter((option) => !option.not_applicable && option.score !== null)
        .map((option) => Number(option.score));

    return scores.length === 0 ? null : Math.min(...scores);
}

function needsReason(index: number, question: Question): boolean {
    const choice = question.options[selected.value[index] ?? -1];

    if (!props.preview.reason_required || !choice || choice.not_applicable || choice.score === null) {
        return false;
    }

    return Number(choice.score) === lowest(question);
}

const missingReason = computed(() =>
    props.preview.questions.some((question, index) => needsReason(index, question) && (reasons.value[index] ?? '').trim() === ''),
);
</script>

<template>
    <Head :title="`Pratinjau ${preview.family}`" />
    <Link :href="`/admin/instrumen/${versionId}`" class="adm-back"><i class="ri-arrow-left-line" aria-hidden="true" /> Kembali</Link>
    <h1>Pratinjau {{ preview.family }} versi {{ preview.number }}</h1>
    <p>Ini pratinjau isian, bukan pengiriman survei. Jawaban tidak disimpan.</p>
    <p v-if="preview.questions.length === 0">Versi ini belum memiliki pertanyaan.</p>
    <article v-for="(question, index) in preview.questions" :key="`${question.element}-${index}`">
        <h2>{{ question.element }}</h2>
        <p>{{ question.prompt === '' ? 'Pertanyaan belum diisi.' : question.prompt }}</p>
        <fieldset>
            <legend>Pilihan</legend>
            <label v-for="(option, optionIndex) in question.options" :key="optionIndex" class="suk-choice">
                <input
                    v-model="selected[index]"
                    type="radio"
                    :name="`pertanyaan-${index}`"
                    :value="optionIndex"
                />
                <i :class="option.icon_key" :aria-label="option.readable_label" />
                <span>{{ option.readable_label }}</span>
                <span v-if="option.not_applicable">Tidak masuk penyebut dan bukan skor nol.</span>
                <span v-else>Skor {{ option.score }}</span>
            </label>
        </fieldset>
        <label v-if="needsReason(index, question)">
            Alasan skor terendah
            <textarea
                v-model="reasons[index]"
                :maxlength="preview.reason_max_length"
                rows="3"
                required
            />
        </label>
    </article>
    <p v-if="missingReason" role="alert">Alasan skor terendah masih kosong.</p>
</template>
