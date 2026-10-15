import { computed, ref, watch, type ComputedRef } from 'vue';
import type { PageSize } from '@/components/table/types';

export function useLocalIndex<T extends { name: string }>(source: () => T[]) {
    const search = ref('');
    const pageSize = ref<PageSize>(15);
    const page = ref(1);
    const filtered: ComputedRef<T[]> = computed(() => {
        const term = search.value.trim().toLowerCase();

        if (term === '') {
            return source();
        }

        if (/^\d{16}$/.test(term) || /^(\+62|0)\d{8,15}$/.test(term)) {
            return [];
        }

        return source().filter((row) => row.name.toLowerCase().includes(term));
    });
    const pageCount = computed(() => Math.max(1, Math.ceil(filtered.value.length / pageSize.value)));
    const safePage = computed(() => Math.min(page.value, pageCount.value));
    const pageRows = computed(() => {
        const start = (safePage.value - 1) * pageSize.value;

        return filtered.value.slice(start, start + pageSize.value);
    });
    const from = computed(() => (filtered.value.length === 0 ? 0 : (safePage.value - 1) * pageSize.value + 1));
    const to = computed(() => Math.min(safePage.value * pageSize.value, filtered.value.length));

    watch([search, pageSize], () => {
        page.value = 1;
    });

    function first(): void {
        page.value = 1;
    }

    function prev(): void {
        page.value = Math.max(1, safePage.value - 1);
    }

    function next(): void {
        page.value = Math.min(pageCount.value, safePage.value + 1);
    }

    function last(): void {
        page.value = pageCount.value;
    }

    return { search, pageSize, pageRows, pageCount, safePage, from, to, total: computed(() => filtered.value.length), first, prev, next, last };
}
