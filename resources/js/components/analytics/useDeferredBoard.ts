import { router, usePage } from '@inertiajs/vue3';
import { systemClock } from '@/components/analytics/boardClock';
import { createDeferredBoard } from '@/components/analytics/deferredBoard';

export function useDeferredBoard(mode: 'dasbor' | 'laporan') {
    const page = usePage();

    return createDeferredBoard({
        mode: () => mode,
        clock: systemClock,
        router,
        readPage: () => ({
            papan: page.props.papan,
            filter_token: String(page.props.filter_token ?? ''),
        }),
    });
}
