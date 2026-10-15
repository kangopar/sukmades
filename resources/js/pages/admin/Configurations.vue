<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
import { toast } from 'vue-sonner';
import AdminCard from '@/components/admin/AdminCard.vue';
import AdminState from '@/components/admin/AdminState.vue';
import SukChoice from '@/components/form/SukChoice.vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukInput from '@/components/form/SukInput.vue';
import FixtureIndex from '@/components/table/FixtureIndex.vue';
import RowActions from '@/components/table/RowActions.vue';
import type { RowAction, TableColumn } from '@/components/table/types';
import { useAdminSession } from '@/composables/useAdminSession';
import {
    type AdminConfiguration,
    canMutateDemo,
    canOpen,
    villageName,
    visibleServices,
    visibleVillages,
} from '@/data/adminDemo';

const { state, role, configs, log } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'konfigurasi'));
const step = ref(1);
const errors = reactive({
    unit: '',
    services: '',
    start: '',
    end: '',
    target: '',
});
const form = reactive({
    villageCode: '',
    serviceCodes: [] as string[],
    startDate: '2026-12-01',
    endDate: '2026-12-31',
    target: '40',
    skm: true,
    spkp: false,
    spak: false,
});
const units = computed(() => visibleVillages(role.value));
const serviceChoices = computed(() =>
    visibleServices(role.value, form.villageCode),
);

function next(): void {
    errors.unit =
        step.value === 1 && form.villageCode === '' ? 'Pilih unit.' : '';
    errors.services =
        step.value === 2 && form.serviceCodes.length === 0
            ? 'Pilih sedikitnya satu layanan.'
            : '';
    errors.start =
        step.value === 4 && form.startDate === '' ? 'Isi tanggal mulai.' : '';
    errors.end =
        step.value === 4 && form.endDate <= form.startDate
            ? 'Tanggal selesai harus setelah tanggal mulai.'
            : '';
    errors.target =
        step.value === 4 && !/^[1-9]\d*$/.test(form.target)
            ? 'Target responden unik harus bilangan bulat positif.'
            : '';

    if (
        errors.unit ||
        errors.services ||
        errors.start ||
        errors.end ||
        errors.target
    ) {
        return;
    }

    step.value += 1;
}

type ConfigRow = {
    id: string;
    name: string;
    unit: string;
    review: string;
    publication: string;
    paused: string;
    instruments: string;
    target: string;
    startDate: string;
};

const configColumns: TableColumn[] = [
    { id: 'name', header: 'Nama', sortField: 'name' },
    { id: 'startDate', header: 'Mulai', sortField: 'startDate' },
    { id: 'unit', header: 'Unit' },
    { id: 'review', header: 'Tinjauan' },
    { id: 'publication', header: 'Publikasi' },
    { id: 'paused', header: 'Jeda' },
    { id: 'instruments', header: 'Instrumen' },
    { id: 'target', header: 'Target unik' },
];
const linkAction: RowAction[] = [
    { id: 'share', label: 'Buka tautan', icon: 'ri-links-line' },
];
const configRows = computed<ConfigRow[]>(() =>
    configs.value.map((config) => ({
        id: config.token,
        name: config.name,
        unit: villageName(config.villageCode),
        review: config.review,
        publication: config.publication,
        paused: config.paused ? 'Dijeda' : 'Berjalan',
        instruments: [config.skm ? 'SKM' : '', config.spkp ? 'SPKP' : '', config.spak ? 'SPAK' : '']
            .filter(Boolean)
            .join(', '),
        target: `${config.uniqueTarget} · ${config.targetMode === 'hard_quota' ? 'kuota keras' : 'pemantauan'}`,
        startDate: config.startDate,
    })),
);
const unitOptions = computed(() =>
    units.value.map((unit) => ({
        id: unit.code,
        label: `${unit.name} (${unit.kind})`,
    })),
);
const serviceOptions = computed(() =>
    serviceChoices.value.map((service) => ({
        id: service.code,
        label: service.name,
    })),
);
const instrumentOptions = [
    { id: 'skm', label: 'SKM' },
    { id: 'spkp', label: 'SPKP' },
    { id: 'spak', label: 'SPAK' },
];
const instrumentIds = computed(() =>
    [
        form.skm ? 'skm' : '',
        form.spkp ? 'spkp' : '',
        form.spak ? 'spak' : '',
    ].filter(Boolean),
);

function setInstruments(value: string | string[] | boolean): void {
    const ids = Array.isArray(value) ? value : [];
    form.skm = ids.includes('skm');
    form.spkp = ids.includes('spkp');
    form.spak = ids.includes('spak');
}

function configName(row: ConfigRow): string {
    return row.name;
}

function configTime(row: ConfigRow): string {
    return row.startDate;
}

function configSearch(row: ConfigRow): string {
    return `${row.name} ${row.unit}`;
}

function openShare(id: string): void {
    router.visit(`/demo/admin/bagikan/${id}`);
}

function removeConfig(id: string): string | null {
    const index = state.extraConfigurations.findIndex((item) => item.token === id);

    if (index < 0) {
        return 'Konfigurasi bawaan tidak dihapus.';
    }

    state.extraConfigurations.splice(index, 1);

    return null;
}

function saveDraft(): void {
    const config: AdminConfiguration = {
        token: `demo-baru-${Date.now().toString(36)}`,
        name: `Draf ${villageName(form.villageCode)}`,
        villageCode: form.villageCode,
        serviceCodes: [...form.serviceCodes],
        review: 'draft',
        publication: 'belum',
        paused: false,
        resultPublished: false,
        startDate: form.startDate,
        endDate: form.endDate,
        uniqueTarget: Number(form.target),
        targetMode: 'monitoring',
        sampling: 'Metode belum ditetapkan.',
        skm: form.skm,
        spkp: form.spkp,
        spak: form.spak,
        instrumentState: 'draft',
    };
    state.extraConfigurations.push(config);
    log(role.value.userName, 'Draf konfigurasi dibuat', config.name);
    toast.success('Draf demo ada di peramban. Tidak disimpan di server.', {
        closeButton: true,
    });
    step.value = 6;
}
</script>

<template>
    <Head title="Konfigurasi survei" />
    <AdminState
        title="Konfigurasi"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <AdminCard title="Daftar konfigurasi">
            <FixtureIndex
                :rows="configRows"
                :columns="configColumns"
                :optional-columns="[
                    'unit',
                    'review',
                    'publication',
                    'paused',
                    'instruments',
                    'target',
                ]"
                storage-key="sukmades-table-columns:konfigurasi"
                :name-of="configName"
                :time-of="configTime"
                time-key="startDate"
                :search-of="configSearch"
                :can-mutate="canMutateDemo(role.id)"
                :remove-row="removeConfig"
                wide
                footer="Jeda dan penerbitan hasil tidak diberi tombol. Wewenang itu belum ditetapkan. Urutan waktu memakai tanggal mulai."
            >
                <template #actions="{ row }">
                    <RowActions
                        variant="inline"
                        :actions="linkAction"
                        :menu-label="`Menu ${row.name}`"
                        @choose="openShare(row.id)"
                    />
                </template>
            </FixtureIndex>
        </AdminCard>
        <form
            v-if="step < 6"
            class="adm-card mt-4"
            @submit.prevent="step === 5 ? saveDraft() : next()"
        >
            <h2>Langkah {{ step }} dari 5</h2>
            <div v-if="step === 1">
                <SukCombobox
                    :model-value="form.villageCode || null"
                    :options="unitOptions"
                    label="Unit"
                    clearable
                    placeholder="Pilih desa atau kelurahan"
                    @update:model-value="
                        form.villageCode = typeof $event === 'string' ? $event : ''
                    "
                />
                <p v-if="errors.unit" class="adm-error">{{ errors.unit }}</p>
            </div>
            <div v-else-if="step === 2">
                <fieldset>
                    <legend>Layanan</legend>
                    <SukChoice
                        :model-value="form.serviceCodes"
                        :options="serviceOptions"
                        kind="checkbox"
                        name="layanan-konfigurasi"
                        @update:model-value="
                            form.serviceCodes = Array.isArray($event) ? $event : []
                        "
                    />
                    <p v-if="serviceChoices.length === 0">
                        Unit ini belum memiliki layanan demo.
                    </p>
                </fieldset>
                <p v-if="errors.services" class="adm-error">
                    {{ errors.services }}
                </p>
            </div>
            <div v-else-if="step === 3" class="space-y-2">
                <SukChoice
                    :model-value="instrumentIds"
                    :options="instrumentOptions"
                    kind="checkbox"
                    name="instrumen-konfigurasi"
                    inline
                    @update:model-value="setInstruments"
                />
                <p class="adm-help">
                    Instrumen masih draf. Konfigurasi yang dipublikasikan tidak
                    boleh memakai instrumen draf. Publikasi tidak dijalankan.
                </p>
            </div>
            <div v-else-if="step === 4" class="grid gap-3 md:grid-cols-3">
                <label class="adm-field"
                    >Mulai<input v-model="form.startDate" type="date"
                /></label>
                <label class="adm-field"
                    >Selesai<input v-model="form.endDate" type="date"
                /></label>
                <div>
                    <label class="adm-field" for="target-unik">Target unik</label>
                    <SukInput
                        id="target-unik"
                        v-model="form.target"
                        inputmode="numeric"
                        :invalid="errors.target !== ''"
                    />
                </div>
                <p v-if="errors.start" class="adm-error">{{ errors.start }}</p>
                <p v-if="errors.end" class="adm-error">{{ errors.end }}</p>
                <p v-if="errors.target" class="adm-error">
                    {{ errors.target }}
                </p>
            </div>
            <div v-else>
                <p>
                    {{ villageName(form.villageCode) }}. Target
                    {{ form.target }} responden unik. Mode pemantauan.
                </p>
                <p class="adm-help">
                    Hasil agregat tidak ikut terbit bersama konfigurasi.
                </p>
            </div>
            <div class="mt-3 flex gap-2">
                <button
                    v-if="step > 1"
                    type="button"
                    class="adm-btn-soft"
                    @click="step -= 1"
                >
                    Kembali
                </button>
                <button type="submit" class="adm-btn">
                    {{ step === 5 ? 'Simpan draf demo' : 'Lanjut' }}
                </button>
            </div>
        </form>
        <p v-else class="adm-note mt-4" role="status">
            Draf konfigurasi tersimpan di peramban dan muncul pada tabel di
            atas.
        </p>
    </AdminState>
</template>
