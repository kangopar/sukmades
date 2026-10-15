<script setup lang="ts">
import { computed, nextTick, withDefaults } from 'vue';
import {
    faceEmoji,
    faceFor,
    faceName,
    reasonRequired,
} from '@/data/surveyFlow';
import {
    REASON_MAX_LENGTH,
    familyLabel,
    type SurveyQuestion,
} from '@/data/surveyQuestions';

const props = withDefaults(
    defineProps<{
        question: SurveyQuestion;
        choiceId: string;
        reason: string;
        reasonError: string;
        canContinue: boolean;
        simulated?: boolean;
    }>(),
    { simulated: true },
);

const emit = defineEmits<{
    'update:choiceId': [value: string];
    'update:reason': [value: string];
    continue: [];
}>();

const showReason = computed(() =>
    reasonRequired(props.question, props.choiceId),
);

const reasonId = computed(() => `alasan-${props.question.id}`);

const selectedIndex = computed(() => {
    const index = props.question.choices.findIndex(
        (choice) => choice.id === props.choiceId,
    );

    return index >= 0 ? index : 0;
});

function select(choiceId: string): void {
    emit('update:choiceId', choiceId);
}

function onKey(event: KeyboardEvent, index: number): void {
    const choices = props.question.choices;
    let next = index;

    if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
        next = (index + 1) % choices.length;
    } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
        next = (index - 1 + choices.length) % choices.length;
    } else {
        return;
    }

    event.preventDefault();
    select(choices[next].id);
    const group = (event.currentTarget as HTMLElement).parentElement;

    nextTick(() => {
        const radios = group?.querySelectorAll<HTMLElement>('[role="radio"]');
        radios?.[next]?.focus();
    });
}
</script>

<template>
    <article :id="`pertanyaan-${question.id}`" class="suk-question" tabindex="-1">
        <p v-if="props.simulated" class="text-xs font-medium text-[#0F766E]">
            Draft / simulasi · {{ familyLabel(question.family) }}
        </p>
        <p v-else class="text-xs font-medium text-[#0F766E]">
            {{ familyLabel(question.family) }}
        </p>
        <h3 class="mt-1 text-lg font-semibold">
            {{ question.order }}. {{ question.title }}
        </h3>
        <p class="mt-2 text-sm leading-6">{{ question.prompt }}</p>
        <div
            class="suk-face-grid mt-3"
            role="radiogroup"
            :aria-label="question.title"
        >
            <button
                v-for="(choice, index) in question.choices"
                :key="choice.id"
                type="button"
                role="radio"
                class="suk-face"
                :aria-checked="choiceId === choice.id"
                :aria-label="`${choice.label}, ${faceName(faceFor(question, choice))}`"
                :tabindex="index === selectedIndex ? 0 : -1"
                @click="select(choice.id)"
                @keydown="onKey($event, index)"
            >
                <span class="survey-emoji" aria-hidden="true">{{ faceEmoji(faceFor(question, choice)) }}</span>
                <span>{{ choice.label }}</span>
                <span v-if="choiceId === choice.id" class="suk-face-selected">
                    Dipilih
                </span>
            </button>
        </div>
        <div v-if="showReason" class="mt-4">
            <label class="block text-sm font-medium" :for="reasonId">
                Ceritakan alasan Anda memilih penilaian tersebut.
            </label>
            <textarea
                :id="reasonId"
                :value="reason"
                rows="3"
                :maxlength="REASON_MAX_LENGTH"
                class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2"
                :aria-invalid="reasonError !== ''"
                @input="
                    emit(
                        'update:reason',
                        ($event.target as HTMLTextAreaElement).value,
                    )
                "
            />
            <span class="mt-1 block text-xs text-slate-600">
                {{ reason.trim().length }} / {{ REASON_MAX_LENGTH }}
            </span>
            <span
                v-if="reasonError"
                class="mt-1 block text-sm text-red-800"
                role="alert"
            >
                {{ reasonError }}
            </span>
        </div>
        <button
            v-if="canContinue"
            type="button"
            class="mt-4 inline-flex min-h-11 items-center rounded-md border border-[#14532D] px-4 text-sm font-medium"
            @click="emit('continue')"
        >
            Lanjut ke pertanyaan berikutnya
        </button>
    </article>
</template>
