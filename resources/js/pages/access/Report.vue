<script setup lang="ts">
import { Deferred, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import DropdownMenu from '@/components/ui/dropdown-menu/DropdownMenu.vue';
import DropdownMenuContent from '@/components/ui/dropdown-menu/DropdownMenuContent.vue';
import DropdownMenuItem from '@/components/ui/dropdown-menu/DropdownMenuItem.vue';
import DropdownMenuTrigger from '@/components/ui/dropdown-menu/DropdownMenuTrigger.vue';
import BoardSkeleton from '@/components/analytics/BoardSkeleton.vue';
import BoardWait from '@/components/analytics/BoardWait.vue';
import MetricCard from '@/components/analytics/MetricCard.vue';
import OperationalPeriodBar from '@/components/analytics/OperationalPeriodBar.vue';
import BoardChunkHost from '@/components/analytics/BoardChunkHost.vue';
import { useDeferredBoard } from '@/components/analytics/useDeferredBoard';
import type { OperationalCharts } from '@/components/analytics/OperationalBoard.vue';
import { formatCount } from '@/data/analyticTypes';

defineOptions({ inheritAttrs: false });

const props = defineProps<{
    papan: {
        state: 'siap' | 'menunggu' | 'berjalan' | 'usang' | 'gagal';
        label: string;
        payload: {
            report: Record<string, unknown>;
            charts: OperationalCharts | null;
            summary: {
                deduped_submissions: number | null;
                unique_respondents: number | null;
                ipkp: string | null;
                ipak: string | null;
                freshness_label: string;
            };
        } | null;
    };
    can_read_responses: boolean;
    can_export: boolean;
    can_snapshot: boolean;
    can_publish: boolean;
    years: number[];
    scope_level: 'kabupaten' | 'kecamatan' | 'desa';
    filter_token: string;
    berkas: Array<{ id: number; label: string; status: string; status_label: string }>;
}>();

const { loadError, sessionEnded, retryLoad } = useDeferredBoard('laporan');
const boardReady = computed(() => props.papan?.state === 'siap' && Boolean(props.papan.payload?.charts));

const page = usePage();
const showMatrix = computed(() => {
    const params = new URLSearchParams(page.url.split('?')[1] ?? '');
    const filled = (key: string) => {
        const value = params.get(key);

        return value !== null && value !== '';
    };

    return !filled('layanan') && !filled('konfigurasi');
});
const fileLabel = ref('');
const preparing = ref(false);
const readyFile = ref<{ url: string; name: string } | null>(null);
const files = ref(props.berkas);

watch(() => props.berkas, (rows) => {
    files.value = rows;
});

function countLabel(value: number | null | undefined): string {
    return value === null || value === undefined ? 'tidak tersedia' : formatCount(value);
}

function statusLabel(status: string): string {
    if (status === 'completed') {
        return 'Siap diunduh';
    }

    if (status === 'failed') {
        return 'Gagal disusun';
    }

    if (status === 'running') {
        return 'Sedang disusun';
    }

    if (status === 'queued') {
        return 'Dalam antrean';
    }

    return 'Status belum diketahui';
}

function rememberFile(id: number, status: string): void {
    files.value = files.value.map((file) => file.id === id ? { ...file, status, status_label: statusLabel(status) } : file);
}

function shown(value: string | null | undefined): string {
    return value === null || value === undefined || value === '' ? 'tidak tersedia' : value.replace('.', ',');
}

function xsrf(): string {
    const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);

    return match ? decodeURIComponent(match[1]) : '';
}

function downloadName(header: string | null, fallback: string): string {
    const star = header ? /filename\*=UTF-8''([^;]+)/i.exec(header) : null;

    if (star?.[1]) {
        return decodeURIComponent(star[1]);
    }

    const plain = header ? /filename="?([^";]+)"?/i.exec(header) : null;

    return plain?.[1] ?? fallback;
}

async function saveFile(url: string, fallback: string): Promise<boolean> {
    const response = await fetch(url, {
        headers: { Accept: 'application/pdf, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/octet-stream' },
    });
    const type = response.headers.get('Content-Type') ?? '';

    if (!response.ok || type.includes('text/html')) {
        return false;
    }

    const blob = await response.blob();
    const objectUrl = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = objectUrl;
    link.download = downloadName(response.headers.get('Content-Disposition'), fallback);
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(objectUrl), 1000);

    return true;
}

async function queueFile(kind: 'pdf' | 'excel', family?: 'spkp' | 'spak'): Promise<void> {
    if (preparing.value) {
        return;
    }

    preparing.value = true;
    readyFile.value = null;

    try {
        const params = new URLSearchParams(page.url.includes('?') ? page.url.slice(page.url.indexOf('?') + 1) : '');
        params.set('jenis', kind);

        if (family) {
            params.set('keluarga', family);
        }

        fileLabel.value = 'Berkas sedang disusun.';
        const created = await fetch(`/admin/laporan/berkas?${params.toString()}`, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-XSRF-TOKEN': xsrf(),
            },
        });

        if (!created.ok) {
            fileLabel.value = 'Berkas tidak dapat disiapkan.';

            return;
        }

        const body = await created.json() as { id: number; status: string };
        const started = Date.now();

        while (Date.now() - started < 180000) {
            const status = await fetch(`/admin/laporan/berkas/${body.id}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const row = await status.json() as { status: string };
            rememberFile(body.id, row.status);

            if (row.status === 'completed') {
                const name = kind === 'excel' ? 'matriks.xlsx' : 'laporan.pdf';
                const url = `/admin/laporan/berkas/${body.id}/unduh`;
                const saved = await saveFile(url, name);
                readyFile.value = saved ? { url, name } : null;
                fileLabel.value = saved ? 'Berkas siap.' : 'Berkas tidak dapat diunduh.';

                return;
            }

            if (row.status === 'failed') {
                fileLabel.value = 'Penyusunan berkas gagal.';

                return;
            }

            fileLabel.value = 'Berkas sedang disusun.';
            await new Promise((resolve) => window.setTimeout(resolve, 2000));
        }

        fileLabel.value = 'Penyusunan berkas belum selesai. Coba lagi sebentar lagi.';
    } catch {
        fileLabel.value = 'Koneksi terputus. Periksa jaringan, lalu coba lagi.';
    } finally {
        preparing.value = false;
    }
}
</script>

<template>
    <section class="analytic-page">
        <header class="analytic-heading">
            <div>
                <h1>Laporan</h1>
                <p aria-live="polite">
                    {{ boardReady ? (fileLabel || `Angka untuk filter ini siap. Tingkat ${scope_level}.`) : 'Angka sedang disusun. Filter dan unduhan menunggu sampai angka ini selesai.' }}
                    <a v-if="readyFile" class="analytic-btn analytic-compact-btn" :href="readyFile.url" :download="readyFile.name">Unduh berkas</a>
                </p>
            </div>
            <div v-if="can_export && boardReady" class="analytic-export-bar">
                <DropdownMenu>
                    <DropdownMenuTrigger class="analytic-btn analytic-compact-btn">Laporan</DropdownMenuTrigger>
                    <DropdownMenuContent align="end">
                        <DropdownMenuItem :disabled="preparing" @select="queueFile('pdf', 'spkp')">PDF SPKP</DropdownMenuItem>
                        <DropdownMenuItem :disabled="preparing" @select="queueFile('pdf', 'spak')">PDF SPAK</DropdownMenuItem>
                        <DropdownMenuItem v-if="showMatrix" :disabled="preparing" @select="queueFile('excel')">Matriks Excel</DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>
            </div>
        </header>
        <OperationalPeriodBar v-if="boardReady && years.length > 0" :years="years" :scope-level="scope_level" />
        <Deferred data="papan">
            <template #fallback>
                <p v-if="!loadError">Angka laporan sedang dimuat. Menu tetap dapat dipakai.</p>
                <p v-if="loadError" role="alert">{{ loadError }}</p>
                <a v-if="sessionEnded" href="/login">Masuk kembali</a>
                <button v-else-if="loadError" type="button" class="analytic-btn analytic-compact-btn" @click="retryLoad">Coba lagi</button>
                <BoardSkeleton v-if="!loadError" />
            </template>
            <template v-if="papan.state === 'menunggu' || papan.state === 'berjalan' || papan.state === 'gagal' || (papan.state === 'usang' && !papan.payload?.charts)">
                <p>{{ papan.label }}</p>
                <BoardWait :state="papan.state" :token="filter_token" mode="laporan" />
                <div v-if="papan.payload?.summary" class="analytic-grid">
                    <div class="analytic-span-3">
                        <MetricCard label="Pengiriman valid" :value="countLabel(papan.payload.summary.deduped_submissions)" hint="Setiap pengiriman dihitung sekali." />
                    </div>
                    <div class="analytic-span-3">
                        <MetricCard label="Responden unik" :value="countLabel(papan.payload.summary.unique_respondents)" hint="Unik pada filter, bukan jumlah unik harian." />
                    </div>
                    <div class="analytic-span-3">
                        <MetricCard label="IPKP" :value="shown(papan.payload.summary.ipkp)" hint="Konversi indeks kali 25. Bukan skala bintang." />
                    </div>
                    <div class="analytic-span-3">
                        <MetricCard label="IPAK" :value="shown(papan.payload.summary.ipak)" hint="Konversi indeks kali 25. IPKP dan IPAK tidak digabung." />
                    </div>
                </div>
                <BoardSkeleton :cards="!papan.payload?.summary" />
            </template>
            <template v-else-if="papan.payload?.charts">
                <p>{{ papan.label }} <template v-if="papan.state === 'siap'">{{ papan.payload.summary.freshness_label }}</template></p>
                <BoardWait :state="papan.state" :token="filter_token" mode="laporan" />
                <div class="analytic-grid">
                    <div class="analytic-span-3">
                        <MetricCard label="Pengiriman valid" :value="countLabel(papan.payload.summary.deduped_submissions)" hint="Setiap pengiriman dihitung sekali." />
                    </div>
                    <div class="analytic-span-3">
                        <MetricCard label="Responden unik" :value="countLabel(papan.payload.summary.unique_respondents)" hint="Unik pada filter, bukan jumlah unik harian." />
                    </div>
                    <div class="analytic-span-3">
                        <MetricCard label="IPKP" :value="shown(papan.payload.summary.ipkp)" hint="Konversi indeks kali 25. Bukan skala bintang." />
                    </div>
                    <div class="analytic-span-3">
                        <MetricCard label="IPAK" :value="shown(papan.payload.summary.ipak)" hint="Konversi indeks kali 25. IPKP dan IPAK tidak digabung." />
                    </div>
                </div>
                <p v-if="can_read_responses" class="text-sm text-slate-600">Alasan skor terendah tersedia pada halaman alasan bagi izin ini.</p>
                <p class="text-sm text-slate-600">PDF SPKP, PDF SPAK, dan matriks Excel disusun di antrean. Matriks tersedia pada kabupaten, kecamatan, serta desa atau kelurahan.</p>
                <p v-if="can_snapshot || can_publish" class="sr-only">Izin cuplikan atau publikasi mengikuti server.</p>
                <BoardChunkHost :charts="papan.payload.charts" presentation="tabs" drill />
            </template>
        </Deferred>
    </section>
</template>
