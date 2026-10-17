<script setup lang="ts">
import PageLoading from '@/components/PageLoading.vue';
import { Toaster } from '@/components/ui/sonner';
import { pageLoading } from '@/lib/pageLoading';
</script>

<template>
    <div class="page-loading-host min-h-screen bg-[#eef0f6] text-[#1c1f24]" :aria-busy="pageLoading.visible || pageLoading.partial">
        <PageLoading />
        <slot />
        <Toaster />
    </div>
</template>
