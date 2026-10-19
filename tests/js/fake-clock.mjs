export function createClock(start = 0) {
    let now = start;
    let nextId = 1;
    const timers = [];

    return {
        now: () => now,
        setTimeout(fn, ms) {
            const id = nextId;
            nextId += 1;
            timers.push({ id, at: now + ms, fn });

            return id;
        },
        clearTimeout(id) {
            const index = timers.findIndex((timer) => timer.id === id);

            if (index >= 0) {
                timers.splice(index, 1);
            }
        },
        advance(ms) {
            const target = now + ms;

            for (let guard = 0; guard < 1000; guard += 1) {
                const pending = timers
                    .filter((timer) => timer.at <= target)
                    .sort((left, right) => left.at - right.at || left.id - right.id);

                if (pending.length === 0) {
                    break;
                }

                const next = pending[0];
                now = next.at;
                this.clearTimeout(next.id);
                next.fn();
            }

            now = target;
        },
    };
}

export function fakeRouter() {
    const calls = [];

    return {
        calls,
        listeners: [],
        cancelAllCalls: 0,
        visitCalls: 0,
        on(type) {
            this.listeners.push(type);

            return () => {};
        },
        visit() {
            this.visitCalls += 1;
        },
        cancelAll() {
            this.cancelAllCalls += 1;
        },
        reload(options) {
            const visit = {
                options,
                cancelled: false,
                finish() {
                    options.onFinish?.();
                },
                http(status) {
                    return options.onHttpException?.({ status });
                },
                network() {
                    options.onNetworkError?.();
                },
            };
            calls.push(visit);
            options.onCancelToken?.({
                cancel() {
                    visit.cancelled = true;
                },
            });

            return visit;
        },
    };
}
