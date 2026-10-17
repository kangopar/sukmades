<script setup lang="ts">
import { router } from '@inertiajs/vue3';

const props = defineProps<{
    mode: 'page' | 'cursor';
    page?: number;
    pageCount?: number;
    from?: number;
    to?: number;
    total?: number;
    pageRows?: number;
    hasPrev: boolean;
    hasNext: boolean;
    links?: {
        current_page?: number;
        last_page?: number;
        first_page_url?: string | null;
        prev_page_url?: string | null;
        next_page_url?: string | null;
        last_page_url?: string | null;
    } | null;
}>();

const emit = defineEmits<{
    first: [];
    prev: [];
    next: [];
    last: [];
}>();

function go(url: string | null | undefined, event: 'first' | 'prev' | 'next' | 'last'): void {
    if (typeof url === 'string' && url !== '') {
        router.visit(url, { preserveState: true, preserveScroll: true });

        return;
    }

    if (event === 'first') {
        emit('first');
    } else if (event === 'prev') {
        emit('prev');
    } else if (event === 'next') {
        emit('next');
    } else {
        emit('last');
    }
}
</script>

<template>
    <div class="suk-pager">
        <p v-if="mode === 'page'">
            Menampilkan {{ from }}–{{ to }} dari {{ total }}
        </p>
        <p v-else>{{ pageRows }} baris pada halaman ini</p>
        <div class="suk-inline">
            <button
                v-if="mode === 'page'"
                type="button"
                class="suk-icon-btn"
                aria-label="Halaman pertama"
                :disabled="(links?.current_page ?? page ?? 1) <= 1"
                @click="go(links?.first_page_url, 'first')"
            >
                <i class="ri-skip-left-line" aria-hidden="true" />
            </button>
            <button
                type="button"
                class="suk-icon-btn"
                aria-label="Halaman sebelumnya"
                :disabled="!hasPrev"
                @click="go(links?.prev_page_url, 'prev')"
            >
                <i class="ri-arrow-left-s-line" aria-hidden="true" />
            </button>
            <span v-if="mode === 'page'">Halaman {{ page }} dari {{ pageCount }}</span>
            <button
                type="button"
                class="suk-icon-btn"
                aria-label="Halaman berikutnya"
                :disabled="!hasNext"
                @click="go(links?.next_page_url, 'next')"
            >
                <i class="ri-arrow-right-s-line" aria-hidden="true" />
            </button>
            <button
                v-if="mode === 'page'"
                type="button"
                class="suk-icon-btn"
                aria-label="Halaman terakhir"
                :disabled="(links?.current_page ?? page ?? 1) >= (links?.last_page ?? pageCount ?? 1)"
                @click="go(links?.last_page_url, 'last')"
            >
                <i class="ri-skip-right-line" aria-hidden="true" />
            </button>
        </div>
    </div>
</template>
