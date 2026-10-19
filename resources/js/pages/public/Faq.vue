<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{
    items: { id: number; category: string; question: string; answer: string }[];
}>();
</script>

<template>
    <Head title="FAQ">
        <meta
            head-key="description"
            name="description"
            content="Pertanyaan yang sudah diterbitkan tentang survei kepuasan masyarakat desa di Kabupaten Banyuwangi."
        />
    </Head>
    <h1 class="text-3xl font-semibold">Pertanyaan yang sering diajukan</h1>
    <p v-if="items.length === 0" class="mt-6 max-w-3xl rounded-xl border border-slate-200 bg-white p-4">
        Belum ada pertanyaan yang diterbitkan.
    </p>
    <div v-else class="mt-6 max-w-3xl space-y-3">
        <details v-for="item in items" :key="item.id" class="rounded-xl border border-slate-200 bg-white p-4">
            <summary class="min-h-11 cursor-pointer font-medium">{{ item.question }}</summary>
            <p class="mt-2 text-xs text-slate-500">{{ item.category }}</p>
            <div class="mt-2 text-sm leading-6" v-html="item.answer" />
        </details>
    </div>
</template>
