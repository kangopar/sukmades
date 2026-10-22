<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import SukSelect from '@/components/form/SukSelect.vue';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import type { FormOption } from '@/components/form/types';
import { pageLoading } from '@/lib/pageLoading';

type Choice = {
    id: string;
    territory_id: string;
    name: string;
    revisions: { id: string; number: number }[];
};
type Configuration = {
    id: string;
    name: string;
    code: string;
    status: string;
    result: string;
    territory_id: string;
    starts_on: string;
    ends_on: string;
    target_unique: string;
    population_note: string;
    review_note: string;
    links: { service_id: string }[];
};

const props = defineProps<{
    configuration: Configuration | null;
    units: FormOption[];
    choices: Choice[];
    surveyPath: string | null;
    availability: 'open' | 'paused' | 'closed' | null;
    canCreate: boolean;
    canUpdate: boolean;
    canDelete: boolean;
    canPause: boolean;
    canResume: boolean;
}>();

const availabilityLabel: Record<string, string> = {
    open: 'Survei sedang menerima jawaban.',
    paused: 'Survei dijeda.',
    closed: 'Survei berada di luar rentang tanggal.',
};
const removing = ref(false);

const form = useForm({
    territory_id: props.configuration?.territory_id ?? props.units[0]?.id ?? '',
    name: props.configuration?.name ?? '',
    starts_on: props.configuration?.starts_on ?? '',
    ends_on: props.configuration?.ends_on ?? '',
    target_unique: props.configuration?.target_unique ?? '40',
    population_note: props.configuration?.population_note ?? '',
    service_id: props.configuration?.links[0]?.service_id ?? '',
});

const locked = computed(() => props.configuration !== null && !props.canUpdate);

const unitChoices = computed(() =>
    props.choices.filter(
        (choice) => choice.territory_id === form.territory_id && (choice.revisions.length > 0 || choice.id === form.service_id),
    ),
);
const serviceOptions = computed<FormOption[]>(() => unitChoices.value.map((choice) => ({ id: choice.id, label: choice.name })));

watch(
    () => form.territory_id,
    () => {
        if (serviceOptions.value.some((option) => option.id === form.service_id)) {
            return;
        }

        form.service_id = serviceOptions.value.length === 1 ? serviceOptions.value[0].id : '';
    },
    { immediate: true },
);

function remove(): void {
    if (props.configuration === null) {
        return;
    }

    router.delete(`/admin/konfigurasi/${props.configuration.id}`, {
        onFinish: () => {
            removing.value = false;
        },
    });
}

function pause(): void {
    if (props.configuration === null) {
        return;
    }

    router.post(`/admin/konfigurasi/${props.configuration.id}/jeda`);
}

function resume(): void {
    if (props.configuration === null) {
        return;
    }

    router.post(`/admin/konfigurasi/${props.configuration.id}/lanjut`);
}

function save(): void {
    const visit = form.transform((data) => ({
        ...data,
        territory_id: Number(data.territory_id),
        service_id: Number(data.service_id),
        target_unique: Number(data.target_unique),
        population_note: data.population_note === '' ? null : data.population_note,
    }));

    if (props.configuration === null) {
        visit.post('/admin/konfigurasi');

        return;
    }

    visit.put(`/admin/konfigurasi/${props.configuration.id}`);
}
</script>

<template>
    <Head :title="configuration?.name ?? 'Konfigurasi baru'" />
    <div class="admin-page-head">
        <div>
            <h1>{{ configuration?.name ?? 'Konfigurasi baru' }}</h1>
            <p v-if="configuration">Halaman survei dapat diakses. Hasil agregat tetap terpisah dan belum diterbitkan dari sini.</p>
            <p v-else>Simpan langsung membuka halaman survei. Satu survei memakai seluruh instrumen resmi yang aktif. Kode dibuat otomatis.</p>
        </div>
        <div class="ml-auto flex flex-wrap items-center gap-2 self-start">
            <button v-if="canDelete && configuration" class="adm-btn-soft" type="button" @click="removing = true">Hapus</button>
            <Link href="/admin/konfigurasi" class="adm-btn-warning"><i class="ri-arrow-left-line" aria-hidden="true" /> Kembali</Link>
        </div>
    </div>
    <div v-if="surveyPath" class="adm-note mb-4">
        <p>{{ availability ? availabilityLabel[availability] : '' }} Jawaban diterima di dalam rentang tanggal. Angka publik membaca pengiriman terhitung.</p>
        <div class="mt-3 flex flex-wrap gap-2">
            <a class="adm-btn" :href="surveyPath" target="_blank" rel="noopener noreferrer">Buka survei</a>
            <button v-if="canPause && availability !== 'paused'" class="adm-btn-soft" type="button" @click="pause">Jeda</button>
            <button v-if="canResume && availability === 'paused'" class="adm-btn-soft" type="button" @click="resume">Lanjutkan</button>
        </div>
    </div>
    <p>Satu survei memakai seluruh instrumen resmi yang aktif. Kode dibuat otomatis. Jeda dan lanjut hanya untuk Super Admin. Cooldown tetap 168 jam.</p>

    <form class="mt-4 grid gap-4 md:grid-cols-2" @submit.prevent="save">
        <SukField label="Desa/kelurahan" field-id="konfigurasi-unit" :error="form.errors.territory_id" required>
            <SukSelect id="konfigurasi-unit" v-model="form.territory_id" label="Desa/kelurahan" :options="units" :allow-empty="false" :disabled="locked || configuration !== null" />
        </SukField>
        <SukField label="Nama" field-id="konfigurasi-nama" :error="form.errors.name" required>
            <SukInput id="konfigurasi-nama" v-model="form.name" :disabled="locked" :maxlength="150" />
        </SukField>
        <SukField v-if="configuration" label="Kode" field-id="konfigurasi-kode">
            <SukInput id="konfigurasi-kode" :model-value="configuration.code" disabled />
        </SukField>
        <SukField label="Tanggal mulai" field-id="konfigurasi-mulai" :error="form.errors.starts_on" required>
            <input id="konfigurasi-mulai" v-model="form.starts_on" class="suk-input" type="date" :disabled="locked" />
        </SukField>
        <SukField label="Tanggal selesai" field-id="konfigurasi-selesai" :error="form.errors.ends_on" hint="Hari selesai ikut terhitung sampai akhir hari WIB." required>
            <input id="konfigurasi-selesai" v-model="form.ends_on" class="suk-input" type="date" :disabled="locked" :min="form.starts_on || undefined" />
        </SukField>
        <SukField label="Target responden unik" field-id="konfigurasi-target" :error="form.errors.target_unique" required>
            <SukInput id="konfigurasi-target" v-model="form.target_unique" type="number" inputmode="numeric" :disabled="locked" />
        </SukField>
        <SukField label="Populasi pengguna layanan" field-id="konfigurasi-populasi" :error="form.errors.population_note">
            <SukInput id="konfigurasi-populasi" v-model="form.population_note" :disabled="locked" :maxlength="255" />
        </SukField>
        <SukField class="md:col-span-2" label="Layanan yang disurvei" field-id="konfigurasi-layanan" :error="form.errors.service_id" hint="Layanan aktif pada desa atau kelurahan ini yang revisi standarnya sudah terbit." required>
            <p v-if="serviceOptions.length === 0">Belum ada layanan aktif pada unit ini.</p>
            <SukSelect
                v-else
                id="konfigurasi-layanan"
                v-model="form.service_id"
                label="Layanan yang disurvei"
                :options="serviceOptions"
                :allow-empty="false"
                :disabled="locked"
                placeholder="Pilih layanan"
            />
        </SukField>
        <div v-if="!locked" class="md:col-span-2">
            <button class="adm-btn" type="submit" :disabled="form.processing">Simpan</button>
        </div>
    </form>
    <Dialog :open="removing" @update:open="removing = $event">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Hapus konfigurasi</DialogTitle>
            </DialogHeader>
            <p>Konfigurasi hilang dari daftar dan halaman survei. Data tidak dihapus permanen.</p>
            <DialogFooter>
                <button class="adm-btn-soft" type="button" @click="removing = false">Batal</button>
                <button class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="remove">Hapus</button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
