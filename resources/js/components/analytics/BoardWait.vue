<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { systemClock } from '@/components/analytics/boardClock';
import { useBoardWait } from '@/components/analytics/useBoardWait';

const props = defineProps<{
    state: string;
    token: string;
    mode: string;
}>();

const page = usePage();
const { notice, showRetry, retry } = useBoardWait(props, {
    clock: systemClock,
    router,
    readToken: () => String(page.props.filter_token ?? ''),
    readBoard: () => page.props.papan as { state?: string } | undefined,
});
</script>

<template>
    <div>
        <span class="sr-only">Pembaruan angka mengikuti filter yang sedang terbuka.</span>
        <p v-if="notice" role="alert">{{ notice }}</p>
        <button v-if="showRetry" type="button" class="analytic-btn analytic-compact-btn" @click="retry">Coba lagi</button>
    </div>
</template>
