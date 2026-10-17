export type VolumePoint = {
    label: string;
    full: string;
    value: number;
};

export type TrendPoint = {
    label: string;
    full: string;
    ipkp: number | null;
    ipak: number | null;
};

export type ElementMetric = {
    label: string;
    weightUnits: number;
    sum: number;
    valid: number;
    na: number;
    dist: [number, number, number, number];
};

export type SliceMetric = {
    name: string;
    value: number;
    percent: number;
    index?: number | null;
};

export type TargetMetric = {
    name: string;
    unique: number;
    target: number;
    ratio: number | null;
};

export type UnitMetric = {
    name: string;
    submissions: number;
    unique: number;
    ipkp: number | null;
    ipak: number | null;
    small: boolean;
};

export function formatDecimal(value: number | null, digits: number): string {
    if (value === null || Number.isNaN(value)) {
        return 'belum tersedia';
    }

    const factor = 10 ** digits;
    const rounded = Math.round((value + Number.EPSILON) * factor) / factor;

    return rounded.toLocaleString('id-ID', {
        minimumFractionDigits: digits,
        maximumFractionDigits: digits,
    });
}

export function formatCount(value: number): string {
    return value.toLocaleString('id-ID');
}
