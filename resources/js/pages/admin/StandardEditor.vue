<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, reactive, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import AdminCard from '@/components/admin/AdminCard.vue';
import AdminState from '@/components/admin/AdminState.vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukEditor from '@/components/form/SukEditor.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import {
    canMutateDemo,
    canOpen,
    serviceName,
    statuteComponents,
    visibleServices,
} from '@/data/adminDemo';

const { state, role, log } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'standar'));
const options = computed(() => visibleServices(role.value));
const mutable = computed(() => canMutateDemo(role.value.id));
const serviceOptions = computed(() =>
    options.value.map((service) => ({
        id: service.code,
        label: service.name,
    })),
);

function plainText(value: string): string {
    return value
        .replace(/<[^>]+>/g, ' ')
        .replace(/&nbsp;/g, ' ')
        .trim();
}
const serviceCode = ref('');
const ordered = [
    ...statuteComponents.filter((item) => item.userFacing),
    ...statuteComponents.filter((item) => !item.userFacing),
];
const fields = reactive<Record<number, string>>({});
const errors = reactive<Record<number, string>>({});
const message = ref('');

function loadFields(): void {
    const source =
        state.revisions
            .filter(
                (item) =>
                    item.serviceCode === serviceCode.value &&
                    item.status !== 'dipublikasikan',
            )
            .sort((left, right) => right.version - left.version)[0] ??
        state.revisions.find(
            (item) =>
                item.serviceCode === serviceCode.value &&
                item.status === 'dipublikasikan',
        );

    for (const item of statuteComponents) {
        fields[item.number] = source?.fields[item.number] ?? '';
        errors[item.number] = '';
    }
}

watch(
    options,
    (list) => {
        if (!list.some((item) => item.code === serviceCode.value)) {
            serviceCode.value = list[0]?.code ?? '';
        }
    },
    { immediate: true },
);

watch(serviceCode, loadFields, { immediate: true });

const published = computed(() =>
    state.revisions.find(
        (item) =>
            item.serviceCode === serviceCode.value &&
            item.status === 'dipublikasikan',
    ),
);

function save(submit: boolean): void {
    if (!mutable.value) {
        return;
    }

    let invalid = false;

    for (const item of statuteComponents) {
        if (!plainText(fields[item.number] ?? '')) {
            errors[item.number] = 'Isi komponen ini.';
            invalid = true;
        } else {
            errors[item.number] = '';
        }
    }

    if (invalid) {
        message.value = 'Periksa komponen yang kosong.';

        return;
    }

    const versions = state.revisions.filter(
        (item) => item.serviceCode === serviceCode.value,
    );
    const nextVersion =
        Math.max(...versions.map((item) => item.version), 0) + 1;
    state.revisions.push({
        id: `demo-rev-${serviceCode.value}-${nextVersion}`,
        serviceCode: serviceCode.value,
        version: nextVersion,
        status: submit ? 'diajukan' : 'draft',
        submittedBy: role.value.userId,
        fields: { ...fields },
        note: '',
    });
    message.value = submit
        ? 'Revisi diajukan. Menunggu tinjauan orang lain.'
        : 'Draf demo disimpan di peramban.';
    toast.success(`${message.value} Tidak disimpan di server.`, {
        closeButton: true,
    });
    log(
        role.value.userName,
        submit ? 'Standar diajukan' : 'Draf standar disimpan',
        serviceName(serviceCode.value),
    );
}
</script>

<template>
    <Head title="Standar pelayanan" />
    <AdminState
        title="Editor 14 komponen"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        :empty="options.length === 0"
        @retry="state.showError = false"
    >
        <AdminCard title="Layanan yang disunting">
            <SukCombobox
                :model-value="serviceCode || null"
                :options="serviceOptions"
                label="Layanan"
                placeholder="Pilih layanan"
                @update:model-value="
                    serviceCode = typeof $event === 'string' ? $event : ''
                "
            />
            <p v-if="published" class="adm-help">
                Versi {{ published.version }} sudah terbit dan tidak diubah di
                tempat. Suntingan membuat revisi baru.
            </p>
            <p v-if="message" class="adm-note" role="status">{{ message }}</p>
        </AdminCard>
        <form class="adm-card" @submit.prevent="save(false)">
            <div v-for="item in ordered" :key="item.number" class="mb-3">
                <p :id="`komponen-${item.number}`">
                    {{ item.number }}. {{ item.title }}
                </p>
                <SukEditor
                    :model-value="fields[item.number] ?? ''"
                    :readonly="!mutable"
                    :error="errors[item.number]"
                    @update:model-value="fields[item.number] = $event"
                />
            </div>
            <div v-if="mutable" class="flex flex-wrap gap-2">
                <button type="submit" class="adm-btn">Simpan draf</button>
                <button type="button" class="adm-btn-soft" @click="save(true)">
                    Ajukan tinjauan
                </button>
            </div>
        </form>
    </AdminState>
</template>
