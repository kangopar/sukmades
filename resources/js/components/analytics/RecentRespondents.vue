<script setup lang="ts">
import { computed, ref } from 'vue';

type FamilyScore = {
    scores: (string | null)[];
    total: string | null;
    nrr: string | null;
    indeks: string | null;
};

type RecentRow = {
    date: string;
    time: string;
    name: string | null;
    phone: string | null;
    unit: string;
    service: string;
    spkp: FamilyScore;
    spak: FamilyScore;
};

const props = defineProps<{
    recent: { reveal: boolean; rows: RecentRow[] } | null;
}>();

const family = ref<'spkp' | 'spak'>('spkp');
const width = computed(() => (family.value === 'spkp' ? 9 : 5));
const headers = computed(() => Array.from({ length: width.value }, (_, index) => `U${index + 1}`));
</script>

<template>
    <article v-if="recent" class="analytic-card analytic-recent">
        <header class="analytic-card-head">
            <div>
                <h2>Responden terakhir</h2>
                <p class="analytic-definition">Lima belas pengiriman valid terbaru. Unsur SPKP berlabel U1 sampai U9. Unsur SPAK lima butir. Indeks adalah rata-rata skor kali 25.</p>
            </div>
            <div class="analytic-segment" role="group" aria-label="Keluarga responden">
                <button type="button" :aria-pressed="family === 'spkp'" @click="family = 'spkp'">SPKP</button>
                <button type="button" :aria-pressed="family === 'spak'" @click="family = 'spak'">SPAK</button>
            </div>
        </header>
        <div v-if="recent.rows.length === 0" class="analytic-state">Belum ada pengiriman pada filter ini.</div>
        <div v-else class="analytic-table-wrap" tabindex="0">
            <table class="analytic-table">
                <caption>Lima belas responden terakhir {{ family === 'spkp' ? 'SPKP' : 'SPAK' }}</caption>
                <thead>
                    <tr>
                        <th scope="col">Nama responden</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">No HP</th>
                        <th scope="col">Unit</th>
                        <th scope="col">Layanan</th>
                        <th v-for="label in headers" :key="label" scope="col">{{ label }}</th>
                        <th scope="col">Total skor</th>
                        <th scope="col">NRR</th>
                        <th scope="col">Indeks</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(row, index) in recent.rows" :key="`${row.date}-${row.time}-${index}`">
                        <td>
                            <span v-if="recent.reveal">{{ row.name ?? 'tidak tersedia' }}</span>
                            <span v-else class="analytic-secret" aria-label="Nama disembunyikan">nama responden</span>
                        </td>
                        <td>
                            <span class="analytic-stamp">{{ row.date }}<small>{{ row.time }}</small></span>
                        </td>
                        <td>
                            <span v-if="recent.reveal">{{ row.phone ?? 'tidak tersedia' }}</span>
                            <span v-else class="analytic-secret" aria-label="Nomor disembunyikan">0000000000</span>
                        </td>
                        <td>{{ row.unit }}</td>
                        <td>{{ row.service }}</td>
                        <td v-for="(score, scoreIndex) in row[family].scores" :key="scoreIndex">{{ score ?? '—' }}</td>
                        <td>{{ row[family].total ?? '—' }}</td>
                        <td>{{ row[family].nrr ?? '—' }}</td>
                        <td>{{ row[family].indeks ?? '—' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </article>
</template>
