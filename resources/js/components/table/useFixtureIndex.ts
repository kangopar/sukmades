import {
    computed,
    onScopeDispose,
    ref,
    toValue,
    watch,
    type MaybeRefOrGetter,
} from 'vue';
import { compareText, isSensitiveSearch, sliceCursor } from '@/components/table/sortRows';
import type { PageSize } from '@/components/table/types';

type IndexQuery = {
    q: string;
    sortField: string;
    sortDir: 'asc' | 'desc';
    page: number;
    pageSize: PageSize;
};

function pageSizeOf(value: string | null): PageSize {
    if (value === '50' || value === '100') {
        return Number(value) as PageSize;
    }

    return 15;
}

export function useFixtureIndex<T extends { id: string }>(options: {
    storageKey: string;
    rows: MaybeRefOrGetter<T[]>;
    optionalColumns: string[];
    nameOf: (row: T) => string;
    timeOf?: (row: T) => string;
    timeKey?: string;
    searchOf: (row: T) => string;
    mode: 'page' | 'cursor';
}) {
    const timeKey = options.timeKey ?? '';

    function readQuery(): IndexQuery {
        if (typeof window === 'undefined') {
            return { q: '', sortField: 'name', sortDir: 'asc', page: 1, pageSize: 15 };
        }

        const params = new URLSearchParams(window.location.search);
        const sort = params.get('sort');
        const allowed = sort === timeKey && timeKey !== '' ? timeKey : 'name';
        const q = params.get('q') ?? '';

        return {
            q: isSensitiveSearch(q) ? '' : q,
            sortField: allowed,
            sortDir: params.get('arah') === 'desc' ? 'desc' : 'asc',
            page: Math.max(1, Number(params.get('halaman')) || 1),
            pageSize: pageSizeOf(params.get('ukuran')),
        };
    }

    function readColumns(): string[] {
        if (typeof window === 'undefined') {
            return [...options.optionalColumns];
        }

        const raw = window.sessionStorage.getItem(options.storageKey);

        if (!raw) {
            return [...options.optionalColumns];
        }

        try {
            const parsed: unknown = JSON.parse(raw);

            if (!Array.isArray(parsed)) {
                return [...options.optionalColumns];
            }

            return parsed.filter(
                (id): id is string =>
                    typeof id === 'string' && options.optionalColumns.includes(id),
            );
        } catch {
            return [...options.optionalColumns];
        }
    }

    const query = ref<IndexQuery>(readQuery());
    const searchDraft = ref(query.value.q);
    const selected = ref<string[]>([]);
    const visibleColumns = ref<string[]>(readColumns());
    const cursor = ref<string | null>(
        typeof window === 'undefined'
            ? null
            : new URLSearchParams(window.location.search).get('kursor'),
    );
    let searchTimer = 0;
    let writing = false;
    let seenIds = '';

    const filtered = computed(() => {
        const needle = query.value.q.trim().toLocaleLowerCase('id');
        const list = toValue(options.rows).filter((row) => {
            if (needle === '') {
                return true;
            }

            return options
                .searchOf(row)
                .toLocaleLowerCase('id')
                .includes(needle);
        });

        return [...list].sort((left, right) =>
            compareText(
                query.value.sortField === timeKey && options.timeOf
                    ? options.timeOf(left)
                    : options.nameOf(left),
                query.value.sortField === timeKey && options.timeOf
                    ? options.timeOf(right)
                    : options.nameOf(right),
                left.id,
                right.id,
                query.value.sortDir,
            ),
        );
    });

    const pageCount = computed(() =>
        Math.max(1, Math.ceil(filtered.value.length / query.value.pageSize)),
    );
    const safePage = computed(() => Math.min(query.value.page, pageCount.value));
    const pageRows = computed(() => {
        if (options.mode === 'cursor') {
            return sliceCursor(filtered.value, cursor.value, query.value.pageSize).rows;
        }

        const start = (safePage.value - 1) * query.value.pageSize;

        return filtered.value.slice(start, start + query.value.pageSize);
    });
    const cursorPage = computed(() =>
        sliceCursor(filtered.value, cursor.value, query.value.pageSize),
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

        if (!(query.value.sortField === 'name' && query.value.sortDir === 'asc')) {
            params.set('sort', query.value.sortField);
            params.set('arah', query.value.sortDir);
        }

        if (options.mode === 'page' && safePage.value > 1) {
            params.set('halaman', String(safePage.value));
        }

        if (query.value.pageSize !== 15) {
            params.set('ukuran', String(query.value.pageSize));
        }

        if (options.mode === 'cursor' && cursor.value) {
            params.set('kursor', cursor.value);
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
        if (resetPage) {
            cursor.value = null;
        }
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

        window.sessionStorage.setItem(options.storageKey, JSON.stringify(ids));
    });

    watch(
        () => toValue(options.rows).map((row) => row.id).join('|'),
        (signature) => {
            if (seenIds === '') {
                seenIds = signature;

                return;
            }

            if (seenIds === signature) {
                return;
            }

            seenIds = signature;
            changeQuery({ page: 1 }, true);
        },
    );

    function onPopState(): void {
        writing = true;
        query.value = readQuery();
        searchDraft.value = query.value.q;
        cursor.value =
            options.mode === 'cursor'
                ? new URLSearchParams(window.location.search).get('kursor')
                : null;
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
        if (field !== 'name' && field !== timeKey) {
            return;
        }

        const direction =
            query.value.sortField === field && query.value.sortDir === 'asc'
                ? 'desc'
                : 'asc';

        changeQuery({ sortField: field, sortDir: direction }, true);
    }

    function toggleColumn(id: string, on: boolean): void {
        if (!options.optionalColumns.includes(id)) {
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
        cursor.value = null;
        changeQuery(
            { q: '', sortField: 'name', sortDir: 'asc', page: 1, pageSize: 15 },
            false,
        );
    }

    function setPageSize(size: PageSize): void {
        cursor.value = null;
        changeQuery({ pageSize: size }, true);
    }

    function goPrev(): void {
        if (options.mode === 'cursor') {
            cursor.value = cursorPage.value.prevCursor;
            clearSelection();
            writeUrl();

            return;
        }

        changeQuery({ page: Math.max(1, safePage.value - 1) }, false);
    }

    function goNext(): void {
        if (options.mode === 'cursor') {
            cursor.value = cursorPage.value.nextCursor;
            clearSelection();
            writeUrl();

            return;
        }

        changeQuery({ page: Math.min(pageCount.value, safePage.value + 1) }, false);
    }

    function goFirst(): void {
        if (options.mode === 'cursor') {
            return;
        }

        changeQuery({ page: 1 }, false);
    }

    function goLast(): void {
        if (options.mode === 'cursor') {
            return;
        }

        changeQuery({ page: pageCount.value }, false);
    }

    return {
        query,
        searchDraft,
        selected,
        visibleColumns,
        filtered,
        pageCount,
        safePage,
        pageRows,
        cursorPage,
        toggleSort,
        toggleColumn,
        toggleRow,
        togglePage,
        reset,
        setPageSize,
        goPrev,
        goNext,
        goFirst,
        goLast,
        clearSelection,
    };
}
