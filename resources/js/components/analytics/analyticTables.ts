import {
    type ElementMetric,
    type SliceMetric,
    type TargetMetric,
    type TrendPoint,
    type UnitMetric,
    type VolumePoint,
    formatCount,
    formatDecimal,
    weightLabel,
} from '@/data/analyticDemo';

export type AnalyticColumn = { key: string; label: string };

function nrr(element: ElementMetric): string {
    if (element.valid === 0) {
        return 'belum tersedia';
    }

    return formatDecimal(element.sum / element.valid, 4);
}

export function volumeTable(points: VolumePoint[]): {
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
} {
    return {
        columns: [
            { key: 'tanggal', label: 'Tanggal' },
            { key: 'nilai', label: 'Pengiriman valid' },
        ],
        rows: points.map((item) => ({
            tanggal: item.full,
            nilai: formatCount(item.value),
        })),
    };
}

export function trendTable(points: TrendPoint[]): {
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
} {
    return {
        columns: [
            { key: 'tanggal', label: 'Tanggal' },
            { key: 'ipkp', label: 'IPKP (25–100)' },
            { key: 'ipak', label: 'IPAK (25–100)' },
        ],
        rows: points.map((item) => ({
            tanggal: item.full,
            ipkp: formatDecimal(item.ipkp, 2),
            ipak: formatDecimal(item.ipak, 2),
        })),
    };
}

export function elementTable(elements: ElementMetric[]): {
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
} {
    return {
        columns: [
            { key: 'unsur', label: 'Unsur' },
            { key: 'nrr', label: 'NRR' },
            { key: 'valid', label: 'Jawaban valid' },
            { key: 'na', label: 'Tidak berlaku' },
        ],
        rows: elements.map((item) => ({
            unsur: item.label,
            nrr: nrr(item),
            valid: formatCount(item.valid),
            na: formatCount(item.na),
        })),
    };
}

export function distributionTable(elements: ElementMetric[]): {
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
} {
    return {
        columns: [
            { key: 'unsur', label: 'Unsur' },
            { key: 's1', label: 'Skor 1' },
            { key: 's2', label: 'Skor 2' },
            { key: 's3', label: 'Skor 3' },
            { key: 's4', label: 'Skor 4' },
            { key: 'valid', label: 'Jawaban valid' },
            { key: 'na', label: 'Tidak berlaku' },
        ],
        rows: elements.map((item) => ({
            unsur: item.label,
            s1: formatCount(item.dist[0]),
            s2: formatCount(item.dist[1]),
            s3: formatCount(item.dist[2]),
            s4: formatCount(item.dist[3]),
            valid: formatCount(item.valid),
            na: formatCount(item.na),
        })),
    };
}

export function serviceTable(slices: SliceMetric[]): {
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
} {
    return {
        columns: [
            { key: 'layanan', label: 'Layanan' },
            { key: 'nilai', label: 'Pengiriman' },
            { key: 'persen', label: 'Persen' },
        ],
        rows: slices.map((item) => ({
            layanan: item.name,
            nilai: formatCount(item.value),
            persen: `${formatDecimal(item.percent, 1)}%`,
        })),
    };
}

export function targetTable(targets: TargetMetric[]): {
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
} {
    return {
        columns: [
            { key: 'nama', label: 'Konfigurasi' },
            { key: 'unik', label: 'Unik' },
            { key: 'target', label: 'Target' },
            { key: 'rasio', label: 'Pencapaian' },
        ],
        rows: targets.map((item) => ({
            nama: item.name,
            unik: formatCount(item.unique),
            target: item.target === 0 ? 'tidak tersedia' : formatCount(item.target),
            rasio:
                item.ratio === null
                    ? 'tidak tersedia'
                    : `${formatDecimal(item.ratio * 100, 2)}%`,
        })),
    };
}

export function unitTable(units: UnitMetric[]): {
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
} {
    return {
        columns: [
            { key: 'unit', label: 'Unit' },
            { key: 'pengiriman', label: 'Pengiriman' },
            { key: 'unik', label: 'Unik' },
            { key: 'ipkp', label: 'IPKP' },
            { key: 'ipak', label: 'IPAK' },
            { key: 'basis', label: 'Basis' },
        ],
        rows: units.map((item) => ({
            unit: item.name,
            pengiriman: formatCount(item.submissions),
            unik: formatCount(item.unique),
            ipkp: formatDecimal(item.ipkp, 2),
            ipak: formatDecimal(item.ipak, 2),
            basis: item.small ? 'kecil' : 'cukup',
        })),
    };
}

export function sliceTable(
    slices: SliceMetric[],
    label: string,
): { columns: AnalyticColumn[]; rows: Record<string, string>[] } {
    return {
        columns: [
            { key: 'nama', label },
            { key: 'nilai', label: 'Pengiriman' },
            { key: 'persen', label: 'Persen' },
        ],
        rows: slices.map((item) => ({
            nama: item.name,
            nilai: formatCount(item.value),
            persen: `${formatDecimal(item.percent, 1)}%`,
        })),
    };
}

export function proofTable(elements: ElementMetric[]): {
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
} {
    return {
        columns: [
            { key: 'unsur', label: 'Unsur' },
            { key: 'versi', label: 'Versi' },
            { key: 'jumlah', label: 'Jumlah skor' },
            { key: 'valid', label: 'Jawaban valid' },
            { key: 'nrr', label: 'NRR' },
            { key: 'bobot', label: 'Bobot' },
            { key: 'kontribusi', label: 'Kontribusi' },
            { key: 's1', label: '1' },
            { key: 's2', label: '2' },
            { key: 's3', label: '3' },
            { key: 's4', label: '4' },
            { key: 'na', label: 'NA' },
            { key: 'alasan', label: 'Alasan rendah' },
        ],
        rows: elements.map((item) => ({
            unsur: item.label,
            versi: 'demo',
            jumlah: formatCount(item.sum),
            valid: formatCount(item.valid),
            nrr: nrr(item),
            bobot: weightLabel(item.weightUnits),
            kontribusi:
                item.valid === 0
                    ? 'belum tersedia'
                    : formatDecimal((item.weightUnits * item.sum) / (10000 * item.valid), 4),
            s1: formatCount(item.dist[0]),
            s2: formatCount(item.dist[1]),
            s3: formatCount(item.dist[2]),
            s4: formatCount(item.dist[3]),
            na: formatCount(item.na),
            alasan: 'Tidak dimuat',
        })),
    };
}
