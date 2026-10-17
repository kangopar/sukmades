import { computed, onMounted, onUnmounted, ref } from 'vue';
import { useAppearance } from '@/composables/useAppearance';

export type ChartTheme = {
    dark: boolean;
    text: string;
    muted: string;
    grid: string;
    tooltipBg: string;
    tooltipBorder: string;
    tooltipText: string;
    volume: string;
    ipkp: string;
    ipak: string;
    male: string;
    female: string;
    scores: string[];
};

export function useChartTheme() {
    const { resolvedAppearance } = useAppearance();
    const reduced = ref(false);
    let media: MediaQueryList | null = null;

    const sync = () => {
        reduced.value = media?.matches ?? false;
    };

    onMounted(() => {
        media = window.matchMedia('(prefers-reduced-motion: reduce)');
        sync();
        media.addEventListener('change', sync);
    });

    onUnmounted(() => {
        media?.removeEventListener('change', sync);
    });

    const theme = computed<ChartTheme>(() => {
        const dark = resolvedAppearance.value === 'dark';

        return {
            dark,
            text: dark ? '#e2e8f0' : '#1e293b',
            muted: dark ? '#94a3b8' : '#64748b',
            grid: dark ? '#334155' : '#e2e8f0',
            tooltipBg: dark ? '#0f172a' : '#ffffff',
            tooltipBorder: dark ? '#334155' : '#e2e8f0',
            tooltipText: dark ? '#e2e8f0' : '#1e293b',
            volume: '#2563EB',
            ipkp: dark ? '#93C5FD' : '#1E3A8A',
            ipak: dark ? '#34D399' : '#059669',
            male: dark ? '#60A5FA' : '#3B82F6',
            female: dark ? '#F9A8D4' : '#EC4899',
            scores: dark
                ? ['#fca5a5', '#fcd34d', '#93c5fd', '#6ee7b7']
                : ['#dc2626', '#d97706', '#2563EB', '#059669'],
        };
    });

    return { reduced, theme };
}
