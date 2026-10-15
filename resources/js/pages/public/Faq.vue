<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { faqItems } from '@/data/demo';
</script>

<template>
    <Head title="FAQ" />
    <h1 class="text-3xl font-semibold">Pertanyaan yang sering diajukan</h1>
    <div class="mt-6 max-w-3xl space-y-3">
        <details
            v-for="item in faqItems"
            :key="item.question"
            class="rounded-xl border border-slate-200 bg-white p-4"
            open
        >
            <summary class="min-h-11 cursor-pointer font-medium">
                {{ item.question }}
            </summary>
            <p class="mt-2 text-sm leading-6">{{ item.answer }}</p>
        </details>
    </div>
</template>
