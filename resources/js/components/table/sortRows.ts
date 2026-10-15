import type { SortDirection } from '@/components/table/types';

export function compareText(
    left: string,
    right: string,
    leftId: string,
    rightId: string,
    direction: SortDirection,
): number {
    const primary = left.localeCompare(right, 'id', {
        sensitivity: 'base',
        numeric: true,
    });

    if (primary !== 0) {
        return direction === 'asc' ? primary : -primary;
    }

    return leftId.localeCompare(rightId, 'id', { numeric: true });
}

export function isSensitiveSearch(value: string): boolean {
    const compact = value.replace(/[\s-]/g, '');

    return /^\d{16}$/.test(compact) || /^(?:\+62|0)\d{8,13}$/.test(compact);
}

export function sliceCursor<T>(
    rows: T[],
    cursor: string | null,
    size: number,
): { rows: T[]; prevCursor: string | null; nextCursor: string | null } {
    const offset = cursor === null ? 0 : Number(cursor);
    const start = Number.isFinite(offset) && offset > 0 ? offset : 0;
    const page = rows.slice(start, start + size);

    return {
        rows: page,
        prevCursor: start > 0 ? String(Math.max(0, start - size)) : null,
        nextCursor: start + size < rows.length ? String(start + size) : null,
    };
}
