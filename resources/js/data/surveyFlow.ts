import {
    COMMENT_MAX_LENGTH,
    REASON_MAX_LENGTH,
    type FaceTone,
    type SurveyChoice,
    type SurveyQuestion,
} from '@/data/surveyQuestions';

export type QuestionAnswer = {
    choiceId: string;
    reason: string;
};

export type AnswerPayload = {
    questionId: string;
    choiceId: string;
    score: number;
    normalized: number;
    reason?: string;
};

export type LookupSource =
    | 'idle'
    | 'invalid_nik'
    | 'loading'
    | 'found_complete'
    | 'found_partial'
    | 'not_found'
    | 'unavailable'
    | 'cooldown';

const faceByNormalized: Record<number, FaceTone> = {
    1: 'sangat-tidak',
    2: 'kurang',
    3: 'puas',
    4: 'sangat',
};

export function choiceOf(
    question: SurveyQuestion,
    choiceId: string,
): SurveyChoice | undefined {
    return question.choices.find((choice) => choice.id === choiceId);
}

export function normalizedScore(
    question: SurveyQuestion,
    choice: SurveyChoice,
): number {
    if (choice.normalizedScore !== undefined && choice.normalizedScore !== '') {
        return Number(choice.normalizedScore);
    }

    if (question.direction === 'higher_is_better') {
        return choice.score;
    }

    const scores = question.choices.map((item) => item.score);
    const lowest = Math.min(...scores);
    const highest = Math.max(...scores);

    return lowest + highest - choice.score;
}

export function faceFor(
    question: SurveyQuestion,
    choice: SurveyChoice,
): FaceTone {
    return faceByNormalized[normalizedScore(question, choice)] ?? 'kurang';
}

export function lowestNormalized(question: SurveyQuestion): number {
    return Math.min(
        ...question.choices.map((choice) => normalizedScore(question, choice)),
    );
}

export function reasonRequired(
    question: SurveyQuestion,
    choiceId: string,
): boolean {
    const choice = choiceOf(question, choiceId);

    if (!choice) {
        return false;
    }

    return normalizedScore(question, choice) === lowestNormalized(question);
}

export function isQuestionComplete(
    question: SurveyQuestion,
    answer: QuestionAnswer | undefined,
): boolean {
    if (!answer?.choiceId) {
        return false;
    }

    if (!choiceOf(question, answer.choiceId)) {
        return false;
    }

    if (!reasonRequired(question, answer.choiceId)) {
        return true;
    }

    const reason = answer.reason.trim();

    return reason.length > 0 && reason.length <= REASON_MAX_LENGTH;
}

export function firstOpenIndex(
    questions: readonly SurveyQuestion[],
    answers: Readonly<Record<string, QuestionAnswer | undefined>>,
): number {
    for (let index = 0; index < questions.length; index += 1) {
        const question = questions[index];

        if (!isQuestionComplete(question, answers[question.id])) {
            return index;
        }
    }

    return questions.length;
}

export function visibleQuestions(
    questions: readonly SurveyQuestion[],
    answers: Readonly<Record<string, QuestionAnswer | undefined>>,
): SurveyQuestion[] {
    const index = firstOpenIndex(questions, answers);

    return questions.slice(0, Math.min(questions.length, index + 1));
}

/** Hanya pertanyaan yang berurutan dari awal dan lengkap. Jawaban tersembunyi tidak dihitung. */
export function validatedCompleteCount(
    questions: readonly SurveyQuestion[],
    answers: Readonly<Record<string, QuestionAnswer | undefined>>,
): number {
    let count = 0;

    for (const question of questions) {
        if (!isQuestionComplete(question, answers[question.id])) {
            break;
        }

        count += 1;
    }

    return count;
}

export function instrumentPayload(
    questions: readonly SurveyQuestion[],
    answers: Readonly<Record<string, QuestionAnswer | undefined>>,
): AnswerPayload[] | null {
    if (questions.length === 0) {
        return null;
    }

    if (validatedCompleteCount(questions, answers) !== questions.length) {
        return null;
    }

    return questions.map((question) => {
        const answer = answers[question.id];
        const choice = choiceOf(question, answer?.choiceId ?? '');

        if (!answer || !choice) {
            throw new Error('Payload diminta sebelum jawaban lengkap.');
        }

        const item: AnswerPayload = {
            questionId: question.id,
            choiceId: choice.id,
            score: choice.score,
            normalized: normalizedScore(question, choice),
        };

        if (reasonRequired(question, choice.id)) {
            item.reason = answer.reason.trim();
        }

        return item;
    });
}

export function commentForPayload(
    value: string,
): { ok: true; text: string } | { ok: false; error: string } {
    const text = value.trim();

    if (text.length > COMMENT_MAX_LENGTH) {
        return {
            ok: false,
            error: `Kritik dan saran paling panjang ${COMMENT_MAX_LENGTH} karakter.`,
        };
    }

    return { ok: true, text };
}

export function lookupStillCurrent(
    requestId: number,
    currentId: number,
    requestNik: string,
    currentNik: string,
): boolean {
    return requestId === currentId && requestNik === currentNik;
}

export function scenarioSource(
    scenario:
        | 'database'
        | 'api_partial'
        | 'not_found'
        | 'timeout'
        | 'cooldown'
        | undefined,
): Exclude<LookupSource, 'idle' | 'invalid_nik' | 'loading'> {
    switch (scenario) {
        case 'database':
            return 'found_complete';
        case 'api_partial':
            return 'found_partial';
        case 'timeout':
            return 'unavailable';
        case 'cooldown':
            return 'cooldown';
        default:
            return 'not_found';
    }
}

export function profileEntryAllowed(source: LookupSource): boolean {
    return (
        source === 'found_complete' ||
        source === 'found_partial' ||
        source === 'not_found'
    );
}

export function faceName(face: FaceTone): string {
    switch (face) {
        case 'sangat-tidak':
            return 'Wajah sangat tidak puas';
        case 'kurang':
            return 'Wajah kurang puas';
        case 'puas':
            return 'Wajah puas';
        case 'sangat':
            return 'Wajah sangat puas';
    }
}

export function faceEmoji(face: FaceTone): string {
    switch (face) {
        case 'sangat-tidak':
            return '😠';
        case 'kurang':
            return '🙁';
        case 'puas':
            return '🙂';
        case 'sangat':
            return '😄';
    }
}

export function faceIcon(face: FaceTone): string {
    switch (face) {
        case 'sangat-tidak':
            return 'ri-emotion-unhappy-line';
        case 'kurang':
            return 'ri-emotion-sad-line';
        case 'puas':
            return 'ri-emotion-happy-line';
        case 'sangat':
            return 'ri-emotion-laugh-line';
    }
}
