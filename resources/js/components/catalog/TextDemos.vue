<script setup lang="ts">
import CatalogSection from '@/components/catalog/CatalogSection.vue';
</script>

<template>
    <CatalogSection
        id="tipografi"
        title="Tipografi"
        component="SukType"
        usage="Judul, tampilan, lead, kode, dan kutipan."
    >
        <p class="suk-display">Tampilan</p>
        <h3>Judul bagian</h3>
        <p class="suk-lead">Paragraf lead untuk pengantar singkat.</p>
        <p>
            Teks biasa dengan <code>kode sebaris</code> dan
            <strong>tebal</strong>.
        </p>
        <blockquote class="suk-quote">
            Kutipan contoh. Bukan naskah peraturan.
        </blockquote>
    </CatalogSection>

    <CatalogSection
        id="daftar"
        title="Daftar"
        component="SukList"
        usage="Biasa, aktif, rata, bernomor, dan mendatar."
    >
        <ul class="suk-list">
            <li class="is-active">Butir aktif</li>
            <li>Butir biasa</li>
        </ul>
        <ul class="suk-list is-flush">
            <li>Daftar rata tanpa garis luar</li>
        </ul>
        <ol class="suk-list">
            <li>Pertama</li>
            <li>Kedua</li>
        </ol>
        <ul class="suk-list is-row">
            <li>Kiri</li>
            <li>Kanan</li>
        </ul>
    </CatalogSection>

    <CatalogSection
        id="tautan"
        title="Tautan"
        component="SukLink"
        usage="Warna utama, garis bawah, ofset, dan redup."
    >
        <p class="suk-row">
            <a class="suk-link" href="#warna">Utama</a>
            <a class="suk-link is-offset" href="#warna">Ofset</a>
            <a class="suk-link is-muted" href="#warna">Redup</a>
            <a class="suk-link" href="#warna" style="color: var(--suk-danger)"
                >Bahaya</a
            >
        </p>
    </CatalogSection>
</template>
