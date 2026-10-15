import { computed, onScopeDispose, ref, watch } from 'vue';
import { compareText, isSensitiveSearch, sliceCursor } from '@/components/table/sortRows';
import type { PageSize } from '@/components/table/types';
import {
    createServiceRows,
    type ServiceIndexRow,
} from '@/components/catalog/table/serviceRows';

export type IndexQuery = {
    q: string;
    district: string;
    sortField: 'name' | 'updatedAt';
    sortDir: 'asc' | 'desc';
    page: number;
    pageSize: PageSize;
};

const columnKey = 'sukmades-table-columns:layanan';
const optionalColumns = ['district', 'village', 'status', 'updatedAt'];

function pageSizeOf(value: string | null): PageSize {
    if (value === '50' || value === '100') {
        return Number(value) as PageSize;
    }

    return 15;
}

function readQuery(): IndexQuery {
    if (typeof window === 'undefined') {
        return {
            q: '',
            district: '',
            sortField: 'name',
            sortDir: 'asc',
            page: 1,
            pageSize: 15,
        };
    }

    const params = new URLSearchParams(window.location.search);
    const sort = params.get('sort') === 'updatedAt' ? 'updatedAt' : 'name';
    const q = params.get('q') ?? '';

    return {
        q: isSensitiveSearch(q) ? '' : q,
        district: params.get('kecamatan') ?? '',
        sortField: sort,
        sortDir: params.get('arah') === 'desc' ? 'desc' : 'asc',
        page: Math.max(1, Number(params.get('halaman')) || 1),
        pageSize: pageSizeOf(params.get('ukuran')),
    };
}

function readColumns(): string[] {
    if (typeof window === 'undefined') {
        return [...optionalColumns];
    }

    const raw = window.sessionStorage.getItem(columnKey);

    if (!raw) {
        return [...optionalColumns];
    }

    try {
        const parsed: unknown = JSON.parse(raw);

        if (!Array.isArray(parsed)) {
            return [...optionalColumns];
        }

        return parsed.filter(
            (id): id is string =>
                typeof id === 'string' && optionalColumns.includes(id),
        );
    } catch {
        return [...optionalColumns];
    }
}

export function useServiceIndex() {
    const rows = ref<ServiceIndexRow[]>(createServiceRows());
    const query = ref<IndexQuery>(readQuery());
    const searchDraft = ref(query.value.q);
    const selected = ref<string[]>([]);
    const visibleColumns = ref<string[]>(readColumns());
    const phase = ref<'ready' | 'loading' | 'error'>('ready');
    const forceEmpty = ref(false);
    const cursor = ref<string | null>(null);
    const cursorSize = ref<PageSize>(15);
    let searchTimer = 0;
    let writing = false;

    const filtered = computed(() => {
        const needle = query.value.q.trim().toLocaleLowerCase('id');
        const list = rows.value.filter((row) => {
            if (
                query.value.district !== '' &&
                row.districtCode !== query.value.district
            ) {
                return false;
            }

            if (needle === '') {
                return true;
            }

            return row.name.toLocaleLowerCase('id').includes(needle);
        });

        return [...list].sort((left, right) =>
            compareText(
                query.value.sortField === 'name' ? left.name : left.updatedAt,
                query.value.sortField === 'name' ? right.name : right.updatedAt,
                left.id,
                right.id,
                query.value.sortDir,
            ),
        );
    });

    const pageCount = computed(() =>
        Math.max(1, Math.ceil(filtered.value.length / query.value.pageSize)),
    );

    const safePage = computed(() =>
        Math.min(query.value.page, pageCount.value),
    );

    const pageRows = computed(() => {
        if (forceEmpty.value) {
            return [];
        }

        const start = (safePage.value - 1) * query.value.pageSize;

        return filtered.value.slice(start, start + query.value.pageSize);
    });

    const cursorPage = computed(() =>
        sliceCursor(filtered.value, cursor.value, cursorSize.value),
    );

    function clearSelection(): void {
        selected.value = [];
    }

    function writeUrl(): void {
        if (typeof window === 'undefined' || writing) {
            return;
        }

        const params = new URLSearchParams();
        const q = query.value.q.trim();

        if (q !== '' && !isSensitiveSearch(q)) {
            params.set('q', q);
        }

        if (query.value.district !== '') {
            params.set('kecamatan', query.value.district);
        }

        if (!(query.value.sortField === 'name' && query.value.sortDir === 'asc')) {
            params.set('sort', query.value.sortField);
            params.set('arah', query.value.sortDir);
        }

        if (safePage.value > 1) {
            params.set('halaman', String(safePage.value));
        }

        if (query.value.pageSize !== 15) {
            params.set('ukuran', String(query.value.pageSize));
        }

        const next = `${window.location.pathname}${params.size ? `?${params}` : ''}`;
        const current = `${window.location.pathname}${window.location.search}`;

        if (next !== current) {
            window.history.pushState({ sukTable: true }, '', next);
        }
    }

    function changeQuery(patch: Partial<IndexQuery>, resetPage: boolean): void {
        query.value = {
            ...query.value,
            ...patch,
            page: resetPage ? 1 : (patch.page ?? query.value.page),
        };
        cursor.value = null;
        clearSelection();
        writeUrl();
    }

    watch(searchDraft, (value) => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(() => {
            if (value !== query.value.q) {
                changeQuery({ q: value }, true);
            }
        }, 300);
    });

    watch(visibleColumns, (ids) => {
        if (typeof window === 'undefined') {
            return;
        }

        window.sessionStorage.setItem(columnKey, JSON.stringify(ids));
    });

    function onPopState(): void {
        writing = true;
        query.value = readQuery();
        searchDraft.value = query.value.q;
        cursor.value = null;
        clearSelection();
        writing = false;
    }

    if (typeof window !== 'undefined') {
        const params = new URLSearchParams(window.location.search);

        if (
            params.has('nik') ||
            params.has('telepon') ||
            params.has('phone') ||
            isSensitiveSearch(params.get('q') ?? '')
        ) {
            params.delete('nik');
            params.delete('telepon');
            params.delete('phone');

            if (isSensitiveSearch(params.get('q') ?? '')) {
                params.delete('q');
            }

            const next = `${window.location.pathname}${params.size ? `?${params}` : ''}`;
            window.history.replaceState(window.history.state, '', next);
        }

        window.addEventListener('popstate', onPopState);
        onScopeDispose(() => window.removeEventListener('popstate', onPopState));
    }

    function toggleSort(field: string): void {
        if (field !== 'name' && field !== 'updatedAt') {
            return;
        }

        const direction =
            query.value.sortField === field && query.value.sortDir === 'asc'
                ? 'desc'
                : 'asc';

        changeQuery({ sortField: field, sortDir: direction }, true);
    }

    function toggleColumn(id: string, on: boolean): void {
        if (!optionalColumns.includes(id)) {
            return;
        }

        visibleColumns.value = on
            ? [...visibleColumns.value, id]
            : visibleColumns.value.filter((item) => item !== id);
    }

    function toggleRow(id: string, on: boolean): void {
        if (!pageRows.value.some((row) => row.id === id)) {
            return;
        }

        selected.value = on
            ? [...selected.value, id]
            : selected.value.filter((item) => item !== id);
    }

    function togglePage(on: boolean): void {
        selected.value = on ? pageRows.value.map((row) => row.id) : [];
    }

    function reset(): void {
        searchDraft.value = '';
        forceEmpty.value = false;
        phase.value = 'ready';
        changeQuery(
            {
                q: '',
                district: '',
                sortField: 'name',
                sortDir: 'asc',
                page: 1,
                pageSize: 15,
            },
            false,
        );
    }

    return {
        rows,
        query,
        searchDraft,
        selected,
        visibleColumns,
        phase,
        forceEmpty,
        filtered,
        pageCount,
        safePage,
        pageRows,
        cursor,
        cursorSize,
        cursorPage,
        changeQuery,
        toggleSort,
        toggleColumn,
        toggleRow,
        togglePage,
        reset,
        clearSelection,
    };
}
