import { router } from '@inertiajs/vue3';
import { reactive } from 'vue';

const SHOW_AFTER_MS = 250;

export type PageLoadFailure = {
    status: number | null;
    message: string;
    url: string;
};

type TrackedVisit = {
    id: string;
    url: URL;
    method: string;
    prefetch: boolean;
    async: boolean;
    showProgress: boolean;
    only: string[];
    except: string[];
    reset: string[];
    preserveState: unknown;
};

export const pageLoading = reactive({
    visible: false,
    partial: false,
    mutating: false,
    progress: 0,
    failure: null as PageLoadFailure | null,
});

const pageVisits = new Set<string>();
const partialVisits = new Set<string>();
const mutationVisits = new Set<string>();
let registered = false;
let showTimer = 0;
let showToken = 0;
let generation = 0;
let lastUrl = '';

function isPartial(visit: TrackedVisit): boolean {
    if (visit.prefetch) {
        return false;
    }

    return visit.only.length > 0
        || visit.except.length > 0
        || visit.reset.length > 0
        || visit.preserveState === true;
}

function isPageNavigation(visit: TrackedVisit): boolean {
    if (visit.prefetch || visit.async || visit.showProgress === false) {
        return false;
    }

    if (visit.method.toLowerCase() !== 'get') {
        return false;
    }

    return !isPartial(visit);
}

function isMutation(visit: TrackedVisit): boolean {
    return !visit.prefetch && visit.method.toLowerCase() !== 'get';
}

function hidePageOverlay(): void {
    window.clearTimeout(showTimer);
    showToken += 1;
    pageLoading.visible = false;
    pageLoading.progress = 0;
}

function syncFlags(): void {
    pageLoading.partial = partialVisits.size > 0;
    pageLoading.mutating = mutationVisits.size > 0;

    if (pageVisits.size === 0) {
        hidePageOverlay();
    }
}

function failureMessage(status: number): string {
    if (status === 403) {
        return 'Anda tidak punya akses ke halaman ini.';
    }

    if (status === 404) {
        return 'Halaman tidak ditemukan.';
    }

    if (status === 419) {
        return 'Sesi berakhir. Masuk lagi, lalu coba lagi.';
    }

    if (status === 422) {
        return 'Data tidak dapat diproses. Periksa isian, lalu coba lagi.';
    }

    if (status === 429) {
        return 'Terlalu banyak permintaan. Tunggu sebentar, lalu coba lagi.';
    }

    if (status >= 500) {
        return 'Server gagal memuat halaman.';
    }

    return 'Halaman gagal dimuat. Coba lagi.';
}

function rememberFailure(status: number | null, message: string): void {
    if (pageVisits.size === 0 || lastUrl === '') {
        return;
    }

    pageLoading.failure = { status, message, url: lastUrl };
}

export function retryPageLoad(): void {
    const url = pageLoading.failure?.url;

    if (!url) {
        return;
    }

    pageLoading.failure = null;
    router.visit(url);
}

export function ensurePageLoading(): void {
    if (registered || typeof window === 'undefined') {
        return;
    }

    registered = true;

    router.on('start', (event) => {
        const visit = event.detail.visit;

        if (isPageNavigation(visit)) {
            generation += 1;
            pageVisits.add(visit.id);
            lastUrl = visit.url.href;
            pageLoading.failure = null;
            pageLoading.progress = 0;

            if (!pageLoading.visible) {
                window.clearTimeout(showTimer);
                const token = ++showToken;
                showTimer = window.setTimeout(() => {
                    if (token === showToken && pageVisits.size > 0) {
                        pageLoading.visible = true;
                    }
                }, SHOW_AFTER_MS);
            }

            return;
        }

        if (isPartial(visit)) {
            partialVisits.add(visit.id);
            pageLoading.partial = true;

            return;
        }

        if (isMutation(visit)) {
            mutationVisits.add(visit.id);
            pageLoading.mutating = true;
        }
    });

    router.on('progress', (event) => {
        const percentage = event.detail.progress?.percentage;

        if (typeof percentage === 'number' && pageVisits.size > 0) {
            pageLoading.progress = percentage;
        }
    });

    router.on('error', () => {
        rememberFailure(422, failureMessage(422));
    });

    router.on('httpException', (event) => {
        const status = event.detail.response.status;
        rememberFailure(status, failureMessage(status));
    });

    router.on('networkError', () => {
        rememberFailure(null, 'Koneksi terputus. Periksa jaringan, lalu coba lagi.');
    });

    router.on('success', () => {
        pageLoading.failure = null;
    });

    router.on('finish', (event) => {
        const visit = event.detail.visit;
        const seen = generation;
        pageVisits.delete(visit.id);
        partialVisits.delete(visit.id);
        mutationVisits.delete(visit.id);

        queueMicrotask(() => {
            if (isPageNavigation(visit) && generation !== seen) {
                pageLoading.partial = partialVisits.size > 0;
                pageLoading.mutating = mutationVisits.size > 0;

                return;
            }

            syncFlags();
        });
    });

    router.on('cancel', () => {
        const seen = generation;

        queueMicrotask(() => {
            if (generation !== seen) {
                return;
            }

            pageVisits.clear();
            syncFlags();
        });
    });

    router.on('location', () => {
        pageVisits.clear();
        partialVisits.clear();
        mutationVisits.clear();
        generation += 1;
        pageLoading.failure = null;
        pageLoading.partial = false;
        pageLoading.mutating = false;
        hidePageOverlay();
    });
}
