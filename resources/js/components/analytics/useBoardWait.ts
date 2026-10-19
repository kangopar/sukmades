import { computed, onUnmounted, ref, watch } from 'vue';
import type { Clock } from './boardClock';
import { closeBoardCycle, cycleKey, isExpired, openBoardCycle, restartBoardCycle } from './boardDeadline';
import type { BoardRouter } from './boardReload';

type BoardProps = { state: string; token: string; mode: string };
type BoardShape = { state?: string };

export function useBoardWait(props: BoardProps, deps: {
    clock: Clock;
    router: BoardRouter;
    readToken: () => string;
    readBoard: () => BoardShape | undefined;
}) {
    const notice = ref('');
    const canRetry = ref(false);
    const showRetry = computed(() => props.state === 'gagal' || canRetry.value);
    let pollTimer: number | undefined;
    let deadlineTimer: number | undefined;
    let generation = 0;
    let requestSeq = 0;
    let inflight: { id: number; cancel: () => void } | null = null;
    let alive = true;

    function key(): string {
        return cycleKey(props.mode, props.token);
    }

    function clearPoll(): void {
        if (pollTimer !== undefined) {
            deps.clock.clearTimeout(pollTimer);
            pollTimer = undefined;
        }
    }

    function clearDeadline(): void {
        if (deadlineTimer !== undefined) {
            deps.clock.clearTimeout(deadlineTimer);
            deadlineTimer = undefined;
        }
    }

    function cancelInflight(): void {
        const current = inflight;
        inflight = null;
        current?.cancel();
    }

    function halt(): void {
        generation += 1;
        clearPoll();
        clearDeadline();
        cancelInflight();
    }

    function showDeadline(cycle: string): void {
        if (cycle !== key()) {
            return;
        }

        notice.value = 'Penyusunan melewati batas tunggu. Coba lagi.';
        canRetry.value = true;
        halt();
    }

    function arm(mine: number, cycle: string, deadline: number): boolean {
        clearDeadline();
        const remaining = deadline - deps.clock.now();

        if (remaining <= 0) {
            return false;
        }

        deadlineTimer = deps.clock.setTimeout(() => {
            if (!alive || generation !== mine || deps.readToken() !== props.token) {
                return;
            }

            if (deps.readBoard()?.state === 'siap') {
                closeBoardCycle(cycle);

                return;
            }

            if (isExpired(deadline, deps.clock.now())) {
                showDeadline(cycle);
            }
        }, remaining);

        return true;
    }

    function poll(retry: boolean): void {
        const mine = generation;
        const id = ++requestSeq;
        const seenToken = deps.readToken();
        const cycle = key();

        deps.router.reload({
            only: ['papan'],
            showProgress: false,
            headers: retry ? { 'X-Board-Retry': '1' } : {},
            onCancelToken: (cancelToken) => {
                if (!alive || generation !== mine) {
                    cancelToken.cancel();

                    return;
                }

                inflight = { id, cancel: () => cancelToken.cancel() };
            },
            onHttpException: (response) => {
                if (!alive || generation !== mine || deps.readToken() !== seenToken) {
                    return false;
                }

                const status = Number(response?.status ?? 0);

                if (status === 401 || status === 419) {
                    notice.value = 'Sesi berakhir. Masuk kembali untuk melihat angka.';
                    closeBoardCycle(cycle);
                    halt();

                    return;
                }

                if (status === 403) {
                    notice.value = 'Izin untuk angka ini sudah berubah.';
                    closeBoardCycle(cycle);
                    halt();

                    return false;
                }

                notice.value = 'Angka belum dapat dimuat. Coba lagi.';
                canRetry.value = true;
                closeBoardCycle(cycle);
                halt();

                return false;
            },
            onNetworkError: () => {
                if (!alive || generation !== mine || deps.readToken() !== seenToken) {
                    return;
                }

                notice.value = 'Koneksi terputus saat memuat angka. Coba lagi.';
                canRetry.value = true;
                closeBoardCycle(cycle);
                halt();
            },
            onFinish: () => {
                if (inflight?.id === id) {
                    inflight = null;
                }

                if (!alive || generation !== mine || deps.readToken() !== seenToken) {
                    return;
                }

                const board = deps.readBoard();

                if (board?.state === 'siap') {
                    closeBoardCycle(cycle);
                    clearDeadline();
                    clearPoll();

                    return;
                }

                if (board?.state && board.state !== 'gagal') {
                    schedule();
                }
            },
        });
    }

    function schedule(): void {
        clearPoll();

        if (!alive || props.state === 'siap' || props.state === 'gagal') {
            if (props.state === 'siap') {
                closeBoardCycle(key());
            }

            return;
        }

        const mine = generation;
        const cycle = key();
        const deadline = openBoardCycle(cycle, deps.clock.now());

        if (isExpired(deadline, deps.clock.now()) || !arm(mine, cycle, deadline)) {
            showDeadline(cycle);

            return;
        }

        pollTimer = deps.clock.setTimeout(() => {
            if (!alive || generation !== mine || deps.readToken() !== props.token) {
                return;
            }

            if (isExpired(deadline, deps.clock.now())) {
                showDeadline(cycle);

                return;
            }

            poll(false);
        }, Math.min(4000, Math.max(0, deadline - deps.clock.now())));
    }

    function retry(): void {
        const cycle = key();
        const deadline = restartBoardCycle(cycle, deps.clock.now());
        notice.value = '';
        canRetry.value = false;
        generation += 1;
        clearPoll();
        cancelInflight();
        const mine = generation;

        if (!arm(mine, cycle, deadline)) {
            showDeadline(cycle);

            return;
        }

        poll(true);
    }

    watch(() => [props.state, props.token, props.mode] as const, (value, previous) => {
        if (!previous || value[1] !== previous[1] || value[2] !== previous[2]) {
            notice.value = '';
            canRetry.value = false;
        }

        halt();
        schedule();
    }, { immediate: true });

    onUnmounted(() => {
        alive = false;
        halt();
    });

    return { notice, showRetry, retry };
}
