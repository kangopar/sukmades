<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import AdminCard from '@/components/admin/AdminCard.vue';
import AdminState from '@/components/admin/AdminState.vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import {
    adminConfigurations,
    canOpen,
    scoreOptions,
    skmElements,
    spakItems,
    spkpItems,
    visibleVillages,
} from '@/data/adminDemo';

const props = defineProps<{
    draftPreview?: {
        family: string;
        note: string;
        questions: {
            prompt: string;
            options: { label: string; icon: string; score: string }[];
        }[];
    } | null;
}>();
const { state, role } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'instrumen'));
const choices = computed(() => {
    const allowedVillages = new Set(
        visibleVillages(role.value).map((village) => village.code),
    );

    return [...adminConfigurations, ...state.extraConfigurations].filter(
        (item) => allowedVillages.has(item.villageCode),
    );
});
const token = ref(choices.value[0]?.token ?? '');
const config = computed(
    () =>
        choices.value.find((item) => item.token === token.value) ??
        choices.value[0],
);

const choiceOptions = computed(() =>
    choices.value.map((item) => ({ id: item.token, label: item.name })),
);

watch(choices, (list) => {
    if (!list.some((item) => item.token === token.value)) {
        token.value = list[0]?.token ?? '';
    }
});
</script>

<template>
    <Head title="Pratinjau instrumen" />
    <section v-if="props.draftPreview" class="mb-4">
        <h2>Pratinjau draf {{ props.draftPreview.family }}</h2>
        <p>{{ props.draftPreview.note }}</p>
        <p>Ini contoh instrumen draf. Bukan survei resmi dan tidak menerima jawaban.</p>
        <article v-for="question in props.draftPreview.questions" :key="question.prompt">
            <h3>{{ question.prompt }}</h3>
            <ul>
                <li v-for="option in question.options" :key="option.label">
                    <i :class="option.icon" aria-hidden="true" />
                    {{ option.label }}
                </li>
            </ul>
        </article>
    </section>
    <AdminState
        title="Pratinjau instrumen"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <AdminCard title="Konfigurasi yang dipratinjau">
            <SukCombobox
                :model-value="token || null"
                :options="choiceOptions"
                label="Konfigurasi"
                placeholder="Pilih konfigurasi"
                @update:model-value="token = typeof $event === 'string' ? $event : ''"
            />
            <p class="adm-note">
                Naskah ini demo dan berstatus draf. Bukan teks resmi PermenPANRB
                atau SE PANRB.
            </p>
        </AdminCard>
        <article v-if="config?.skm" class="adm-card mt-4">
            <h2>SKM</h2>
            <ol class="adm-list">
                <li v-for="element in skmElements" :key="element.id">
                    Pertanyaan demo untuk unsur {{ element.name }}.
                    <span class="block text-[var(--adm-muted)]">{{
                        scoreOptions
                            .map((option) => `${option.value} ${option.label}`)
                            .join(' · ')
                    }}</span>
                </li>
            </ol>
        </article>
        <article v-if="config?.spkp" class="adm-card mt-4">
            <h2>SPKP</h2>
            <p>
                Butir demo, belum diverifikasi. Tidak menghasilkan IPKP resmi.
            </p>
            <ul class="adm-list">
                <li v-for="item in spkpItems" :key="item">{{ item }}</li>
            </ul>
        </article>
        <article v-if="config?.spak" class="adm-card mt-4">
            <h2>SPAK</h2>
            <p>
                Butir demo, belum diverifikasi. Tidak menghasilkan IPAK resmi.
            </p>
            <ul class="adm-list">
                <li v-for="item in spakItems" :key="item">{{ item }}</li>
            </ul>
        </article>
    </AdminState>
</template>
