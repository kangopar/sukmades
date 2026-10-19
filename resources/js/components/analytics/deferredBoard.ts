import { onUnmounted, ref, watch } from 'vue';
import type { Clock } from './boardClock';
import { closeDeferredCycle, cycleKey, isExpired, openDeferredCycle, restartDeferredCycle } from './boardDeadline';
import type { BoardRouter } from './boardReload';

export type DeferredPage = {
    papan?: unknown;
    filter_token?: string;
};

export function createDeferredBoard(deps: {
    mode: () => string;
    clock: Clock;
    router: BoardRouter;
    readPage: () => DeferredPage;
}) {
    const loadError = ref('');
    const sessionEnded = ref(false);
    let requestId = 0;
    let deadlineTimer: number | undefined;
    let handle: { id: number; cancel: () => void } | null = null;
    let alive = true;

    function pageKey(): string {
        return cycleKey(deps.mode(), String(deps.readPage().filter_token ?? ''));
    }

    function clearTimer(): void {
        if (deadlineTimer !== undefined) {
            deps.clock.clearTimeout(deadlineTimer);
            deadlineTimer = undefined;
        }
    }

    function cancelHandle(id?: number): void {
        if (handle && (id === undefined || handle.id === id)) {
            const current = handle;
            handle = null;
            current.cancel();
        }
    }

    function arm(id: number, key: string, deadline: number): boolean {
        clearTimer();
        const remaining = deadline - deps.clock.now();

        if (remaining <= 0) {
            return false;
        }

        deadlineTimer = deps.clock.setTimeout(() => {
            if (!alive || id !== requestId || deps.readPage().papan) {
                return;
            }

            if (!isExpired(deadline, deps.clock.now())) {
                return;
            }

            loadError.value = 'Penyusunan melewati batas tunggu. Coba lagi.';
            sessionEnded.value = false;
            cancelHandle(id);
        }, remaining);

        return true;
    }

    function begin(retry: boolean): void {
        if (!alive || deps.readPage().papan) {
            return;
        }

        const key = pageKey();
        const id = ++requestId;
        const deadline = retry
            ? restartDeferredCycle(key, deps.clock.now())
            : openDeferredCycle(key, deps.clock.now());
        loadError.value = '';
        sessionEnded.value = false;
        cancelHandle();

        if (!arm(id, key, deadline)) {
            loadError.value = 'Penyusunan melewati batas tunggu. Coba lagi.';

            return;
        }

        const seenKey = key;
        deps.router.reload({
            only: ['papan'],
            showProgress: false,
            headers: retry ? { 'X-Board-Retry': '1' } : {},
            onCancelToken: (token) => {
                if (!alive || id !== requestId) {
                    token.cancel();

                    return;
                }

                handle = { id, cancel: () => token.cancel() };
            },
            onHttpException: (response) => {
                if (!alive || id !== requestId || pageKey() !== seenKey) {
                    return false;
                }

                const status = Number(response?.status ?? 0);
                sessionEnded.value = status === 401 || status === 419;
                loadError.value = sessionEnded.value
                    ? 'Sesi berakhir. Masuk kembali untuk melihat angka.'
                    : status === 403
                        ? 'Izin untuk angka ini sudah berubah.'
                        : 'Angka belum dapat dimuat. Coba lagi.';
                clearTimer();

                return false;
            },
            onNetworkError: () => {
                if (!alive || id !== requestId || pageKey() !== seenKey) {
                    return;
                }

                sessionEnded.value = false;
                loadError.value = 'Koneksi terputus saat memuat angka. Coba lagi.';
                clearTimer();
            },
            onFinish: () => {
                if (handle?.id === id) {
                    handle = null;
                }

                if (!alive || id !== requestId || pageKey() !== seenKey) {
                    return;
                }

                if (deps.readPage().papan) {
                    closeDeferredCycle(seenKey);
                    clearTimer();
                    loadError.value = '';
                    sessionEnded.value = false;
                }
            },
        });
    }

    function retryLoad(): void {
        begin(true);
    }

    watch(() => {
        const page = deps.readPage();

        return `${deps.mode()}|${page.filter_token ?? ''}|${page.papan ? '1' : '0'}`;
    }, () => {
        const page = deps.readPage();
        const key = pageKey();

        if (page.papan) {
            closeDeferredCycle(key);
            clearTimer();
            cancelHandle();
            loadError.value = '';
            sessionEnded.value = false;

            return;
        }

        begin(false);
    }, { immediate: true });

    onUnmounted(() => {
        alive = false;
        clearTimer();
        cancelHandle();
    });

    return { loadError, sessionEnded, retryLoad };
}
