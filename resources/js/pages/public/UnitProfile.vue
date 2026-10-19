<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    district: string;
    districtCode: string;
    unit: { code: string; name: string; kind: string };
    services: { code: string; name: string; path: string; survey: string | null }[];
}>();

const tones = ['pub-tone-navy', 'pub-tone-teal', 'pub-tone-amber', 'pub-tone-coral'];
</script>

<template>
    <Head :title="unit.name">
        <meta head-key="description" name="description" :content="`Layanan ${unit.kind} ${unit.name}, Kecamatan ${district}.`" />
    </Head>
    <Link :href="`/direktori/${districtCode}`" class="inline-flex min-h-11 items-center text-sm font-medium text-[var(--pub-success)]">Kembali ke kecamatan</Link>
    <p class="mt-4">
        <span class="pub-badge">{{ unit.kind }}</span>
    </p>
    <h1 class="mt-3 text-3xl font-semibold">{{ unit.name }}</h1>
    <p class="mt-2 text-sm text-[var(--pub-muted)]">Kecamatan {{ district }}</p>
    <section class="mt-8">
        <h2 class="text-2xl font-semibold">Daftar layanan</h2>
        <p class="mt-1 text-sm text-[var(--pub-muted)]">{{ services.length }} layanan tersedia</p>
        <p v-if="services.length === 0" class="pub-card mt-4 p-4">Belum ada layanan yang standarnya diterbitkan di {{ unit.kind.toLowerCase() }} ini.</p>
        <ul v-else class="mt-4 grid gap-4">
            <li v-for="(service, index) in services" :key="service.path || service.code">
                <Link :href="service.path" class="pub-card flex min-h-11 flex-wrap items-center justify-between gap-3 p-4" :class="tones[index % tones.length]">
                    <span class="font-medium text-[var(--pub-heading)]">{{ service.name }}</span>
                    <span v-if="service.survey" class="pub-badge" :class="service.survey === 'Survei aktif' ? 'pub-status-open' : 'pub-status-closed'">{{ service.survey }}</span>
                </Link>
            </li>
        </ul>
    </section>
</template>
