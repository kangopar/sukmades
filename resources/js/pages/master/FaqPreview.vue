<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import SukEditor from '@/components/form/SukEditor.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import type { FormOption } from '@/components/form/types';

const props = defineProps<{
    entry: {
        id: number;
        question: string;
        answer: string;
        category_id: string;
        position: number;
        status: string;
        raw_status: string;
    };
    categories: FormOption[];
    canManage: boolean;
    canPublish: boolean;
}>();

const form = useForm({
    faq_category_id: props.entry.category_id,
    question: props.entry.question,
    answer: props.entry.answer,
    position: String(props.entry.position),
});

function save(): void {
    form.put(`/admin/faq/${props.entry.id}`);
}
</script>

<template>
    <Head :title="entry.question" />
    <Link href="/admin/faq" class="inline-flex min-h-11 items-center">Kembali ke daftar</Link>
    <h1 class="mt-2">{{ entry.question }}</h1>
    <p>Status: {{ entry.status }}. Pratinjau ini hanya untuk pengelola.</p>
    <div class="mt-4 max-w-3xl rounded-xl border p-4" v-html="entry.answer" />
    <form v-if="canManage" class="mt-6 grid max-w-3xl gap-3" @submit.prevent="save">
        <SukField label="Kategori" field-id="kategori-ubah">
            <select id="kategori-ubah" v-model="form.faq_category_id" class="h-11 w-full rounded-md border px-3">
                <option value="">Umum</option>
                <option v-for="option in categories" :key="option.id" :value="option.id">{{ option.label }}</option>
            </select>
        </SukField>
        <SukField label="Pertanyaan" field-id="ubah-pertanyaan" :error="form.errors.question">
            <SukInput id="ubah-pertanyaan" v-model="form.question" />
        </SukField>
        <SukField label="Jawaban" field-id="ubah-jawaban" :error="form.errors.answer">
            <SukEditor v-model="form.answer" />
        </SukField>
        <SukField label="Urutan" field-id="ubah-urut" :error="form.errors.position">
            <SukInput id="ubah-urut" v-model="form.position" type="number" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="form.processing">Simpan</button>
    </form>
    <div v-if="canPublish" class="mt-4 flex flex-wrap gap-2">
        <Link as="button" method="post" :href="`/admin/faq/${entry.id}/terbit`" class="adm-btn">Terbitkan</Link>
        <Link as="button" method="post" :href="`/admin/faq/${entry.id}/turunkan`" class="adm-btn">Turunkan ke draf</Link>
        <Link as="button" method="post" :href="`/admin/faq/${entry.id}/arsip`" class="adm-btn">Arsipkan</Link>
    </div>
</template>
