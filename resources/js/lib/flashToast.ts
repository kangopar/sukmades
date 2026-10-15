import { router } from '@inertiajs/vue3';
import { notify, type ToastTone } from '@/lib/notify';
import type { FlashToast } from '@/types/ui';

const tones: ToastTone[] = ['success', 'info', 'warning', 'danger', 'error'];

let flashed = false;

function isTone(value: string): value is ToastTone {
    return tones.includes(value as ToastTone);
}

function errorMessage(errors: Record<string, unknown>): string {
    for (const value of Object.values(errors)) {
        if (typeof value === 'string' && value !== '') {
            return value;
        }

        if (Array.isArray(value)) {
            const first = value.find((item) => typeof item === 'string' && item !== '');

            if (typeof first === 'string') {
                return first;
            }
        }
    }

    return 'Data tidak dapat diproses.';
}

export function initializeFlashToast(): void {
    router.on('flash', (event) => {
        const flash = (event as CustomEvent).detail?.flash;
        const data = flash?.toast as Partial<FlashToast> | undefined;

        if (!data?.message || !data.type || !isTone(data.type)) {
            return;
        }

        flashed = true;
        notify(data.type, data.message);
    });

    router.on('error', (event) => {
        if (flashed) {
            flashed = false;

            return;
        }

        const errors = ((event as CustomEvent).detail?.errors ?? {}) as Record<string, unknown>;
        notify('error', errorMessage(errors));
    });

    router.on('httpException', (event) => {
        const response = (event as CustomEvent).detail?.response;
        const method = String(response?.config?.method ?? 'get').toLowerCase();

        if (method === 'get' || method === 'head') {
            return;
        }

        const status = Number(response?.status ?? 0);

        if (status === 419) {
            notify('warning', 'Sesi berakhir. Muat ulang halaman, lalu ulangi aksi.');

            return;
        }

        if (status === 403) {
            notify('error', 'Anda tidak memiliki izin untuk aksi ini.');

            return;
        }

        if (status === 422) {
            notify('error', 'Data tidak dapat diproses.');

            return;
        }

        if (status >= 500) {
            notify('error', 'Terjadi gangguan. Coba lagi.');
        }
    });

    router.on('networkError', () => {
        notify('error', 'Koneksi terputus. Periksa jaringan, lalu coba lagi.');
    });

    router.on('finish', () => {
        flashed = false;
    });
}
