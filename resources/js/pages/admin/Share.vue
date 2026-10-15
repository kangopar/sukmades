<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminState from '@/components/admin/AdminState.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import {
    adminConfigurations,
    canOpen,
    visibleVillages,
} from '@/data/adminDemo';

const props = defineProps<{ token: string }>();
const { state, role, log } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'konfigurasi'));
const copied = ref(false);
const config = computed(() => {
    const found = [...adminConfigurations, ...state.extraConfigurations].find(
        (item) => item.token === props.token,
    );

    if (
        !found ||
        !visibleVillages(role.value).some(
            (village) => village.code === found.villageCode,
        )
    ) {
        return undefined;
    }

    return found;
});
const url = computed(() =>
    typeof window === 'undefined'
        ? `/survei/${props.token}`
        : `${window.location.origin}/survei/${props.token}`,
);
const cells = computed(() => {
    const size = 21;
    const rows: boolean[][] = [];
    let hash = 0;

    for (const char of props.token) {
        hash = (hash * 33 + char.charCodeAt(0)) >>> 0;
    }

    for (let y = 0; y < size; y += 1) {
        const row: boolean[] = [];

        for (let x = 0; x < size; x += 1) {
            const finder =
                (x < 6 && y < 6) || (x > 14 && y < 6) || (x < 6 && y > 14);
            row.push(
                finder
                    ? x % 5 !== 0 && y % 5 !== 0
                    : ((hash >> ((x + y) % 24)) & 1) === 1,
            );
        }

        rows.push(row);
    }

    return rows;
});

async function copyLink(): Promise<void> {
    try {
        await navigator.clipboard.writeText(url.value);
        copied.value = true;
    } catch {
        copied.value = false;
    }

    log(role.value.userName, 'Tautan disalin', props.token);
}
</script>

<template>
    <Head title="Tautan survei" />
    <AdminState
        title="Tautan dan QR"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        :empty="!config"
        empty-text="Konfigurasi demo tidak ditemukan."
        @retry="state.showError = false"
    >
        <article v-if="config" class="adm-card">
            <h2>{{ config.name }}</h2>
            <p class="break-all">{{ url }}</p>
            <button type="button" class="adm-btn mt-3" @click="copyLink">
                Salin tautan
            </button>
            <p v-if="copied" class="adm-note mt-3" role="status">
                Tautan tersalin.
            </p>
            <div class="adm-qr mt-4" aria-hidden="true">
                <svg viewBox="0 0 21 21">
                    <template v-for="(row, y) in cells" :key="`r-${y}`">
                        <rect
                            v-for="(on, x) in row"
                            :key="`${x}-${y}`"
                            :x="x"
                            :y="y"
                            width="1"
                            height="1"
                            :fill="on ? '#151529' : '#ffffff'"
                        />
                    </template>
                </svg>
            </div>
            <p class="adm-help">
                Pratinjau visual demo. Bukan QR produksi dan tidak memuat NIK.
            </p>
        </article>
    </AdminState>
</template>
