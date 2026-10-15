<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
import AdminState from '@/components/admin/AdminState.vue';
import FormFill from '@/components/catalog/form/FormFill.vue';
import FormLayouts from '@/components/catalog/form/FormLayouts.vue';
import FormWizard from '@/components/catalog/form/FormWizard.vue';
import {
    emptyForm,
    exampleForm,
    type DemoFormModel,
} from '@/components/form/types';
import { maskedNik, validateForm } from '@/components/form/validateForm';
import { revokeUpload } from '@/components/form/uploads';
import { useAdminSession } from '@/composables/useAdminSession';
import { canOpen } from '@/data/adminDemo';

const { state, role } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'komponen'));
const tab = ref<'isi' | 'letak' | 'langkah'>('isi');
const model = reactive<DemoFormModel>(emptyForm());
const errors = ref<Record<string, string>>({});
const summary = ref('');
const tried = ref(false);

function release(): void {
    revokeUpload(model.attachment);
    revokeUpload(model.avatar);
    model.files.forEach(revokeUpload);
}

function fillExample(): void {
    release();
    Object.assign(model, exampleForm());
    errors.value = {};
    summary.value = '';
    tried.value = false;
}

function resetForm(): void {
    release();
    Object.assign(model, emptyForm());
    errors.value = {};
    summary.value = '';
    tried.value = false;
}

function runValidation(): boolean {
    tried.value = true;
    errors.value = validateForm(model);
    summary.value = '';

    return Object.keys(errors.value).length === 0;
}

function submitDemo(): void {
    if (!runValidation()) {
        summary.value = 'Validasi demo gagal. Data tidak dikirim.';

        return;
    }

    summary.value = [
        'Status: demo, tidak disimpan di server.',
        `Nama: ${model.fullName.trim()}`,
        `Email: ${model.email.trim()}`,
        `NIK: ${maskedNik(model.nik)}`,
        `Pendidikan: ${model.education}`,
        `Usia: ${model.age}`,
        `Berkas: ${model.files.length + (model.attachment ? 1 : 0) + (model.avatar ? 1 : 0)}`,
    ].join('\n');
}
</script>

<template>
    <Head title="Formulir" />
    <AdminState
        title="Formulir"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <p class="adm-note">
            Contoh komponen form. Kirim Demo hanya menampilkan ringkasan di
            peramban.
        </p>
        <div class="suk-tabs" role="tablist" aria-label="Contoh form">
            <button type="button" role="tab" :aria-selected="tab === 'isi'" @click="tab = 'isi'">
                Formulir
            </button>
            <button type="button" role="tab" :aria-selected="tab === 'letak'" @click="tab = 'letak'">
                Tata letak
            </button>
            <button type="button" role="tab" :aria-selected="tab === 'langkah'" @click="tab = 'langkah'">
                Langkah
            </button>
        </div>
        <form v-show="tab === 'isi'" class="suk-form" @submit.prevent="submitDemo">
            <FormFill :model="model" :errors="errors" />
            <div v-if="tried && Object.keys(errors).length" class="adm-card suk-block" role="alert">
                <h2>Ringkasan kesalahan</h2>
                <ul>
                    <li v-for="(message, key) in errors" :key="key">{{ message }}</li>
                </ul>
            </div>
            <pre v-if="summary" class="adm-card suk-block suk-summary">{{ summary }}</pre>
            <div class="adm-card-actions">
                <button type="button" class="adm-btn-soft" @click="fillExample">Isi contoh</button>
                <button type="button" class="adm-btn-soft" @click="resetForm">Reset</button>
                <button type="button" class="adm-btn-soft" @click="runValidation">Validasi</button>
                <button type="submit" class="adm-btn">Kirim Demo</button>
            </div>
        </form>
        <div v-if="tab === 'letak'">
            <FormLayouts :model="model" />
        </div>
        <div v-if="tab === 'langkah'">
            <FormWizard :model="model" />
        </div>
    </AdminState>
</template>
