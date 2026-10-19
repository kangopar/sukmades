export function cancelLevelTimer<T extends string>(
    timers: Partial<Record<T, number | undefined>>,
    level: T,
    clear: (id: number) => void,
): void {
    const pending = timers[level];

    if (pending !== undefined) {
        clear(pending);
        timers[level] = undefined;
    }
}

export function scheduleLevelSearch<T extends string>(
    timers: Partial<Record<T, number | undefined>>,
    level: T,
    delay: number,
    run: () => void,
    set: (fn: () => void, ms: number) => number,
    clear: (id: number) => void,
): void {
    cancelLevelTimer(timers, level, clear);
    timers[level] = set(() => {
        timers[level] = undefined;
        run();
    }, delay);
}
