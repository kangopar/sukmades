<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type Score = {
    name: string;
    year: number;
    territory: string;
    score: string | null;
    valid_submissions: number;
    unique_respondents: number;
    excluded: number;
    reason: string | null;
};

defineProps<{
    service: {
        name: string;
        slug: string;
        category: string;
        district: string;
        districtCode: string;
        unit: { code: string; name: string; kind: string };
        survey: string | null;
        year: number;
        components: { label: string; body: string }[];
        extras: { label: string; text: string; href: string | null; fileName: string | null }[];
        scores: { ipkp: Score; ipak: Score };
    };
}>();

const tones = ['pub-tone-navy', 'pub-tone-teal', 'pub-tone-amber', 'pub-tone-coral'];

function scoreText(value: string | null): string {
    return value === null ? '—' : value.replace('.', ',');
}
</script>

<template>
    <Head :title="service.name">
        <meta head-key="description" name="description" :content="`Standar pelayanan ${service.name} di ${service.unit.name}.`" />
    </Head>
    <nav class="text-sm text-[var(--pub-muted)]" aria-label="Jejak">
        <Link href="/" class="inline-flex min-h-11 items-center text-[var(--pub-link)]">Beranda</Link>
        <span aria-hidden="true"> / </span>
        <Link :href="`/direktori/${service.districtCode}`" class="inline-flex min-h-11 items-center text-[var(--pub-link)]">{{ service.district }}</Link>
        <span aria-hidden="true"> / </span>
        <Link :href="`/direktori/${service.districtCode}/${service.unit.code}`" class="inline-flex min-h-11 items-center text-[var(--pub-link)]">{{ service.unit.name }}</Link>
        <span aria-hidden="true"> / </span>
        <span>{{ service.name }}</span>
    </nav>
    <h1 class="mt-3 text-3xl font-semibold">{{ service.name }}</h1>
    <div class="mt-3 flex flex-wrap items-center gap-2">
        <span class="pub-badge pub-tone-navy">{{ service.unit.kind }} {{ service.unit.name }}</span>
        <span v-if="service.category" class="pub-badge pub-tone-teal">{{ service.category }}</span>
        <span v-if="service.survey" class="pub-badge" :class="service.survey === 'Survei aktif' ? 'pub-status-open' : 'pub-status-closed'">{{ service.survey }}</span>
    </div>

    <section class="mt-8">
        <h2 class="text-2xl font-semibold">Hasil survei layanan</h2>
        <p class="mt-2 max-w-3xl text-sm leading-6 text-[var(--pub-muted)]">
            Skor {{ service.year }} dihitung dari jawaban yang sudah tersimpan. Konfigurasi yang belum mencapai target responden tidak masuk skor.
        </p>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <article v-for="(item, index) in [service.scores.ipkp, service.scores.ipak]" :key="item.name" class="pub-card p-4" :class="tones[index]">
                <h3 class="text-sm text-[var(--pub-muted)]">{{ item.name }} {{ item.year }}</h3>
                <p class="mt-2 text-4xl font-semibold text-[var(--pub-heading)]">{{ scoreText(item.score) }}</p>
                <p v-if="item.reason" class="mt-2 text-sm leading-6">{{ item.reason }}</p>
                <dl v-else class="mt-3 grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="text-[var(--pub-muted)]">Pengiriman valid</dt>
                        <dd class="text-xl font-semibold">{{ item.valid_submissions }}</dd>
                    </div>
                    <div>
                        <dt class="text-[var(--pub-muted)]">Responden unik</dt>
                        <dd class="text-xl font-semibold">{{ item.unique_respondents }}</dd>
                    </div>
                </dl>
            </article>
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-2xl font-semibold">Standar pelayanan</h2>
        <div class="mt-4 grid gap-4">
            <article v-for="(component, index) in service.components" :key="component.label" class="pub-card p-4" :class="tones[index % tones.length]">
                <h3 class="font-semibold text-[var(--pub-heading)]">{{ component.label }}</h3>
                <div v-if="component.body" class="mt-2 text-sm leading-6" v-html="component.body" />
                <p v-else class="mt-2 text-sm text-[var(--pub-muted)]">Belum diisi.</p>
            </article>
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-2xl font-semibold">Data tambahan layanan</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <article v-for="(extra, index) in service.extras" :key="extra.label" class="pub-card p-4" :class="tones[index % tones.length]">
                <h3 class="font-semibold text-[var(--pub-heading)]">{{ extra.label }}</h3>
                <p v-if="extra.text" class="mt-2 text-sm leading-6">{{ extra.text }}</p>
                <a v-if="extra.href" :href="extra.href" class="mt-3 inline-flex min-h-11 items-center font-medium text-[var(--pub-link)]" target="_blank" rel="noopener">
                    Unduh<span v-if="extra.fileName"> {{ extra.fileName }}</span>
                </a>
                <p v-else-if="!extra.text" class="mt-2 text-sm text-[var(--pub-muted)]">Belum diisi.</p>
            </article>
        </div>
    </section>
</template>
