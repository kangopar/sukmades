import type { ActiveVisit, PendingVisit } from '@inertiajs/core';
import { router } from '@inertiajs/vue3';
import { reactive } from 'vue';

export type PageLoadFailure = {
    status: number | null;
    message: string;
    url: string;
};

type TrackedVisit = PendingVisit | ActiveVisit;
type VisitKind = 'ignore' | 'page' | 'partial' | 'mutation';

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
let lastPageUrl = '';

function pathname(url: URL): string {
    const path = url.pathname.replace(/\/+$/, '');

    return path === '' ? '/' : path;
}

function isMutation(visit: TrackedVisit): boolean {
    const method = visit.method.toLowerCase();

    return method !== 'get' && method !== 'head';
}

function isPartial(visit: TrackedVisit): boolean {
    if (visit.only.length > 0 || visit.except.length > 0 || visit.reset.length > 0) {
        return true;
    }

    return pathname(visit.url) === pathname(new URL(window.location.href));
}

function kind(visit: TrackedVisit): VisitKind {
    if (visit.prefetch) {
        return 'ignore';
    }

    if (isMutation(visit)) {
        return 'mutation';
    }

    if (visit.showProgress === false || visit.async) {
        return 'ignore';
    }

    if (isPartial(visit)) {
        return 'partial';
    }

    return 'page';
}

function syncFlags(): void {
    pageLoading.partial = partialVisits.size > 0;
    pageLoading.mutating = mutationVisits.size > 0;
    pageLoading.visible = pageVisits.size > 0;

    if (!pageLoading.visible) {
        pageLoading.progress = 0;
    }
}

function release(id: string): void {
    pageVisits.delete(id);
    partialVisits.delete(id);
    mutationVisits.delete(id);
    syncFlags();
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

function rememberFailure(status: number | null, message: string, url: string): void {
    if (url === '') {
        return;
    }

    pageLoading.failure = { status, message, url };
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
        const mode = kind(visit);

        if (mode === 'ignore') {
            return;
        }

        if (mode === 'page') {
            pageVisits.add(visit.id);
            lastPageUrl = visit.url.href;
            pageLoading.failure = null;
            pageLoading.progress = 0;
            syncFlags();

            return;
        }

        if (mode === 'partial') {
            partialVisits.add(visit.id);
            syncFlags();

            return;
        }

        mutationVisits.add(visit.id);
        syncFlags();
    });

    router.on('progress', (event) => {
        const percentage = event.detail.progress?.percentage;

        if (typeof percentage === 'number' && pageVisits.size > 0) {
            pageLoading.progress = percentage;
        }
    });

    router.on('error', (event) => {
        const id = event.detail.visitId;

        if (id !== undefined && pageVisits.has(id)) {
            rememberFailure(422, failureMessage(422), lastPageUrl);
        }
    });

    router.on('httpException', (event) => {
        const status = event.detail.response.status;

        if (pageVisits.size > 0) {
            rememberFailure(status, failureMessage(status), lastPageUrl);

            return;
        }

        if (status !== 422 && (mutationVisits.size > 0 || partialVisits.size > 0)) {
            rememberFailure(status, failureMessage(status), window.location.href);
        }
    });

    router.on('networkError', () => {
        const message = 'Koneksi terputus. Periksa jaringan, lalu coba lagi.';

        if (pageVisits.size > 0) {
            rememberFailure(null, message, lastPageUrl);

            return;
        }

        if (mutationVisits.size > 0 || partialVisits.size > 0) {
            rememberFailure(null, message, window.location.href);
        }
    });

    router.on('success', (event) => {
        const id = event.detail.visitId;

        if (id !== undefined && pageVisits.has(id)) {
            pageLoading.failure = null;
        }
    });

    router.on('finish', (event) => {
        release(event.detail.visit.id);
    });

    router.on('location', () => {
        pageVisits.clear();
        partialVisits.clear();
        mutationVisits.clear();
        pageLoading.failure = null;
        syncFlags();
    });
}
