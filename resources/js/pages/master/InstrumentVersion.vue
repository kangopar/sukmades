<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type Option = { position: number; label: string; icon_key: string; normalized_score: string };
type Question = { id: string; prompt: string; direction: string; options: Option[] };

defineProps<{
    version: {
        id: string;
        family: string;
        status: string;
        verification: string;
        source_note: string;
        lowest_score_requires_reason: boolean;
        reason_max_length: number;
        weight: string | null;
        elements: { label: string; weight: string | null; questions: Question[] }[];
    };
    canEdit: boolean;
}>();
</script>

<template>
    <Head :title="version.family" />
    <Link href="/admin/instrumen" class="adm-back"><i class="ri-arrow-left-line" aria-hidden="true" /> Kembali</Link>
    <h1>{{ version.family }} versi {{ version.id }}</h1>
    <p>{{ version.source_note }}</p>
    <p>Status versi {{ version.status }}. Verifikasi {{ version.verification }}. Bobot {{ version.weight ?? 'belum ditetapkan' }}.</p>
    <p v-if="version.lowest_score_requires_reason">Skor normalisasi terendah mewajibkan alasan, paling panjang {{ version.reason_max_length }} karakter.</p>
    <article v-for="element in version.elements" :key="element.label">
        <h2>{{ element.label }}</h2>
        <section v-for="question in element.questions" :key="question.id">
            <h3>{{ question.prompt }}</h3>
            <p>Arah skor: {{ question.direction }}</p>
            <ol>
                <li v-for="option in question.options" :key="option.position">
                    <i :class="option.icon_key" aria-hidden="true" />
                    {{ option.label }} · skor {{ option.normalized_score }}
                </li>
            </ol>
        </section>
    </article>
    <p v-if="!canEdit">Versi ini tidak dapat diubah dari halaman ini.</p>
</template>
