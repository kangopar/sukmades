import assert from 'node:assert/strict';
import test from 'node:test';
import { h, nextTick, reactive } from 'vue';
import { peekBoardCycle, peekDeferredCycle, resetCyclesForTests } from '../../resources/js/components/analytics/boardDeadline.ts';
import { createDeferredBoard } from '../../resources/js/components/analytics/deferredBoard.ts';
import { cancelLevelTimer, scheduleLevelSearch } from '../../resources/js/components/analytics/filterSearch.ts';
import { useBoardWait } from '../../resources/js/components/analytics/useBoardWait.ts';
import { useChunkRecovery } from '../../resources/js/components/analytics/useChunkRecovery.ts';
import { createClock, fakeRouter } from './fake-clock.mjs';
import { clickText, createApp, createRoot, textOf } from './vue-mount.mjs';

const WAIT = 200_000;

test.beforeEach(() => {
    resetCyclesForTests();
});

function mountWait(props, clock, router, board) {
    const box = {};
    const root = createRoot();
    const app = createApp({
        setup() {
            const api = useBoardWait(props, {
                clock,
                router,
                readToken: () => props.token,
                readBoard: () => board,
            });
            box.api = api;

            return () => h('section', [
                api.notice.value ? h('p', { role: 'alert' }, api.notice.value) : null,
                api.showRetry.value ? h('button', { onClick: () => api.retry() }, 'Coba lagi') : null,
            ]);
        },
    });
    app.mount(root);

    return { app, root, box };
}

function mountDeferred(page, clock, router, mode = () => 'dasbor') {
    const box = {};
    const root = createRoot();
    const app = createApp({
        setup() {
            const api = createDeferredBoard({ mode, clock, router, readPage: () => page });
            box.api = api;

            return () => h('section', [
                api.loadError.value ? h('p', { role: 'alert' }, api.loadError.value) : null,
                api.sessionEnded.value ? h('a', 'Masuk kembali') : null,
                api.loadError.value && !api.sessionEnded.value ? h('button', { onClick: () => api.retryLoad() }, 'Coba lagi') : null,
            ]);
        },
    });
    app.mount(root);

    return { app, root, box };
}

function chartComponent() {
    return { setup: () => () => h('p', 'grafik-siap') };
}

function mountChunk(loader, clock) {
    const box = {};
    const root = createRoot();
    const app = createApp({
        setup() {
            const api = useChunkRecovery(loader, { clock, timeout: 1_000 });
            box.api = api;

            return () => {
                const kpi = h('p', { class: 'kpi' }, 'IPKP tetap');

                if (api.view.value === 'ready' && api.component.value) {
                    return h('section', [kpi, h(api.component.value)]);
                }

                if (api.view.value === 'error') {
                    return h('section', [
                        kpi,
                        h('p', { role: 'alert' }, 'Grafik belum dapat dimuat.'),
                        h('button', { onClick: () => api.retry() }, 'Coba lagi'),
                    ]);
                }

                return h('section', [kpi, h('p', 'memuat')]);
            };
        },
    });
    app.mount(root);

    return { app, root, box };
}

async function flush() {
    await Promise.resolve();
    await Promise.resolve();
    await nextTick();
}

test('retry yang menggantung dibatalkan pada deadline dan finish lama tidak menghapus handle baru', async () => {
    const clock = createClock();
    const router = fakeRouter();
    const props = reactive({ state: 'gagal', token: 'filter-a', mode: 'dasbor' });
    const { root } = mountWait(props, clock, router, props);

    clickText(root, 'Coba lagi');
    await nextTick();
    const first = router.calls[0];
    assert.equal(first.options.headers['X-Board-Retry'], '1');
    assert.equal(first.cancelled, false);
    clickText(root, 'Coba lagi');
    await nextTick();
    const second = router.calls[1];
    first.finish();
    assert.equal(second.cancelled, false);
    assert.equal(second.options.onCancelToken !== undefined, true);
    clock.advance(WAIT);
    await nextTick();

    assert.equal(first.cancelled, true);
    assert.equal(second.cancelled, true);
    assert.match(textOf(root), /Penyusunan melewati batas tunggu/);
    assert.equal(router.cancelAllCalls, 0);
    assert.equal(router.visitCalls, 0);
});

test('poll pertama yang tidak pernah selesai dibatalkan pada deadline', async () => {
    const clock = createClock();
    const router = fakeRouter();
    const props = reactive({ state: 'menunggu', token: 'filter-a', mode: 'dasbor' });
    const { root } = mountWait(props, clock, router, props);
    clock.advance(4_000);
    const visit = router.calls.at(-1);
    assert.equal(visit.options.headers?.['X-Board-Retry'], undefined);
    assert.equal(visit.cancelled, false);
    clock.advance(WAIT - 4_000);
    await nextTick();

    assert.equal(visit.cancelled, true);
    assert.match(textOf(root), /Penyusunan melewati batas tunggu/);
    assert.equal(router.cancelAllCalls, 0);
});

test('polling biasa tidak memperpanjang deadline dan remount menunggu memakai sisa waktu', async () => {
    const clock = createClock();
    const router = fakeRouter();
    const props = reactive({ state: 'menunggu', token: 'filter-a', mode: 'dasbor' });
    const firstMount = mountWait(props, clock, router, props);
    const started = peekBoardCycle();
    clock.advance(4_000);
    router.calls.at(-1).finish();
    await nextTick();
    clock.advance(4_000);
    router.calls.at(-1).finish();
    await nextTick();
    assert.equal(peekBoardCycle()?.deadline, started.deadline);

    firstMount.app.unmount();
    const secondMount = mountWait(props, clock, router, props);
    assert.equal(peekBoardCycle()?.deadline, started.deadline);
    assert.equal(peekBoardCycle()?.key, 'dasbor|filter-a');
    secondMount.app.unmount();
});

test('siap lalu filter lain lalu kembali setelah 200 detik mendapat jendela baru', async () => {
    const clock = createClock();
    const router = fakeRouter();
    const props = reactive({ state: 'menunggu', token: 'versi-1', mode: 'dasbor' });
    const { root } = mountWait(props, clock, router, props);
    const first = peekBoardCycle()?.deadline;
    props.state = 'siap';
    await nextTick();
    assert.equal(peekBoardCycle(), null);

    props.state = 'menunggu';
    props.token = 'versi-2';
    await nextTick();
    clock.advance(WAIT);
    await nextTick();
    props.token = 'versi-1';
    await nextTick();
    const again = peekBoardCycle();

    assert.equal(again?.key, 'dasbor|versi-1');
    assert.equal(again?.deadline, clock.now() + WAIT);
    assert.notEqual(again?.deadline, first);
    assert.doesNotMatch(textOf(root), /Penyusunan melewati batas tunggu/);
});

test('dasbor dan laporan tidak berbagi deadline pada filter yang sama', async () => {
    const clock = createClock();
    const router = fakeRouter();
    const props = reactive({ state: 'menunggu', token: 'filter-sama', mode: 'dasbor' });
    const dashboard = mountWait(props, clock, router, props);
    const dashboardDeadline = peekBoardCycle()?.deadline;
    dashboard.app.unmount();
    clock.advance(5_000);
    props.mode = 'laporan';
    const report = mountWait(props, clock, router, props);

    assert.equal(peekBoardCycle()?.key, 'laporan|filter-sama');
    assert.notEqual(peekBoardCycle()?.deadline, dashboardDeadline);
    report.app.unmount();
});

test('loader gagal lalu retry menampilkan grafik dan KPI tetap ada', async () => {
    const clock = createClock();
    let attempt = 0;
    const { root } = mountChunk(() => {
        attempt += 1;

        return attempt === 1 ? Promise.reject(new Error('chunk')) : Promise.resolve(chartComponent());
    }, clock);
    await flush();
    assert.match(textOf(root), /IPKP tetap/);
    assert.match(textOf(root), /Grafik belum dapat dimuat/);
    clickText(root, 'Coba lagi');
    await flush();

    assert.match(textOf(root), /grafik-siap/);
    assert.match(textOf(root), /IPKP tetap/);
    assert.equal(attempt, 2);
});

test('timeout chunk lalu retry menampilkan grafik', async () => {
    const clock = createClock();
    let attempt = 0;
    const { root } = mountChunk(() => {
        attempt += 1;

        return attempt === 1 ? new Promise(() => {}) : Promise.resolve(chartComponent());
    }, clock);
    await flush();
    clock.advance(1_000);
    await nextTick();
    assert.match(textOf(root), /Grafik belum dapat dimuat/);
    assert.match(textOf(root), /IPKP tetap/);
    clickText(root, 'Coba lagi');
    await flush();

    assert.match(textOf(root), /grafik-siap/);
    assert.equal(attempt, 2);
});

test('pindah halaman sebelum retry tidak memanggil instance lama', async () => {
    const clock = createClock();
    let calls = 0;
    const first = mountChunk(() => {
        calls += 1;

        return new Promise(() => {});
    }, clock);
    await flush();
    first.app.unmount();
    first.box.api.retry();
    const second = mountChunk(() => Promise.resolve(chartComponent()), clock);
    await flush();

    assert.equal(calls, 1);
    assert.notEqual(first.box.api.view.value, 'ready');
    assert.match(textOf(second.root), /grafik-siap/);
    assert.doesNotMatch(textOf(first.root), /grafik-siap/);
});

test('request awal yang menggantung dibatalkan tanpa menyentuh navigasi', async () => {
    const clock = createClock();
    const router = fakeRouter();
    const page = reactive({ filter_token: 'filter-a', papan: undefined });
    const { root } = mountDeferred(page, clock, router);
    const visit = router.calls[0];
    assert.equal(visit.options.only.join(','), 'papan');
    assert.equal(visit.options.headers?.['X-Board-Retry'], undefined);
    clock.advance(WAIT);
    await nextTick();

    assert.equal(visit.cancelled, true);
    assert.match(textOf(root), /Penyusunan melewati batas tunggu/);
    assert.equal(router.listeners.length, 0);
    assert.equal(router.cancelAllCalls, 0);
    assert.equal(router.visitCalls, 0);
});

test('retryLoad yang menggantung punya deadline sendiri dan finish lama tidak menghapus handle baru', async () => {
    const clock = createClock();
    const router = fakeRouter();
    const page = reactive({ filter_token: 'filter-a', papan: undefined });
    const { root, box } = mountDeferred(page, clock, router);
    router.calls[0].network();
    await nextTick();
    clickText(root, 'Coba lagi');
    const retry = router.calls[1];
    router.calls[0].finish();
    assert.equal(retry.options.headers['X-Board-Retry'], '1');
    assert.equal(retry.cancelled, false);
    clock.advance(WAIT);
    await nextTick();

    assert.equal(retry.cancelled, true);
    assert.match(box.api.loadError.value, /batas tunggu/);
});

test('401, 403, dan 419 hanya menandai request papan itu', async () => {
    for (const status of [401, 419, 403]) {
        resetCyclesForTests();
        const clock = createClock();
        const router = fakeRouter();
        const page = reactive({ filter_token: 'filter-a', papan: undefined });
        const { box } = mountDeferred(page, clock, router);
        router.calls[0].http(status);
        await nextTick();

        if (status === 403) {
            assert.equal(box.api.sessionEnded.value, false);
            assert.match(box.api.loadError.value, /Izin untuk angka ini sudah berubah/);
        } else {
            assert.equal(box.api.sessionEnded.value, true);
            assert.match(box.api.loadError.value, /Sesi berakhir/);
        }

        assert.equal(router.listeners.length, 0);
    }
});

test('jaringan putus lalu pulih, dan respons lama tidak masuk ke filter baru', async () => {
    const clock = createClock();
    const router = fakeRouter();
    const page = reactive({ filter_token: 'filter-a', papan: undefined });
    const { box } = mountDeferred(page, clock, router);
    const first = router.calls[0];
    first.network();
    await nextTick();
    assert.match(box.api.loadError.value, /Koneksi terputus/);
    box.api.retryLoad();
    page.papan = { state: 'siap' };
    await nextTick();
    assert.equal(box.api.loadError.value, '');
    assert.equal(peekDeferredCycle(), null);

    page.papan = undefined;
    page.filter_token = 'filter-b';
    await nextTick();
    const late = router.calls.at(-1);
    page.filter_token = 'filter-c';
    await nextTick();
    late.http(500);
    await nextTick();
    assert.equal(box.api.loadError.value, '');
    assert.equal(router.cancelAllCalls, 0);
});

test('timer pencarian anak tidak mengisi opsi setelah parent berubah', () => {
    const clock = createClock();
    const timers = {};
    let filled = null;
    scheduleLevelSearch(timers, 'unit', 300, () => {
        filled = 'lama';
    }, (fn, ms) => clock.setTimeout(fn, ms), (id) => clock.clearTimeout(id));
    cancelLevelTimer(timers, 'unit', (id) => clock.clearTimeout(id));
    clock.advance(300);
    assert.equal(filled, null);
    scheduleLevelSearch(timers, 'unit', 300, () => {
        filled = 'baru';
    }, (fn, ms) => clock.setTimeout(fn, ms), (id) => clock.clearTimeout(id));
    clock.advance(300);
    assert.equal(filled, 'baru');
});
