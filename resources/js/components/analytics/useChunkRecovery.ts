import { onMounted, onUnmounted, ref, shallowRef } from 'vue';
import type { Component } from 'vue';
import { systemClock } from './boardClock';
import type { Clock } from './boardClock';

const CHUNK_TIMEOUT_MS = 30_000;

function componentOf(loaded: Component | { default: Component }): Component {
    if (loaded && typeof loaded === 'object' && 'default' in loaded) {
        return loaded.default;
    }

    return loaded;
}

export function useChunkRecovery(
    loader: () => Promise<Component | { default: Component }>,
    options: { timeout?: number; clock?: Clock } = {},
) {
    const clock = options.clock ?? systemClock;
    const timeout = options.timeout ?? CHUNK_TIMEOUT_MS;
    const view = ref<'loading' | 'error' | 'ready'>('loading');
    const component = shallowRef<Component | null>(null);
    let seq = 0;
    let timer: number | undefined;
    let alive = true;

    function clearTimer(): void {
        if (timer !== undefined) {
            clock.clearTimeout(timer);
            timer = undefined;
        }
    }

    function start(): void {
        const id = ++seq;
        view.value = 'loading';
        component.value = null;
        clearTimer();
        timer = clock.setTimeout(() => {
            if (!alive || id !== seq || view.value !== 'loading') {
                return;
            }

            view.value = 'error';
        }, timeout);
        loader().then((loaded) => {
            if (!alive || id !== seq || view.value !== 'loading') {
                return;
            }

            clearTimer();
            component.value = componentOf(loaded);
            view.value = 'ready';
        }).catch(() => {
            if (!alive || id !== seq || view.value !== 'loading') {
                return;
            }

            clearTimer();
            view.value = 'error';
        });
    }

    function retry(): void {
        if (!alive) {
            return;
        }

        start();
    }

    onMounted(start);
    onUnmounted(() => {
        alive = false;
        seq += 1;
        clearTimer();
    });

    return { view, component, retry };
}
