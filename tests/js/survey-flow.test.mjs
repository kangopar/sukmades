import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import test from 'node:test';
import { fileURLToPath } from 'node:url';
import ts from 'typescript';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '../..');

function transpile(relativePath) {
    return ts.transpileModule(
        readFileSync(resolve(root, relativePath), 'utf8'),
        {
            compilerOptions: {
                module: ts.ModuleKind.ESNext,
                target: ts.ScriptTarget.ES2022,
            },
        },
    ).outputText;
}

const questionsUrl = `data:text/javascript,${encodeURIComponent(
    transpile('resources/js/data/surveyQuestions.ts'),
)}`;
const flowSource = readFileSync(
    resolve(root, 'resources/js/data/surveyFlow.ts'),
    'utf8',
).replaceAll(
    "from '@/data/surveyQuestions'",
    `from ${JSON.stringify(questionsUrl)}`,
);
const { surveyQuestions, questionsForFamilies } = await import(questionsUrl);
const flow = await import(
    `data:text/javascript,${encodeURIComponent(
        ts.transpileModule(flowSource, {
            compilerOptions: {
                module: ts.ModuleKind.ESNext,
                target: ts.ScriptTarget.ES2022,
            },
        }).outputText,
    )}`
);

function answer(choiceId, reason = '') {
    return { choiceId, reason };
}

function blankAnswers(questions) {
    return Object.fromEntries(
        questions.map((question) => [question.id, answer('')]),
    );
}

test('skor tidak dibalik dua kali pada pertanyaan arah terbalik', () => {
    const question = surveyQuestions.find((item) => item.id === 'spak-imbalan');
    const often = question.choices.find((choice) => choice.id === 'sangat-sering');
    const never = question.choices.find((choice) => choice.id === 'tidak-pernah');

    assert.equal(flow.normalizedScore(question, often), 1);
    assert.equal(flow.faceFor(question, often), 'sangat-tidak');
    assert.equal(often.score, 4);
    assert.equal(flow.normalizedScore(question, never), 4);
    assert.equal(flow.faceFor(question, never), 'sangat');
    assert.equal(flow.reasonRequired(question, 'sangat-sering'), true);
    assert.equal(flow.reasonRequired(question, 'tidak-pernah'), false);
});

test('alasan kosong atau hanya spasi tidak menyelesaikan pertanyaan', () => {
    const question = surveyQuestions.find((item) => item.id === 'skm-biaya');

    assert.equal(
        flow.isQuestionComplete(question, answer('sangat-tidak-sesuai', '   ')),
        false,
    );
    assert.equal(
        flow.isQuestionComplete(
            question,
            answer('sangat-tidak-sesuai', 'Petugas menyebut tarif lain.'),
        ),
        true,
    );
    assert.equal(flow.isQuestionComplete(question, answer('sesuai', '   ')), true);
});

test('jawaban tersembunyi tidak dihitung dan alasan lain tidak masuk payload', () => {
    const questions = questionsForFamilies({
        skm: true,
        spkp: false,
        spak: true,
    });
    const answers = blankAnswers(questions);
    answers[questions[0].id] = answer('kurang-baik');
    answers['spak-imbalan'] = answer(
        'sangat-sering',
        'Diminta biaya di luar tarif.',
    );

    assert.equal(flow.visibleQuestions(questions, answers).length, 2);
    assert.equal(flow.validatedCompleteCount(questions, answers), 1);
    assert.equal(flow.instrumentPayload(questions, answers), null);

    for (const question of questions) {
        const choice = question.choices.find(
            (item) =>
                flow.normalizedScore(question, item) >
                flow.lowestNormalized(question),
        );
        answers[question.id] = answer(choice.id, 'alasan yang tidak wajib');
    }

    const payload = flow.instrumentPayload(questions, answers);

    assert.equal(payload.length, questions.length);
    assert.equal(
        payload.some((item) => item.reason !== undefined),
        false,
    );
    assert.equal(
        payload.find((item) => item.questionId === 'spak-imbalan').score,
        1,
    );
});

test('nilai terendah menyertakan alasan dan memulihkan jawaban berikutnya', () => {
    const questions = questionsForFamilies({
        skm: true,
        spkp: false,
        spak: false,
    });
    const answers = blankAnswers(questions);
    answers['skm-persyaratan'] = answer(
        'tidak-baik',
        'Syarat tidak diinformasikan.',
    );
    answers['skm-prosedur'] = answer('baik');

    assert.equal(flow.validatedCompleteCount(questions, answers), 2);
    assert.equal(flow.visibleQuestions(questions, answers)[2].id, 'skm-waktu');

    answers['skm-persyaratan'] = answer('tidak-baik', ' ');
    assert.equal(flow.visibleQuestions(questions, answers).length, 1);
    assert.equal(flow.validatedCompleteCount(questions, answers), 0);

    answers['skm-persyaratan'] = answer(
        'tidak-baik',
        'Syarat tidak diinformasikan.',
    );
    assert.equal(flow.visibleQuestions(questions, answers)[1].id, 'skm-prosedur');
    assert.equal(
        flow.instrumentPayload([questions[0]], {
            'skm-persyaratan': answers['skm-persyaratan'],
        })[0].reason,
        'Syarat tidak diinformasikan.',
    );
});

test('lookup lama tidak dipakai dan gangguan bukan tidak ditemukan', () => {
    assert.equal(flow.lookupStillCurrent(1, 2, 'lama', 'baru'), false);
    assert.equal(flow.lookupStillCurrent(3, 3, 'sama', 'sama'), true);
    assert.equal(flow.scenarioSource('timeout'), 'unavailable');
    assert.equal(flow.scenarioSource('database'), 'found_complete');
    assert.equal(flow.scenarioSource('api_partial'), 'found_partial');
    assert.equal(flow.scenarioSource(undefined), 'not_found');
    assert.equal(flow.profileEntryAllowed('unavailable'), false);
    assert.equal(flow.profileEntryAllowed('cooldown'), false);
    assert.equal(flow.profileEntryAllowed('not_found'), true);
});

test('kritik hanya spasi menjadi kosong dan melewati batas ditolak', () => {
    assert.deepEqual(flow.commentForPayload('   '), { ok: true, text: '' });
    assert.equal(flow.commentForPayload('a'.repeat(1001)).ok, false);
    assert.equal(flow.commentForPayload('a'.repeat(1000)).ok, true);
});
