<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PublicLogo from '@/components/public/PublicLogo.vue';
import { Toaster } from '@/components/ui/sonner';
import { pageLoading } from '@/lib/pageLoading';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="page-loading-host flex min-h-svh flex-col bg-[#f3f3f9] px-4 py-8 text-[#495057] dark:bg-background dark:text-foreground" :aria-busy="pageLoading.visible || pageLoading.partial">
        <div class="mx-auto flex w-full max-w-[460px] flex-1 flex-col items-center justify-center">
            <Link :href="home()" class="mb-6" aria-label="SUKMADES">
                <PublicLogo />
            </Link>
            <section class="w-full rounded bg-white shadow-[0_1px_2px_rgba(56,65,74,0.15)] dark:bg-card">
                <div class="px-6 py-8 sm:px-8">
                    <h1 class="text-[15px] font-semibold">{{ title }}</h1>
                    <p class="mt-1 mb-6 text-[13px] text-[#878a99]">{{ description }}</p>
                    <slot />
                </div>
            </section>
            <p class="mt-6 text-center text-[13px] text-[#878a99]">
                Survei kepuasan masyarakat atas layanan pemerintahan desa.
            </p>
        </div>
        <Toaster />
    </div>
</template>
