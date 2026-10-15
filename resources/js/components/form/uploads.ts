import type { UploadItem } from '@/components/form/types';

const timers = new Map<string, number>();

export function appendUploads(
    data: FormData,
    field: string,
    items: UploadItem[],
): void {
    items.forEach((item, index) => {
        data.append(`${field}[${index}]`, item.file, item.file.name);
    });
}

export function revokeUpload(item: UploadItem | null): void {
    if (!item) {
        return;
    }

    const timer = timers.get(item.id);

    if (timer !== undefined) {
        window.clearInterval(timer);
        timers.delete(item.id);
    }

    if (item.previewUrl) {
        URL.revokeObjectURL(item.previewUrl);
        item.previewUrl = null;
    }
}

export function startDemoProgress(item: UploadItem): void {
    const existing = timers.get(item.id);

    if (existing !== undefined) {
        window.clearInterval(existing);
    }

    const timer = window.setInterval(() => {
        item.progress = Math.min(100, item.progress + 25);

        if (item.progress >= 100) {
            window.clearInterval(timer);
            timers.delete(item.id);
        }
    }, 180);

    timers.set(item.id, timer);
}
