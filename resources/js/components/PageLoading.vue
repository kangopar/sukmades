<script setup lang="ts">
import { computed, onMounted, onUnmounted, watch } from 'vue';
import { pageLoading, retryPageLoad } from '@/lib/pageLoading';

const barStyle = computed(() => (
    pageLoading.progress > 0
        ? { width: `${Math.min(pageLoading.progress, 100)}%` }
        : undefined
));

const busy = computed(() => pageLoading.visible || pageLoading.partial || pageLoading.mutating);

function markBusy(value: boolean): void {
    document.body.setAttribute('aria-busy', value ? 'true' : 'false');
}

onMounted(() => {
    markBusy(busy.value);
});

watch(busy, markBusy);

onUnmounted(() => {
    document.body.removeAttribute('aria-busy');
});
</script>

<template>
    <p
        v-if="pageLoading.partial && !pageLoading.visible"
        class="page-loading-partial"
        role="status"
    >
        Memuat data…
    </p>
    <div
        v-if="pageLoading.failure && !pageLoading.visible"
        class="page-loading-error"
        role="alert"
    >
        <p>{{ pageLoading.failure.message }}</p>
        <button type="button" class="page-loading-retry" @click="retryPageLoad">
            Coba lagi
        </button>
    </div>
    <div
        v-if="pageLoading.visible"
        class="page-loading"
        role="status"
        aria-live="polite"
    >
        <span
            class="page-loading__bar"
            :class="{ 'is-known': pageLoading.progress > 0 }"
            :style="barStyle"
            aria-hidden="true"
        />
        <p class="page-loading__mark">SUKMADES</p>
        <p class="page-loading__label">Memuat halaman…</p>
    </div>
</template>
