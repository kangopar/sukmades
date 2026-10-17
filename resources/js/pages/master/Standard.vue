<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { pageLoading } from '@/lib/pageLoading';
import SukEditor from '@/components/form/SukEditor.vue';
import SukField from '@/components/form/SukField.vue';
import SukTextarea from '@/components/form/SukTextarea.vue';

type ComponentRow = { position: number; label: string; body: string };

const props = defineProps<{
    service: {
        id: string;
        name: string;
        officer: string;
        sop: string | null;
        decree: string | null;
        recognition: string | null;
    };
    revision: { id: string; number: number; status: string; components: ComponentRow[] } | null;
    catalog: { key: string; label: string }[];
    canUpdate: boolean;
    canCreate: boolean;
    canEditDocuments: boolean;
    canSubmit: boolean;
    canReview: boolean;
    canPublish: boolean;
}>();

const bodies = ref<string[]>(
    props.catalog.map((item, index) => props.revision?.components[index]?.body ?? ''),
);
const note = ref('');
const form = useForm({
    complaint_officer: props.service.officer,
    sop: null as File | null,
    complaint_decree: null as File | null,
    recognition: null as File | null,
});

const statusLabel: Record<string, string> = {
    draft: 'Draf',
    submitted: 'Diajukan',
    revision_requested: 'Perlu revisi',
    approved: 'Disetujui',
    published: 'Terbit',
    archived: 'Arsip',
};

const showStatusActions = computed(() => {
    const status = props.revision?.status;

    if (status === 'published') {
        return props.canCreate;
    }

    if (status === 'draft' || status === 'revision_requested') {
        return props.canSubmit;
    }

    if (status === 'submitted') {
        return props.canReview;
    }

    return status === 'approved' && props.canPublish;
});

const textLocked = computed(
    () =>
        !props.canUpdate ||
        (props.revision !== null && !['draft', 'revision_requested'].includes(props.revision.status)),
);

function fileOf(event: Event): File | null {
    const target = event.target;

    return target instanceof HTMLInputElement ? target.files?.[0] ?? null : null;
}

function save(): void {
    form.transform((data) => {
        const next: Record<string, unknown> = { ...data };

        if (!textLocked.value) {
            next.components = bodies.value;
        }

        if (!props.canEditDocuments) {
            delete next.complaint_officer;
        }

        (['sop', 'complaint_decree', 'recognition'] as const).forEach((key) => {
            if (next[key] == null) {
                delete next[key];
            }
        });

        return next;
    }).put(`/admin/standar/${props.service.id}`, {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head :title="service.name" />
    <div class="admin-page-head">
        <div>
            <h1>{{ service.name }}</h1>
            <p v-if="revision">Revisi {{ revision.number }} · {{ statusLabel[revision.status] ?? revision.status }}</p>
            <p v-else>Belum ada revisi. Simpan membuat draf.</p>
        </div>
        <Link href="/admin/layanan" class="adm-btn-warning ml-auto self-start"><i class="ri-arrow-left-line" aria-hidden="true" /> Kembali</Link>
    </div>
    <div v-if="showStatusActions" class="mb-4 flex flex-wrap items-center gap-2">
        <button v-if="canCreate && revision?.status === 'published'" class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/revisi-standar/${revision.id}/buka`)">
            Buat revisi baru
        </button>
        <button v-if="canSubmit && revision && ['draft', 'revision_requested'].includes(revision.status)" class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/revisi-standar/${revision.id}/ajukan`)">
            Ajukan
        </button>
        <button v-if="canReview && revision?.status === 'submitted'" class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/revisi-standar/${revision.id}/tinjau`, { decision: 'approve', review_note: note })">
            Setujui
        </button>
        <button v-if="canReview && revision?.status === 'submitted'" class="adm-btn-soft" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/revisi-standar/${revision.id}/tinjau`, { decision: 'revision', review_note: note })">
            Minta revisi
        </button>
        <button v-if="canPublish && revision?.status === 'approved'" class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="router.post(`/admin/revisi-standar/${revision.id}/terbit`)">
            Publikasikan
        </button>
    </div>
    <SukField v-if="canReview && revision?.status === 'submitted'" label="Catatan" field-id="catatan-tinjauan">
        <SukTextarea id="catatan-tinjauan" v-model="note" :maxlength="2000" />
    </SukField>
    <p v-if="revision?.status === 'published'">
        Versi terbit tidak diubah di tempat. Buat revisi baru untuk membuka draf.
    </p>
    <p v-else-if="revision?.status === 'draft' || revision?.status === 'revision_requested' || revision === null">
        Simpan menyimpan draf. Pengajuan dilakukan Admin Desa. Penerbitan menunggu tinjauan dan belum ditugaskan ke peran.
    </p>
    <p v-else-if="revision?.status === 'submitted'">
        Naskah sudah diajukan. Reviewer menyetujui atau meminta revisi.
    </p>
    <p v-else-if="revision?.status === 'approved'">
        Naskah disetujui. Penerbitan belum ditugaskan ke peran.
    </p>
    <p v-else-if="textLocked && revision">
        Versi ini sudah diajukan atau terbit. Buat revisi baru untuk mengubah komponen standar.
    </p>
    <form class="suk-form" @submit.prevent="save">
        <section v-for="(item, index) in catalog" :key="item.key" class="mb-4">
            <h2>{{ index + 1 }}. {{ item.label }}</h2>
            <SukEditor v-model="bodies[index]" :readonly="textLocked" />
        </section>
        <SukField label="Petugas pengaduan" field-id="standar-petugas" :error="form.errors.complaint_officer">
            <SukEditor v-model="form.complaint_officer" :readonly="!canEditDocuments" />
        </SukField>
        <SukField label="SK pengaduan (PDF)" field-id="standar-sk" :error="form.errors.complaint_decree">
            <p v-if="service.decree">Berkas saat ini: {{ service.decree }}</p>
            <p v-else-if="!canEditDocuments">Belum ada berkas.</p>
            <input v-if="canEditDocuments" id="standar-sk" class="suk-input" type="file" accept="application/pdf" @change="form.complaint_decree = fileOf($event)" />
        </SukField>
        <SukField label="SOP (PDF)" field-id="standar-sop" :error="form.errors.sop">
            <p v-if="service.sop">Berkas saat ini: {{ service.sop }}</p>
            <p v-else-if="!canEditDocuments">Belum ada berkas.</p>
            <input v-if="canEditDocuments" id="standar-sop" class="suk-input" type="file" accept="application/pdf" @change="form.sop = fileOf($event)" />
        </SukField>
        <SukField label="Rekognisi (PDF atau gambar)" field-id="standar-rekognisi" :error="form.errors.recognition">
            <p v-if="service.recognition">Berkas saat ini: {{ service.recognition }}</p>
            <p v-else-if="!canEditDocuments">Belum ada berkas.</p>
            <input v-if="canEditDocuments" id="standar-rekognisi" class="suk-input" type="file" accept="application/pdf,image/jpeg,image/png,image/webp" @change="form.recognition = fileOf($event)" />
        </SukField>
        <button v-if="canUpdate || canEditDocuments" class="adm-btn" type="submit" :disabled="form.processing">Simpan</button>
    </form>
</template>
