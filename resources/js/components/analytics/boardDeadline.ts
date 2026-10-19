export const BOARD_WAIT_MS = 200_000;

export type OpenCycle = { key: string; deadline: number };

/**
 * Satu siklus terbuka untuk papan, dan satu untuk muatan awal.
 * Meninggalkan halaman saat siklus masih menunggu mempertahankan deadline
 * agar remount konteks yang sama memakai sisa waktu. Siap atau papan sudah
 * ada menutup siklus. Siklus baru, termasuk kembali setelah selesai, membuat
 * deadline baru. Polling tidak memanggil restart. Mode dan token, termasuk
 * versi di dalam token, masuk ke kunci sehingga dasbor dan laporan tidak
 * berbagi deadline.
 */
let boardCycle: OpenCycle | null = null;
let deferredCycle: OpenCycle | null = null;

export function cycleKey(mode: string, token: string): string {
    return `${mode}|${token}`;
}

export function isExpired(deadline: number, now: number): boolean {
    return now >= deadline;
}

export function contextStillCurrent(activeGeneration: number, seenGeneration: number, activeToken: string, seenToken: string): boolean {
    return activeGeneration === seenGeneration && activeToken === seenToken;
}

function open(slot: OpenCycle | null, key: string, now: number, wait: number): { slot: OpenCycle; deadline: number } {
    if (slot && slot.key === key) {
        return { slot, deadline: slot.deadline };
    }

    const next = { key, deadline: now + wait };

    return { slot: next, deadline: next.deadline };
}

export function openBoardCycle(key: string, now: number, wait = BOARD_WAIT_MS): number {
    const next = open(boardCycle, key, now, wait);
    boardCycle = next.slot;

    return next.deadline;
}

export function restartBoardCycle(key: string, now: number, wait = BOARD_WAIT_MS): number {
    boardCycle = { key, deadline: now + wait };

    return boardCycle.deadline;
}

export function closeBoardCycle(key: string): void {
    if (boardCycle?.key === key) {
        boardCycle = null;
    }
}

export function peekBoardCycle(): OpenCycle | null {
    return boardCycle ? { ...boardCycle } : null;
}

export function openDeferredCycle(key: string, now: number, wait = BOARD_WAIT_MS): number {
    const next = open(deferredCycle, key, now, wait);
    deferredCycle = next.slot;

    return next.deadline;
}

export function restartDeferredCycle(key: string, now: number, wait = BOARD_WAIT_MS): number {
    deferredCycle = { key, deadline: now + wait };

    return deferredCycle.deadline;
}

export function closeDeferredCycle(key: string): void {
    if (deferredCycle?.key === key) {
        deferredCycle = null;
    }
}

export function peekDeferredCycle(): OpenCycle | null {
    return deferredCycle ? { ...deferredCycle } : null;
}

export function resetCyclesForTests(): void {
    boardCycle = null;
    deferredCycle = null;
}
