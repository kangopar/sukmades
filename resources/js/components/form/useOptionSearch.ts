import { onUnmounted, ref, type Ref } from 'vue';
import type { FormOption, OptionPage } from '@/components/form/types';

export function useOptionSearch(
    level: 'kecamatan' | 'desa',
    parent: Ref<string | null>,
) {
    const items = ref<FormOption[]>([]);
    const loading = ref(false);
    const error = ref<string | null>(null);
    const nextCursor = ref<string | null>(null);
    let controller: AbortController | null = null;
    let timer: number | undefined;
    let requestId = 0;
    let lastQuery = '';

    async function run(query: string, cursor: string | null): Promise<void> {
        const id = ++requestId;

        controller?.abort();
        controller = new AbortController();
        loading.value = true;
        error.value = null;

        const params = new URLSearchParams({
            level,
            q: query,
            limit: '8',
        });

        if (cursor) {
            params.set('cursor', cursor);
        }

        if (parent.value) {
            params.set('parent', parent.value);
        }

        try {
            const response = await fetch(`/demo/admin/wilayah-opsi?${params}`, {
                signal: controller.signal,
                headers: { Accept: 'application/json' },
            });

            if (id !== requestId) {
                return;
            }

            if (!response.ok) {
                throw new Error('gagal');
            }

            const body = (await response.json()) as OptionPage;

            if (id !== requestId) {
                return;
            }

            items.value = cursor ? [...items.value, ...body.data] : body.data;
            nextCursor.value = body.next_cursor;
        } catch (caught) {
            if (id !== requestId) {
                return;
            }

            if (caught instanceof DOMException && caught.name === 'AbortError') {
                return;
            }

            error.value = 'Pencarian gagal dimuat.';
        } finally {
            if (id === requestId) {
                loading.value = false;
            }
        }
    }

    function search(query: string): void {
        lastQuery = query;
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
            void run(query, null);
        }, 300);
    }

    function retry(): void {
        void run(lastQuery, null);
    }

    function loadMore(): void {
        if (nextCursor.value) {
            void run(lastQuery, nextCursor.value);
        }
    }

    onUnmounted(() => {
        controller?.abort();
        window.clearTimeout(timer);
    });

    return { items, loading, error, nextCursor, search, retry, loadMore };
}
