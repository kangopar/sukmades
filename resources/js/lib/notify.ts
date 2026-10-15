import { toast } from 'vue-sonner';

export type ToastTone = 'success' | 'info' | 'warning' | 'danger' | 'error';

const duration: Record<ToastTone, number> = {
    success: 4000,
    info: 5000,
    warning: 6000,
    danger: 6000,
    error: 8000,
};

export function notify(type: ToastTone, message: string): void {
    const options = {
        duration: duration[type],
        closeButton: true,
        class: `suk-toast is-${type}`,
    };

    if (type === 'danger') {
        toast.error(message, options);

        return;
    }

    toast[type](message, options);
}
