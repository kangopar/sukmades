<script setup lang="ts">
import CatalogSection from '@/components/catalog/CatalogSection.vue';
</script>

<template>
    <CatalogSection
        id="utilitas"
        title="Utilitas"
        component="kelas visual"
        usage="Garis, radius, tampilan, tumpukan, luapan, posisi, bayangan, lebar, tinggi, penunjuk, dan teks."
    >
        <div class="suk-util">
            <div class="suk-box">Garis</div>
            <div class="suk-box is-round">Radius</div>
            <div class="suk-box is-shadow">Bayangan</div>
            <div class="suk-box is-w">Lebar 50%</div>
            <div class="suk-box is-h">Tinggi 48 px</div>
            <div class="suk-overflow">
                Teks panjang yang meluap dan dapat digulir mendatar pada kotak
                sempit.
            </div>
            <div class="suk-pos"><span>Posisi absolut</span></div>
            <div class="suk-row">
                <span style="display: inline-block">inline-block</span>
                <span style="cursor: pointer">penunjuk</span>
                <span style="text-transform: uppercase">teks</span>
                <span style="z-index: 1">tumpukan</span>
            </div>
        </div>
    </CatalogSection>
</template>
