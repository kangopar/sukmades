<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminBars from '@/components/admin/AdminBars.vue';
import AdminFilters from '@/components/admin/AdminFilters.vue';
import AdminState from '@/components/admin/AdminState.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import {
    aggregationAt,
    canOpen,
    elementSummary,
    formatWib,
    trendSummary,
} from '@/data/adminDemo';

const { state, role, summary } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'dashboard'));
const achievement = computed(() =>
    summary.value.target === 0
        ? 0
        : Math.round((summary.value.unique / summary.value.target) * 100),
);
const trendText = computed(() => trendSummary(summary.value.trend));
const elementText = computed(() =>
    elementSummary(summary.value.elements, 'SKM'),
);
const spkpText = computed(() => elementSummary(summary.value.spkp, 'IPKP'));
const spakText = computed(() => elementSummary(summary.value.spak, 'IPAK'));
const openFollow = computed(() =>
    state.followUps.filter((item) => item.status === 'terbuka'),
);
</script>

<template>
    <Head title="Dasbor demo" />
    <AdminState
        title="Dasbor"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <AdminFilters />
        <p v-if="summary.submissions === 0" class="adm-card" role="status">
            Tidak ada pengiriman demo pada saringan ini.
        </p>
        <template v-else>
            <div class="adm-widgets">
                <article class="adm-card">
                    <p>Responden unik</p>
                    <strong>{{ summary.unique }}</strong>
                    <span>Pengiriman ulang tidak menambah angka ini.</span>
                </article>
                <article class="adm-card">
                    <p>Pengiriman valid</p>
                    <strong>{{ summary.valid }}</strong>
                    <span
                        >Dari {{ summary.submissions }} baris pada saringan,
                        termasuk yang dibatalkan.</span
                    >
                </article>
                <article class="adm-card">
                    <p>Dibatalkan sah</p>
                    <strong>{{ summary.cancelled }}</strong>
                    <span
                        >Riwayat tetap ada. Nilai rendah bukan alasan
                        pembatalan.</span
                    >
                </article>
                <article class="adm-card">
                    <p>Pencapaian target</p>
                    <strong>{{ achievement }}%</strong>
                    <span
                        >{{ summary.unique }} dari target
                        {{ summary.target }} responden unik.</span
                    >
                </article>
            </div>
            <div class="adm-split">
                <article class="adm-card">
                    <h2>IPKP</h2>
                    <AdminBars
                        :items="
                            summary.spkp.map((item) => ({
                                label: item.label,
                                value: item.average,
                            }))
                        "
                        :max="4"
                    />
                    <p>{{ spkpText }}</p>
                </article>
                <article class="adm-card">
                    <h2>IPAK</h2>
                    <AdminBars
                        :items="
                            summary.spak.map((item) => ({
                                label: item.label,
                                value: item.average,
                            }))
                        "
                        :max="4"
                    />
                    <p>{{ spakText }}</p>
                </article>
            </div>
            <article class="adm-card">
                <h2>Tren pengiriman valid</h2>
                <AdminBars :items="summary.trend" />
                <p>{{ trendText }}</p>
            </article>
            <article class="adm-card">
                <h2>Hasil per unsur SKM</h2>
                <AdminBars
                    :items="
                        summary.elements.map((item) => ({
                            label: item.label,
                            value: item.average,
                        }))
                    "
                    :max="4"
                />
                <p>
                    {{ elementText }} Denominator tiap unsur adalah jumlah
                    jawaban valid unsur itu. IKM tidak dihitung karena bobot
                    belum dikunci.
                </p>
            </article>
            <div class="adm-split">
                <article class="adm-card">
                    <h2>Alasan nilai terendah</h2>
                    <p v-if="summary.reasons.length === 0">
                        Tidak ada alasan nilai 1 pada saringan ini.
                    </p>
                    <ul v-else class="adm-list">
                        <li
                            v-for="reason in summary.reasons.slice(0, 5)"
                            :key="`${reason.element}-${reason.text}`"
                        >
                            {{ reason.element }}: {{ reason.text }} ({{
                                reason.count
                            }})
                        </li>
                    </ul>
                </article>
                <article class="adm-card">
                    <h2>Tindak lanjut terbuka</h2>
                    <p v-if="openFollow.length === 0">
                        Tidak ada tindak lanjut terbuka.
                    </p>
                    <ul v-else class="adm-list">
                        <li v-for="item in openFollow" :key="item.id">
                            {{ item.element }} — {{ item.text }}
                        </li>
                    </ul>
                    <p class="mt-3">
                        Agregasi demo: {{ formatWib(aggregationAt) }} WIB. Bukan
                        waktu worker produksi.
                    </p>
                </article>
            </div>
        </template>
    </AdminState>
</template>
