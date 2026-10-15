export const pageSizes = [15, 50, 100] as const;

export type PageSize = (typeof pageSizes)[number];

export type SortDirection = 'asc' | 'desc';

export type TableSort = {
    field: string;
    direction: SortDirection;
};

export type TableColumn = {
    id: string;
    header: string;
    sortField?: string;
};

export type ActionTone = 'primary' | 'info' | 'success' | 'warning' | 'danger';

export type RowAction = {
    id: string;
    label: string;
    icon: string;
    destructive?: boolean;
    tone?: ActionTone;
};

export type BulkFailure = {
    id: string;
    message: string;
};

export type CursorPage<T> = {
    rows: T[];
    prevCursor: string | null;
    nextCursor: string | null;
};
