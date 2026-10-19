<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukTextarea from '@/components/form/SukTextarea.vue';
import type { FormOption } from '@/components/form/types';
import { pageLoading } from '@/lib/pageLoading';

type EventRow = { id: string; kind: string; from: string; to: string; note: string; actor: string; at: string };
type Task = {
    id: string;
    title: string;
    detail: string;
    status: string;
    status_label: string;
    priority: string;
    territory: string;
    assignee: string;
    assignee_id: string;
    verifier: string;
    due_on: string;
    overdue: boolean;
    lock_version: number;
    reopen_reason: string;
    timeline: EventRow[];
    files: { id: string; name: string }[];
    linked: { id: string; kind: string; status: string }[];
};

const props = defineProps<{
    task: Task;
    people: FormOption[];
    verifiers: FormOption[];
    cases: FormOption[];
    canCreate: boolean;
    canUpdate: boolean;
    canVerify: boolean;
    canReopen: boolean;
    isSuper: boolean;
}>();

const assignee = ref(props.task.assignee_id);
const verifier = ref('');
const linked = ref('');
const progress = useForm({ lock_version: props.task.lock_version, note: '' });
const statusForm = useForm({
    lock_version: props.task.lock_version,
    status: '',
    assignee_id: null as number | null,
    verifier_id: null as number | null,
    note: '',
    override_reason: '',
    case_ids: [] as number[],
});
const evidence = useForm<{ file: File | null }>({ file: null });

function postStatus(status: string): void {
    statusForm.lock_version = props.task.lock_version;
    statusForm.status = status;
    statusForm.assignee_id = assignee.value === '' ? null : Number(assignee.value);
    statusForm.verifier_id = verifier.value === '' ? null : Number(verifier.value);
    statusForm.note = status === 'reopened' ? statusForm.note : progress.note;
    statusForm.case_ids = linked.value === '' ? [] : [Number(linked.value)];
    statusForm.post(`/admin/tindak-lanjut/${props.task.id}/status`);
}

function saveProgress(): void {
    progress.lock_version = props.task.lock_version;
    progress.post(`/admin/tindak-lanjut/${props.task.id}/progres`);
}

function upload(event: Event): void {
    const input = event.target as HTMLInputElement;
    evidence.file = input.files?.[0] ?? null;
    if (evidence.file) {
        evidence.post(`/admin/tindak-lanjut/${props.task.id}/bukti`);
    }
}
</script>

<template>
    <Head :title="task.title" />
    <p><Link href="/admin/tindak-lanjut">Kembali ke daftar</Link></p>
    <h1>{{ task.title }}</h1>
    <p v-if="task.overdue">Terlambat</p>
    <dl>
        <dt>Status</dt>
        <dd>{{ task.status_label }}</dd>
        <dt>Unit layanan</dt>
        <dd>{{ task.territory }}</dd>
        <dt>Prioritas</dt>
        <dd>{{ task.priority }}</dd>
        <dt>Tenggat (WIB)</dt>
        <dd>{{ task.due_on || 'Belum diisi' }}</dd>
        <dt>PIC</dt>
        <dd>{{ task.assignee || 'Belum ditugaskan' }}</dd>
        <dt>Verifikator</dt>
        <dd>{{ task.verifier || 'Belum ditunjuk' }}</dd>
        <dt>Uraian</dt>
        <dd>{{ task.detail }}</dd>
        <dt v-if="task.reopen_reason">Alasan dibuka kembali</dt>
        <dd v-if="task.reopen_reason">{{ task.reopen_reason }}</dd>
    </dl>
    <h2>Case terkait</h2>
    <p v-if="task.linked.length === 0">Belum ada case.</p>
    <ul v-else>
        <li v-for="item in task.linked" :key="item.id">{{ item.kind }} · {{ item.status }}</li>
    </ul>
    <h2>Bukti</h2>
    <p v-if="task.files.length === 0">Belum ada bukti.</p>
    <ul v-else>
        <li v-for="file in task.files" :key="file.id">
            <a :href="`/admin/tindak-lanjut/${task.id}/berkas/${file.id}`">{{ file.name }}</a>
        </li>
    </ul>
    <form v-if="canUpdate && task.status !== 'completed'" class="suk-form" @change="upload">
        <SukField label="Unggah bukti" field-id="bukti-berkas" :error="evidence.errors.file">
            <input id="bukti-berkas" class="suk-input" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" />
        </SukField>
    </form>
    <h2>Linimasa</h2>
    <p v-if="task.timeline.length === 0">Belum ada aktivitas.</p>
    <ol v-else>
        <li v-for="item in task.timeline" :key="item.id">
            {{ item.at }} · {{ item.actor }} · {{ item.to || item.kind }}
            <span v-if="item.note"> — {{ item.note }}</span>
        </li>
    </ol>
    <form v-if="canUpdate && task.status !== 'completed'" class="suk-form" @submit.prevent="saveProgress">
        <SukField label="Catatan progres" field-id="tugas-catatan" :error="progress.errors.note">
            <SukTextarea id="tugas-catatan" v-model="progress.note" :maxlength="2000" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="pageLoading.mutating || progress.processing">Simpan catatan</button>
    </form>
    <form class="suk-form" @submit.prevent>
        <SukField v-if="canCreate && (task.status === 'open' || task.status === 'reopened')" label="PIC" field-id="tugas-pic" :error="statusForm.errors.assignee_id">
            <SukCombobox v-model="assignee" :options="people" label="PIC" />
        </SukField>
        <SukField v-if="canUpdate && task.status === 'in_progress'" label="Verifikator" field-id="tugas-verifikator" :error="statusForm.errors.verifier_id">
            <SukCombobox v-model="verifier" :options="verifiers" label="Verifikator" />
        </SukField>
        <SukField v-if="canCreate" label="Tautkan case" field-id="tugas-case">
            <SukCombobox v-model="linked" :options="cases" label="Case" />
        </SukField>
        <SukField v-if="isSuper && canVerify && task.status === 'pending_verification'" label="Alasan override" field-id="tugas-override" :error="statusForm.errors.override_reason">
            <SukTextarea id="tugas-override" v-model="statusForm.override_reason" :maxlength="2000" />
        </SukField>
        <SukField v-if="canReopen && task.status === 'completed'" label="Alasan pembukaan ulang" field-id="tugas-buka" :error="statusForm.errors.note">
            <SukTextarea id="tugas-buka" v-model="statusForm.note" :maxlength="2000" />
        </SukField>
        <button v-if="canCreate && (task.status === 'open' || task.status === 'reopened')" class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="postStatus('assigned')">
            Tugaskan
        </button>
        <button v-if="canUpdate && (task.status === 'assigned' || task.status === 'reopened')" class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="postStatus('in_progress')">
            Mulai proses
        </button>
        <button v-if="canUpdate && task.status === 'in_progress'" class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="postStatus('pending_verification')">
            Ajukan verifikasi
        </button>
        <button v-if="canVerify && task.status === 'pending_verification'" class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="postStatus('completed')">
            Selesaikan
        </button>
        <button v-if="canReopen && task.status === 'completed'" class="adm-btn-soft" type="button" :disabled="pageLoading.mutating" @click="postStatus('reopened')">
            Buka kembali
        </button>
    </form>
</template>
