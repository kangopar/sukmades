import type { EChartsCoreOption } from 'echarts/core';
import type { ChartTheme } from '@/components/analytics/useChartTheme';
import {
    type ElementMetric,
    type SliceMetric,
    type TargetMetric,
    type TrendPoint,
    type UnitMetric,
    type VolumePoint,
    formatCount,
    formatDecimal,
} from '@/data/analyticTypes';

type TooltipItem = {
    seriesName?: string;
    name?: string;
    value?: unknown;
    dataIndex?: number;
    seriesIndex?: number;
    axisValue?: string;
};

function itemsOf(params: unknown): TooltipItem[] {
    return (Array.isArray(params) ? params : [params]) as TooltipItem[];
}

function plain(value: unknown): string {
    if (value === null || value === undefined || value === '') {
        return 'belum tersedia';
    }

    if (typeof value === 'number') {
        return formatDecimal(value, Number.isInteger(value) ? 0 : 2);
    }

    return String(value);
}

function tooltipBase(theme: ChartTheme, trigger: 'axis' | 'item') {
    return {
        trigger,
        renderMode: 'richText' as const,
        confine: true,
        backgroundColor: theme.tooltipBg,
        borderColor: theme.tooltipBorder,
        textStyle: { color: theme.tooltipText },
    };
}

function axisCommon(theme: ChartTheme) {
    return {
        axisLabel: { color: theme.muted, width: 120, overflow: 'truncate' as const },
        axisLine: { lineStyle: { color: theme.grid } },
        splitLine: { lineStyle: { color: theme.grid } },
    };
}

function base(theme: ChartTheme, animation: boolean): EChartsCoreOption {
    return {
        animation,
        animationDuration: animation ? 450 : 0,
        animationDurationUpdate: animation ? 300 : 0,
        textStyle: { color: theme.text },
        grid: { left: 8, right: 16, top: 28, bottom: 28, containLabel: true },
    };
}

export function volumeOption(
    points: VolumePoint[],
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        color: [theme.volume],
        tooltip: {
            ...tooltipBase(theme, 'axis'),
            formatter: (params: unknown) => {
                const item = itemsOf(params)[0];
                const point = points[item?.dataIndex ?? 0];

                return `${point?.full ?? ''}\nPengiriman valid: ${formatCount(point?.value ?? 0)}`;
            },
        },
        xAxis: { type: 'category', data: points.map((item) => item.label), ...axisCommon(theme) },
        yAxis: { type: 'value', min: 0, minInterval: 1, ...axisCommon(theme) },
        series: [
            {
                name: 'Pengiriman valid',
                type: 'line',
                data: points.map((item) => item.value),
                showSymbol: true,
                connectNulls: false,
            },
        ],
    };
}

export function trendOption(
    points: TrendPoint[],
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        color: [theme.ipkp, theme.ipak],
        legend: { top: 0, textStyle: { color: theme.text }, data: ['IPKP', 'IPAK'] },
        tooltip: {
            ...tooltipBase(theme, 'axis'),
            formatter: (params: unknown) => {
                const list = itemsOf(params);
                const point = points[list[0]?.dataIndex ?? 0];
                const lines = [point?.full ?? ''];

                for (const item of list) {
                    const value =
                        item.seriesName === 'IPAK' ? point?.ipak : point?.ipkp;
                    lines.push(`${item.seriesName}: ${formatDecimal(value ?? null, 2)}`);
                }

                return lines.join('\n');
            },
        },
        xAxis: { type: 'category', data: points.map((item) => item.label), ...axisCommon(theme) },
        yAxis: { type: 'value', min: 25, max: 100, ...axisCommon(theme) },
        series: [
            {
                name: 'IPKP',
                type: 'line',
                data: points.map((item) => item.ipkp),
                connectNulls: false,
                showSymbol: true,
            },
            {
                name: 'IPAK',
                type: 'line',
                data: points.map((item) => item.ipak),
                connectNulls: false,
                showSymbol: true,
            },
        ],
    };
}

export function elementOption(
    elements: ElementMetric[],
    theme: ChartTheme,
    animation: boolean,
    color: string,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        color: [color],
        grid: { left: 8, right: 24, top: 12, bottom: 12, containLabel: true },
        tooltip: {
            ...tooltipBase(theme, 'item'),
            formatter: (params: unknown) => {
                const item = itemsOf(params)[0];
                const element = elements[item?.dataIndex ?? 0];

                return [
                    element?.label ?? '',
                    `NRR: ${formatDecimal(element && element.valid > 0 ? element.sum / element.valid : null, 4)}`,
                    `Jawaban valid: ${formatCount(element?.valid ?? 0)}`,
                    `Tidak berlaku: ${formatCount(element?.na ?? 0)}`,
                ].join('\n');
            },
        },
        xAxis: { type: 'value', min: 0, max: 4, interval: 1, ...axisCommon(theme) },
        yAxis: {
            type: 'category',
            inverse: true,
            data: elements.map((item) => item.label),
            ...axisCommon(theme),
            axisLabel: { color: theme.muted, overflow: 'break', width: 260, interval: 0, lineHeight: 14 },
        },
        series: [
            {
                name: 'NRR',
                type: 'bar',
                data: elements.map((item) => (item.valid === 0 ? null : item.sum / item.valid)),
                barMaxWidth: 18,
            },
        ],
    };
}

export function distributionOption(
    elements: ElementMetric[],
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        color: theme.scores,
        aria: { enabled: true, decal: { show: true } },
        legend: {
            top: 0,
            textStyle: { color: theme.text },
            data: ['Skor 1', 'Skor 2', 'Skor 3', 'Skor 4'],
        },
        grid: { left: 8, right: 16, top: 36, bottom: 8, containLabel: true },
        tooltip: {
            ...tooltipBase(theme, 'axis'),
            formatter: (params: unknown) => {
                const list = itemsOf(params);
                const element = elements[list[0]?.dataIndex ?? 0];
                const lines = [element?.label ?? ''];

                for (const item of list) {
                    const count = element?.dist[item.seriesIndex ?? 0] ?? 0;
                    lines.push(`${item.seriesName}: ${formatCount(count)}`);
                }

                lines.push(`Jawaban valid: ${formatCount(element?.valid ?? 0)}`);
                lines.push(`Tidak berlaku: ${formatCount(element?.na ?? 0)}`);

                return lines.join('\n');
            },
        },
        xAxis: { type: 'value', min: 0, max: 100, ...axisCommon(theme) },
        yAxis: {
            type: 'category',
            inverse: true,
            data: elements.map((item) => item.label),
            ...axisCommon(theme),
        },
        series: [0, 1, 2, 3].map((score) => ({
            name: `Skor ${score + 1}`,
            type: 'bar' as const,
            stack: 'skor',
            data: elements.map((item) =>
                item.valid === 0 ? null : (item.dist[score] / item.valid) * 100,
            ),
            barMaxWidth: 18,
        })),
    };
}

export function donutOption(
    slices: SliceMetric[],
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    return {
        animation,
        animationDuration: animation ? 450 : 0,
        color: [theme.volume, theme.ipkp, theme.ipak, '#0f766e', '#d97706', '#64748b'],
        tooltip: {
            ...tooltipBase(theme, 'item'),
            formatter: (params: unknown) => {
                const item = itemsOf(params)[0];
                const slice = slices.find((entry) => entry.name === item?.name);

                return [
                    slice?.name ?? '',
                    `${formatCount(slice?.value ?? 0)} pengiriman`,
                    `${formatDecimal(slice?.percent ?? null, 1)}%`,
                ].join('\n');
            },
        },
        legend: {
            type: 'scroll',
            bottom: 0,
            textStyle: { color: theme.text },
            formatter: (name: string) => {
                const slice = slices.find((entry) => entry.name === name);
                const short = name.length > 32 ? `${name.slice(0, 31)}…` : name;

                return `${short} · ${formatCount(slice?.value ?? 0)} · ${formatDecimal(slice?.percent ?? null, 1)}%`;
            },
        },
        series: [
            {
                name: 'Layanan',
                type: 'pie',
                radius: ['46%', '70%'],
                center: ['50%', '44%'],
                label: { show: false },
                data: slices.map((item) => ({ name: item.name, value: item.value })),
            },
        ],
    };
}

export function targetOption(
    targets: TargetMetric[],
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    const percents = targets.map((item) => (item.ratio === null ? null : item.ratio * 100));

    return {
        ...base(theme, animation),
        color: [theme.volume],
        grid: { left: 8, right: 72, top: 12, bottom: 12, containLabel: true },
        tooltip: {
            ...tooltipBase(theme, 'item'),
            formatter: (params: unknown) => {
                const item = itemsOf(params)[0];
                const target = targets[item?.dataIndex ?? 0];

                if (!target || target.target === 0) {
                    return `${target?.name ?? ''}\nTidak tersedia`;
                }

                return `${target.name}\n${formatCount(target.unique)}/${formatCount(target.target)}`;
            },
        },
        xAxis: {
            type: 'value',
            min: 0,
            max: 100,
            ...axisCommon(theme),
        },
        yAxis: {
            type: 'category',
            inverse: true,
            data: targets.map((item) => item.name),
            ...axisCommon(theme),
        },
        series: [
            {
                name: 'Pencapaian',
                type: 'bar',
                data: percents.map((item) => (item === null ? null : Math.min(item, 100))),
                barMaxWidth: 18,
                label: {
                    show: true,
                    position: 'right',
                    color: theme.text,
                    formatter: (params: unknown) => {
                        const item = params as { dataIndex?: number };
                        const target = targets[item.dataIndex ?? 0];

                        if (!target || target.target === 0) {
                            return 'tidak tersedia';
                        }

                        const excess = target.ratio !== null && target.ratio > 1 ? ' · kelebihan' : '';

                        return `${formatCount(target.unique)}/${formatCount(target.target)}${excess}`;
                    },
                },
            },
        ],
    };
}

export function unitOption(
    units: UnitMetric[],
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        color: [theme.ipkp, theme.ipak],
        legend: { top: 0, textStyle: { color: theme.text }, data: ['IPKP', 'IPAK'] },
        grid: { left: 8, right: 16, top: 32, bottom: 8, containLabel: true },
        tooltip: {
            ...tooltipBase(theme, 'axis'),
            formatter: (params: unknown) => {
                const list = itemsOf(params);
                const unit = units[list[0]?.dataIndex ?? 0];
                const lines = [unit?.name ?? ''];

                for (const item of list) {
                    const value = item.seriesName === 'IPAK' ? unit?.ipak : unit?.ipkp;
                    lines.push(`${item.seriesName}: ${formatDecimal(value ?? null, 2)}`);
                }

                lines.push(`Pengiriman: ${formatCount(unit?.submissions ?? 0)}`);
                lines.push(`Unik: ${formatCount(unit?.unique ?? 0)}`);
                lines.push(unit?.small ? 'Basis kecil: kurang dari 5 pengiriman valid.' : 'Basis cukup.');

                return lines.join('\n');
            },
        },
        xAxis: { type: 'value', min: 0, max: 100, ...axisCommon(theme) },
        yAxis: {
            type: 'category',
            inverse: true,
            data: units.map((item) => item.name),
            ...axisCommon(theme),
        },
        series: [
            {
                name: 'IPKP',
                type: 'bar',
                data: units.map((item) => item.ipkp),
                barMaxWidth: 14,
            },
            {
                name: 'IPAK',
                type: 'bar',
                data: units.map((item) => item.ipak),
                barMaxWidth: 14,
            },
        ],
    };
}

export function demographicOption(
    slices: SliceMetric[],
    theme: ChartTheme,
    animation: boolean,
    seriesName: string,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        color: [theme.volume],
        grid: { left: 8, right: 16, top: 12, bottom: 8, containLabel: true },
        tooltip: {
            ...tooltipBase(theme, 'item'),
            formatter: (params: unknown) => {
                const item = itemsOf(params)[0];
                const slice = slices[item?.dataIndex ?? 0];

                return [
                    slice?.name ?? '',
                    `${formatCount(slice?.value ?? 0)} pengiriman`,
                    `${formatDecimal(slice?.percent ?? null, 1)}%`,
                    'Penyebut: pengiriman valid pada filter.',
                ].join('\n');
            },
        },
        xAxis: { type: 'value', min: 0, minInterval: 1, ...axisCommon(theme) },
        yAxis: {
            type: 'category',
            inverse: true,
            data: slices.map((item) => item.name),
            ...axisCommon(theme),
            axisLabel: { color: theme.muted, width: 168, overflow: 'truncate' as const },
        },
        series: [
            {
                name: seriesName,
                type: 'bar',
                data: slices.map((item) => item.value),
                barMaxWidth: 18,
            },
        ],
    };
}

export function pieOption(
    slices: SliceMetric[],
    theme: ChartTheme,
    animation: boolean,
    seriesName: string,
): EChartsCoreOption {
    const palette = theme.dark
        ? ['#93c5fd', '#34d399', '#fcd34d', '#f9a8d4', '#c4b5fd', '#fdba74']
        : ['#2563EB', '#059669', '#d97706', '#db2777', '#7c3aed', '#ea580c'];

    return {
        ...base(theme, animation),
        color: palette,
        tooltip: {
            ...tooltipBase(theme, 'item'),
            formatter: (params: unknown) => {
                const item = itemsOf(params)[0];
                const slice = slices.find((entry) => entry.name === item?.name);

                return [
                    slice?.name ?? '',
                    `${formatCount(slice?.value ?? 0)} pengiriman`,
                    `${formatDecimal(slice?.percent ?? null, 1)}%`,
                    'Penyebut: pengiriman valid pada filter.',
                ].join('\n');
            },
        },
        legend: {
            type: 'scroll',
            bottom: 0,
            textStyle: { color: theme.text },
        },
        series: [
            {
                name: seriesName,
                type: 'pie',
                radius: '62%',
                center: ['50%', '44%'],
                label: { show: false },
                data: slices.map((item) => ({ name: item.name, value: item.value })),
            },
        ],
    };
}

export function genderGaugeOption(
    label: string,
    percent: number,
    count: number,
    color: string,
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        tooltip: {
            ...tooltipBase(theme, 'item'),
            formatter: () =>
                [
                    label,
                    `${formatCount(count)} pengiriman`,
                    `${percent}%`,
                    'Penyebut: pengiriman valid pada filter.',
                ].join('\n'),
        },
        series: [
            {
                type: 'gauge',
                startAngle: 180,
                endAngle: 0,
                min: 0,
                max: 100,
                radius: '140%',
                center: ['50%', '78%'],
                progress: {
                    show: true,
                    width: 16,
                    roundCap: true,
                    itemStyle: { color },
                },
                axisLine: {
                    roundCap: true,
                    lineStyle: { width: 16, color: [[1, theme.grid]] },
                },
                pointer: { show: false },
                axisTick: { show: false },
                splitLine: { show: false },
                axisLabel: { show: false },
                title: {
                    show: true,
                    offsetCenter: [0, '30%'],
                    fontSize: 12,
                    fontWeight: 700,
                    color: theme.muted,
                },
                detail: {
                    valueAnimation: animation,
                    offsetCenter: [0, '-12%'],
                    fontSize: 26,
                    fontWeight: 700,
                    color: theme.text,
                    formatter: (value: number) => `${Math.round(value)}%`,
                },
                data: [{ value: percent, name: label.toLocaleUpperCase('id-ID') }],
            },
        ],
    };
}

export function indexBarOption(
    rows: { name: string; indeks_nilai: number | null }[],
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        color: [theme.ipkp],
        grid: { left: 8, right: 24, top: 8, bottom: 8, containLabel: true },
        tooltip: {
            ...tooltipBase(theme, 'item'),
            formatter: (params: unknown) => {
                const item = itemsOf(params)[0];
                const row = rows[item?.dataIndex ?? 0];

                return [row?.name ?? '', `Indeks ${formatDecimal(row?.indeks_nilai ?? null, 2)}`].join('\n');
            },
        },
        xAxis: { type: 'value', min: 25, max: 100, ...axisCommon(theme) },
        yAxis: {
            type: 'category',
            inverse: true,
            data: rows.map((item) => item.name),
            ...axisCommon(theme),
            axisLabel: { color: theme.muted, width: 180, overflow: 'truncate' as const },
        },
        series: [
            {
                name: 'Indeks',
                type: 'bar',
                data: rows.map((item) => item.indeks_nilai),
                barMaxWidth: 18,
            },
        ],
    };
}

export function visitTrendOption(
    points: { label: string; pageviews: number }[],
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        color: [theme.volume],
        tooltip: {
            ...tooltipBase(theme, 'axis'),
            formatter: (params: unknown) => {
                const item = itemsOf(params)[0];
                const point = points[item?.dataIndex ?? 0];

                return [
                    point?.label ?? '',
                    `${formatCount(point?.pageviews ?? 0)} tayangan`,
                    'Bukan responden survei.',
                ].join('\n');
            },
        },
        xAxis: {
            type: 'category',
            data: points.map((item) => item.label),
            ...axisCommon(theme),
        },
        yAxis: { type: 'value', minInterval: 1, ...axisCommon(theme) },
        series: [{ name: 'Tayangan', type: 'line', data: points.map((item) => item.pageviews), showSymbol: true }],
    };
}

export function visitBarOption(
    rows: { label: string; pageviews: number }[],
    theme: ChartTheme,
    animation: boolean,
): EChartsCoreOption {
    return {
        ...base(theme, animation),
        color: [theme.ipkp],
        tooltip: {
            ...tooltipBase(theme, 'item'),
            formatter: (params: unknown) => {
                const item = itemsOf(params)[0];
                const row = rows[item?.dataIndex ?? 0];

                return [row?.label ?? '', `${formatCount(row?.pageviews ?? 0)} tayangan`].join('\n');
            },
        },
        xAxis: { type: 'value', minInterval: 1, ...axisCommon(theme) },
        yAxis: {
            type: 'category',
            inverse: true,
            data: rows.map((item) => item.label),
            ...axisCommon(theme),
            axisLabel: { color: theme.muted, width: 160, overflow: 'truncate' as const },
        },
        series: [{ name: 'Tayangan', type: 'bar', data: rows.map((item) => item.pageviews), barMaxWidth: 18 }],
    };
}
