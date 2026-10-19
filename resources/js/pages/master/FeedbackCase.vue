<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukTextarea from '@/components/form/SukTextarea.vue';
import type { FormOption } from '@/components/form/types';
import { pageLoading } from '@/lib/pageLoading';

type Detail = {
    id: string;
    status: string;
    status_label: string;
    category: string;
    category_label: string;
    priority: string;
    priority_label: string;
    territory: string;
    service: string;
    configuration: string;
    family: string;
    version: string;
    question: string;
    text: string;
    receipt: string;
    submitted_at: string;
    source_invalidated: boolean;
    note: string;
    assignee_id: string;
    assignee: string;
    follow_up_id: string;
    follow_up: string;
    identity: string;
};

const props = defineProps<{
    title: string;
    path: string;
    item: Detail;
    statuses: FormOption[];
    categories: FormOption[];
    priorities: FormOption[];
    followUps: FormOption[];
    assignees: FormOption[];
    canTriage: boolean;
    canAssign: boolean;
}>();

const form = useForm({
    status: props.item.status,
    category: props.item.category,
    priority: props.item.priority,
    note: props.item.note,
    assignee_id: props.item.assignee_id,
    follow_up_id: props.item.follow_up_id,
});

function save(): void {
    form
        .transform((data) => ({
            ...data,
            category: data.category || null,
            assignee_id: props.canAssign && data.assignee_id !== '' ? Number(data.assignee_id) : null,
            follow_up_id: data.follow_up_id !== '' ? Number(data.follow_up_id) : null,
        }))
        .post(`${props.path}/${props.item.id}`);
}
</script>

<template>
    <Head :title="title" />
    <p><Link :href="path">Kembali ke daftar</Link></p>
    <h1>{{ title }}</h1>
    <p v-if="item.source_invalidated">Sumber dibatalkan</p>
    <dl>
        <dt>Unit layanan</dt>
        <dd>{{ item.territory }}</dd>
        <dt>Layanan</dt>
        <dd>{{ item.service }}</dd>
        <dt>Konfigurasi</dt>
        <dd>{{ item.configuration }}</dd>
        <dt>Keluarga</dt>
        <dd>{{ item.family }}</dd>
        <dt>Versi</dt>
        <dd>{{ item.version }}</dd>
        <dt>Pertanyaan</dt>
        <dd>{{ item.question }}</dd>
        <dt>Teks asli</dt>
        <dd>{{ item.text }}</dd>
        <dt>Resi</dt>
        <dd>{{ item.receipt }}</dd>
        <dt>Waktu</dt>
        <dd>{{ item.submitted_at }}</dd>
        <dt>Identitas</dt>
        <dd>{{ item.identity }}</dd>
        <dt>Status</dt>
        <dd>{{ item.status_label }}</dd>
        <dt>Petugas</dt>
        <dd>{{ item.assignee || 'Belum ditugaskan' }}</dd>
        <dt>Tindak lanjut</dt>
        <dd>{{ item.follow_up || 'Belum ditautkan' }}</dd>
    </dl>
    <form v-if="canTriage" class="suk-form" @submit.prevent="save">
        <SukField label="Status" field-id="case-status" :error="form.errors.status">
            <SukCombobox id="case-status" v-model="form.status" :options="statuses" label="Status" />
        </SukField>
        <SukField label="Kategori" field-id="case-kategori" :error="form.errors.category">
            <SukCombobox id="case-kategori" v-model="form.category" :options="categories" label="Kategori" />
        </SukField>
        <SukField label="Prioritas" field-id="case-prioritas" :error="form.errors.priority">
            <SukCombobox id="case-prioritas" v-model="form.priority" :options="priorities" label="Prioritas" />
        </SukField>
        <SukField label="Catatan penanganan" field-id="case-catatan" :error="form.errors.note">
            <SukTextarea id="case-catatan" v-model="form.note" :maxlength="2000" />
        </SukField>
        <SukField label="Tindak lanjut" field-id="case-tindak" :error="form.errors.follow_up_id">
            <SukCombobox id="case-tindak" v-model="form.follow_up_id" :options="followUps" label="Tindak lanjut" />
        </SukField>
        <SukField v-if="canAssign" label="Petugas" field-id="case-petugas" :error="form.errors.assignee_id">
            <SukCombobox id="case-petugas" v-model="form.assignee_id" :options="assignees" label="Petugas" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="pageLoading.mutating || form.processing">Simpan penanganan</button>
    </form>
</template>
