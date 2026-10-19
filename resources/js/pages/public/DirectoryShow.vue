<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    district: string;
    districtCode: string;
    units: { code: string; name: string; kind: string }[];
}>();

const tones = ['pub-tone-navy', 'pub-tone-teal', 'pub-tone-amber', 'pub-tone-coral'];
</script>

<template>
    <Head :title="district">
        <meta head-key="description" :name="'description'" :content="`Desa dan kelurahan di ${district}.`" />
    </Head>
    <Link href="/direktori" class="inline-flex min-h-11 items-center text-sm font-medium text-[#0F766E]">Kembali ke direktori</Link>
    <h1 class="mt-2 text-3xl font-semibold">{{ district }}</h1>
    <p v-if="units.length === 0" class="mt-6 rounded-xl border border-slate-200 bg-white p-4">Belum ada desa atau kelurahan yang ditampilkan.</p>
    <ul v-else class="mt-6 grid gap-4 md:grid-cols-2">
        <li v-for="(unit, index) in units" :key="unit.code">
            <Link :href="`/direktori/${districtCode}/${unit.code}`" class="pub-card flex min-h-11 flex-col p-5" :class="tones[index % tones.length]">
                <span class="text-sm text-[var(--pub-muted)]">{{ unit.kind }}</span>
                <span class="mt-1 font-semibold text-[var(--pub-heading)]">{{ unit.name }}</span>
            </Link>
        </li>
    </ul>
</template>
