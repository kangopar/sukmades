import { router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import type { PageSize } from '@/components/table/types';

export function useListQuery(path: string, extra: () => Record<string, string | number> = () => ({})) {
    const page = usePage();
    const params = new URL(page.url, 'http://127.0.0.1').searchParams;
    const search = ref(params.get('q') ?? '');
    const size = Number(params.get('ukuran') ?? '15');
    const pageSize = ref<PageSize>(size === 50 || size === 100 ? size : 15);

    let timer = 0;

    function visit(patch: Record<string, string | number> = {}): void {
        window.clearTimeout(timer);
        go(patch);
    }

    function queue(patch: Record<string, string | number> = {}): void {
        window.clearTimeout(timer);
        timer = window.setTimeout(() => go(patch), 300);
    }

    function go(patch: Record<string, string | number>): void {
        const term = search.value;

        if (/^\d{16}$/.test(term) || /^(\+62|0)\d{8,15}$/.test(term)) {
            return;
        }

        router.get(path, {
            q: term,
            ukuran: pageSize.value,
            ...extra(),
            ...patch,
        }, { preserveState: true, replace: true });
    }

    return { search, pageSize, visit, queue };
}
