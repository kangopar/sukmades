import { router } from '@inertiajs/vue3';

type VisitPage = {
    component: string;
    url: string;
    props: { unitCode?: unknown };
};

type VisitTarget = { route: string; owner: string | null };
type VisitKind = 'initial' | 'navigate' | 'history';

const sent = new Set<string>();

function pathOf(url: string): string {
    return url.split('?')[0].split('#')[0];
}

function ownerCode(value: string): string | null {
    if (!/^[A-Za-z0-9][A-Za-z0-9._-]{0,63}$/.test(value) || /^\d{16}$/.test(value)) {
        return null;
    }

    return value.toUpperCase().startsWith('DEMO') ? null : value;
}

export function visitTarget(page: VisitPage): VisitTarget | null {
    const path = pathOf(page.url);

    if (
        path.startsWith('/admin')
        || path.startsWith('/api')
        || path.startsWith('/demo')
        || path === '/up'
        || path === '/survei'
        || path.startsWith('/survei/demo-')
        || path.startsWith('/kecamatan')
        || path.startsWith('/desa')
        || path.startsWith('/kelurahan')
        || path.startsWith('/layanan')
    ) {
        return null;
    }

    if (page.component === 'public/DirectoryShow') {
        const code = ownerCode(path.split('/')[2] ?? '');

        return code === null ? null : { route: 'directory_unit', owner: code };
    }

    if (page.component === 'public/PublishedService') {
        const code = ownerCode(path.split('/')[3] ?? '');

        return code === null ? null : { route: 'directory_service', owner: code };
    }

    if (page.component === 'public/LiveSurvey') {
        const code = typeof page.props.unitCode === 'string' ? ownerCode(page.props.unitCode) : null;

        return { route: 'survey', owner: code };
    }

    const routes: Record<string, string> = {
        'public/Home': 'home',
        'public/Faq': 'faq',
        'public/About': 'about',
        'public/Contact': 'contact',
        'public/Privacy': 'privacy',
        'public/Directory': 'directory',
    };
    const route = routes[page.component];

    return route === undefined ? null : { route, owner: null };
}

function csrfToken(): string {
    const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);

    return match ? decodeURIComponent(match[1]) : '';
}

function post(eventId: string, body: Record<string, unknown>, attempt: number): void {
    void fetch('/kunjungan', {
        method: 'POST',
        credentials: 'same-origin',
        keepalive: true,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': csrfToken(),
        },
        body: JSON.stringify(body),
    }).then((response) => {
        if (!response.ok && attempt < 1) {
            window.setTimeout(() => post(eventId, body, attempt + 1), 1500);
        }
    }).catch(() => {
        if (attempt < 1) {
            window.setTimeout(() => post(eventId, body, attempt + 1), 1500);
        }
    });
}

export function watchVisits(): void {
    if (typeof window === 'undefined') {
        return;
    }

    let first = true;
    let historyVisit = false;
    window.addEventListener('popstate', () => {
        historyVisit = true;
    });
    router.on('navigate', (event) => {
        const page = event.detail.page;
        const target = visitTarget({
            component: page.component,
            url: page.url,
            props: page.props as { unitCode?: unknown },
        });
        const eventId = event.detail.visitId;

        if (target === null || eventId === undefined || sent.has(eventId)) {
            historyVisit = false;
            first = false;

            return;
        }

        let visit: VisitKind = 'navigate';

        if (first) {
            const entry = performance.getEntriesByType('navigation')[0] as PerformanceNavigationTiming | undefined;
            visit = entry?.type === 'back_forward' ? 'history' : 'initial';
        } else if (historyVisit) {
            visit = 'history';
        }

        first = false;
        historyVisit = false;
        sent.add(eventId);
        post(eventId, {
            event_id: eventId,
            route: target.route,
            owner: target.owner,
            visit,
            partial: false,
        }, 0);
    });
}
