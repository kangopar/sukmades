<script setup lang="ts">
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import CatalogSection from '@/components/catalog/CatalogSection.vue';

const tones = [
    { id: 'primary', label: 'utama' },
    { id: 'secondary', label: 'sekunder' },
    { id: 'success', label: 'berhasil' },
    { id: 'danger', label: 'bahaya' },
    { id: 'warning', label: 'peringatan' },
    { id: 'info', label: 'info' },
    { id: 'light', label: 'terang' },
    { id: 'dark', label: 'gelap' },
] as const;

const openAlerts = ref<Record<string, boolean>>({
    tutup: true,
    garis: true,
});

function notify(kind: 'success' | 'info' | 'warning' | 'error'): void {
    const duration = { success: 4000, info: 5000, warning: 6000, error: 8000 }[
        kind
    ];
    const message = {
        success: 'Catatan demo tersimpan.',
        info: 'Ini pemberitahuan informasi.',
        warning: 'Periksa isian sebelum lanjut.',
        error: 'Contoh gagal. Tutup pesan ini secara manual atau tunggu.',
    }[kind];

    toast[kind](message, { duration, closeButton: true });
}
</script>

<template>
    <CatalogSection
        id="peringatan"
        title="Peringatan"
        component="SukAlert"
        usage="Variasi lembut, garis, ikon, isi tambahan, padat, dan dapat ditutup."
    >
        <div class="suk-block">
            <p
                v-for="tone in tones"
                :key="tone.id"
                class="suk-alert"
                :class="`is-${tone.id}`"
                role="status"
            >
                Peringatan {{ tone.label }} pada data demo.
            </p>
        </div>
        <p class="suk-alert is-danger is-borderless" role="alert">
            Peringatan tanpa garis. Sesuatu perlu diperbaiki.
        </p>
        <p class="suk-alert is-danger" role="alert">
            Peringatan dengan
            <a href="#tautan">tautan contoh</a>.
        </p>
        <p class="suk-alert is-outline is-success" role="status">
            Garis luar. Pengiriman demo valid.
        </p>
        <p
            v-if="openAlerts.tutup"
            class="suk-alert is-outline is-danger"
            role="alert"
        >
            <span>Dapat ditutup. Contoh status gagal.</span>
            <button
                type="button"
                class="suk-close"
                aria-label="Tutup peringatan"
                @click="openAlerts.tutup = false"
            >
                ×
            </button>
        </p>
        <p class="suk-alert is-left is-primary" role="status">
            <i class="ri-information-line" aria-hidden="true" />
            <span>Garis kiri dan ikon. Bukan teks instrumen resmi.</span>
        </p>
        <div class="suk-alert is-top is-warning" role="status">
            <div>
                <strong>Isi tambahan</strong>
                <p>Judul, paragraf, dan pemisah tetap di dalam peringatan.</p>
            </div>
        </div>
        <p class="suk-alert is-solid is-success" role="status">
            Padat. Pengiriman contoh berhasil.
        </p>
    </CatalogSection>

    <CatalogSection
        id="lencana"
        title="Lencana"
        component="SukBadge"
        usage="Padat, lembut, garis luar, pil, dan hitungan pada tombol ikon."
    >
        <div class="suk-row">
            <span class="suk-badge is-primary">Utama</span>
            <span class="suk-badge is-success">Valid</span>
            <span class="suk-badge is-danger">Gagal</span>
            <span class="suk-badge is-warning">Draf</span>
            <span class="suk-badge is-soft is-primary">Lunak</span>
            <span class="suk-badge is-outline is-danger">Garis</span>
            <span class="suk-badge is-pill is-info">Pil</span>
        </div>
        <div class="suk-row">
            <button type="button" class="suk-btn is-primary">
                Pesan <span class="suk-badge is-light">4</span>
            </button>
            <button
                type="button"
                class="suk-icon-btn"
                aria-label="Notifikasi, 3 baru"
            >
                <i class="ri-notification-3-line" aria-hidden="true" />
                <span class="suk-badge is-danger suk-count">3</span>
            </button>
        </div>
    </CatalogSection>

    <CatalogSection
        id="progres"
        title="Progres"
        component="SukProgress"
        usage="Warna, label, tinggi, garis, dan batang bertumpuk."
    >
        <p class="suk-label">Capaian contoh 63%</p>
        <div
            class="suk-progress"
            role="progressbar"
            aria-valuenow="63"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-label="Capaian 63 persen"
        >
            <span style="width: 63%" />
        </div>
        <div
            class="suk-progress is-lg is-striped"
            role="progressbar"
            aria-valuenow="40"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-label="Progres bergaris 40 persen"
        >
            <span style="width: 40%; background: var(--suk-success)" />
        </div>
        <div class="suk-stack-bar" aria-hidden="true">
            <span style="width: 40%" /><span style="width: 25%" /><span
                style="width: 15%"
            />
        </div>
        <p class="suk-label">
            Batang bertumpuk: 40% utama, 25% berhasil, 15% peringatan.
        </p>
    </CatalogSection>

    <CatalogSection
        id="kerangka"
        title="Kerangka"
        component="SukSkeleton"
        usage="Garis teks, kartu, dan denyut. Diam jika gerak dikurangi."
    >
        <div class="suk-block" aria-hidden="true">
            <div class="suk-bone is-pulse" style="width: 40%" />
            <div class="suk-bone is-pulse" />
            <div class="suk-bone is-pulse" style="width: 70%" />
        </div>
        <p class="suk-label" role="status">
            Kerangka memuat contoh. Bukan data kosong.
        </p>
    </CatalogSection>

    <CatalogSection
        id="toast"
        title="Pemberitahuan"
        component="SukToast"
        usage="Berhasil 4 detik, info 5 detik, peringatan 6 detik, gagal 8 detik. Semua bisa ditutup."
    >
        <div class="suk-row">
            <button
                type="button"
                class="suk-btn is-success"
                @click="notify('success')"
            >
                Berhasil
            </button>
            <button
                type="button"
                class="suk-btn is-info"
                @click="notify('info')"
            >
                Info
            </button>
            <button
                type="button"
                class="suk-btn is-warning"
                @click="notify('warning')"
            >
                Peringatan
            </button>
            <button
                type="button"
                class="suk-btn is-danger"
                @click="notify('error')"
            >
                Gagal
            </button>
        </div>
    </CatalogSection>

    <CatalogSection
        id="pita"
        title="Pita"
        component="SukRibbon"
        usage="Pita kanan dan kiri pada kartu."
    >
        <div class="suk-row">
            <article class="suk-card" style="position: relative; width: 180px">
                <span class="suk-ribbon">Demo</span>
                <div class="suk-card-body">Pita kanan</div>
            </article>
            <article class="suk-card" style="position: relative; width: 180px">
                <span class="suk-ribbon is-left">Draf</span>
                <div class="suk-card-body">Pita kiri</div>
            </article>
        </div>
    </CatalogSection>
</template>
