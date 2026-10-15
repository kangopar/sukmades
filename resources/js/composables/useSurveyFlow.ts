import { computed, reactive, ref, watch, type ComputedRef } from 'vue';
import {
    instrumentPayload,
    isQuestionComplete,
    validatedCompleteCount,
    visibleQuestions,
    type AnswerPayload,
    type QuestionAnswer,
} from '@/data/surveyFlow';
import type { SurveyQuestion } from '@/data/surveyQuestions';

export function useSurveyFlow(questions: ComputedRef<SurveyQuestion[]>) {
    const answers = reactive<Record<string, QuestionAnswer>>({});
    const announcement = ref('');

    function answerFor(id: string): QuestionAnswer {
        if (!answers[id]) {
            answers[id] = { choiceId: '', reason: '' };
        }

        return answers[id];
    }

    const visible = computed(() =>
        visibleQuestions(questions.value, answers),
    );
    const completedCount = computed(() =>
        validatedCompleteCount(questions.value, answers),
    );
    const total = computed(() => questions.value.length);
    const allComplete = computed(
        () => total.value > 0 && completedCount.value === total.value,
    );
    const payload = computed<AnswerPayload[] | null>(() =>
        instrumentPayload(questions.value, answers),
    );

    watch(
        () => questions.value.map((question) => question.id).join('|'),
        (next, previous) => {
            if (previous && next !== previous) {
                announcement.value =
                    'Kelompok pertanyaan aktif berubah. Jawaban yang masih relevan tetap tersimpan di halaman ini.';
            }
        },
    );

    watch(
        () => `${visible.value.length}:${allComplete.value ? '1' : '0'}`,
        (next, previous) => {
            if (!previous) {
                return;
            }

            const [nextCount, nextDone] = next.split(':');
            const [previousCount, previousDone] = previous.split(':');

            if (nextDone === '1' && previousDone !== '1') {
                announcement.value =
                    'Seluruh pertanyaan lengkap. Kritik dan saran terbuka. Fokus tidak dipindahkan.';

                return;
            }

            if (Number(nextCount) > Number(previousCount)) {
                announcement.value = `Pertanyaan ${nextCount} terbuka. Fokus tidak dipindahkan.`;

                return;
            }

            if (Number(nextCount) < Number(previousCount)) {
                announcement.value =
                    'Bagian berikutnya disembunyikan karena jawaban sebelumnya belum lengkap.';
            }
        },
    );

    function reset(): void {
        for (const key of Object.keys(answers)) {
            delete answers[key];
        }

        announcement.value = '';
    }

    function selectChoice(questionId: string, choiceId: string): void {
        answerFor(questionId).choiceId = choiceId;
    }

    function setReason(questionId: string, reason: string): void {
        answerFor(questionId).reason = reason;
    }

    function complete(question: SurveyQuestion): boolean {
        return isQuestionComplete(question, answers[question.id]);
    }

    return {
        answers,
        announcement,
        visible,
        completedCount,
        total,
        allComplete,
        payload,
        answerFor,
        reset,
        selectChoice,
        setReason,
        complete,
    };
}
