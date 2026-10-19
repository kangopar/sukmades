import assert from 'node:assert/strict';
import test from 'node:test';
import {
    closeBoardCycle,
    contextStillCurrent,
    cycleKey,
    isExpired,
    openBoardCycle,
    peekBoardCycle,
    resetCyclesForTests,
    restartBoardCycle,
} from '../../resources/js/components/analytics/boardDeadline.ts';

test.beforeEach(() => {
    resetCyclesForTests();
});

test('siklus yang sama tidak diperpanjang dan siklus selesai dibuang', () => {
    const key = cycleKey('dasbor', 'filter-a');
    const first = openBoardCycle(key, 1_000, 200_000);
    const again = openBoardCycle(key, 50_000, 200_000);

    assert.equal(again, first);
    assert.equal(isExpired(first, 200_999), false);
    assert.equal(isExpired(first, 201_000), true);
    closeBoardCycle(key);
    assert.equal(peekBoardCycle(), null);
    assert.equal(contextStillCurrent(2, 2, 'filter-b', 'filter-b'), true);
    assert.equal(contextStillCurrent(3, 2, 'filter-b', 'filter-b'), false);
});

test('retry dan konteks lain membuat deadline baru', () => {
    const first = openBoardCycle(cycleKey('dasbor', 'filter-a'), 1_000, 200_000);
    const restarted = restartBoardCycle(cycleKey('dasbor', 'filter-a'), 9_000, 200_000);
    const report = openBoardCycle(cycleKey('laporan', 'filter-a'), 9_000, 200_000);

    assert.equal(restarted, 209_000);
    assert.notEqual(first, restarted);
    assert.equal(report, 209_000);
    assert.equal(peekBoardCycle()?.key, 'laporan|filter-a');
});
