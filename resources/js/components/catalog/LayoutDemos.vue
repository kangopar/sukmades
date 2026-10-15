<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import CatalogSection from '@/components/catalog/CatalogSection.vue';

const slides = [
    { src: '/images/slider-loket.jpg', caption: 'Ilustrasi demo loket' },
    { src: '/images/slider-kiosk.jpg', caption: 'Ilustrasi demo kios' },
    { src: '/images/slider-meja.jpg', caption: 'Ilustrasi demo meja dokumen' },
];
const slide = ref(0);
const paused = ref(false);
let timer = 0;
let reduceMotion = false;

const tabs = ['Ringkas', 'Rinci', 'Catatan'] as const;
const tab = ref(0);
const pill = ref(0);
const panels = [
    'Ringkasan contoh, bukan laporan resmi.',
    'Rincian tetap di dalam tab.',
    'Catatan demo tidak disimpan.',
];

const openItems = ref<string[]>(['satu']);

function show(next: number): void {
    slide.value = (next + slides.length) % slides.length;
}

function tick(): void {
    if (!paused.value && !reduceMotion) {
        show(slide.value + 1);
    }
}

function onTabKey(
    event: KeyboardEvent,
    index: number,
    which: 'line' | 'pill',
): void {
    const last = tabs.length - 1;
    let next = index;

    if (event.key === 'ArrowRight') {
        next = index === last ? 0 : index + 1;
    } else if (event.key === 'ArrowLeft') {
        next = index === 0 ? last : index - 1;
    } else if (event.key === 'Home') {
        next = 0;
    } else if (event.key === 'End') {
        next = last;
    } else {
        return;
    }

    event.preventDefault();
    if (which === 'line') {
        tab.value = next;
    } else {
        pill.value = next;
    }
    (event.currentTarget as HTMLElement).parentElement
        ?.querySelectorAll<HTMLButtonElement>('[role="tab"]')
        [next]?.focus();
}

function onAccordionKey(event: KeyboardEvent): void {
    const buttons = [
        ...(event.currentTarget as HTMLElement).querySelectorAll('button'),
    ];
    const index = buttons.indexOf(event.target as HTMLButtonElement);

    if (index < 0) {
        return;
    }

    let next = index;

    if (event.key === 'ArrowDown') {
        next = Math.min(buttons.length - 1, index + 1);
    } else if (event.key === 'ArrowUp') {
        next = Math.max(0, index - 1);
    } else if (event.key === 'Home') {
        next = 0;
    } else if (event.key === 'End') {
        next = buttons.length - 1;
    } else {
        return;
    }

    event.preventDefault();
    buttons[next]?.focus();
}

function toggleItem(id: string): void {
    openItems.value = openItems.value.includes(id)
        ? openItems.value.filter((item) => item !== id)
        : [...openItems.value, id];
}

const caption = computed(() => slides[slide.value]?.caption ?? '');

onMounted(() => {
    reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    ).matches;
    if (!reduceMotion) {
        timer = window.setInterval(tick, 5000);
    }
});

onUnmounted(() => {
    window.clearInterval(timer);
});
</script>

<template>
    <CatalogSection
        id="warna"
        title="Warna"
        component="token semantik"
        usage="Utama, sekunder, berhasil, bahaya, peringatan, info, terang, dan gelap."
    >
        <div class="suk-row">
            <div
                v-for="item in [
                    { id: 'primary', label: 'utama' },
                    { id: 'secondary', label: 'sekunder' },
                    { id: 'success', label: 'berhasil' },
                    { id: 'danger', label: 'bahaya' },
                    { id: 'warning', label: 'peringatan' },
                    { id: 'info', label: 'info' },
                    { id: 'light', label: 'terang' },
                    { id: 'dark', label: 'gelap' },
                ]"
                :key="item.id"
                class="suk-swatch"
            >
                <span :style="{ background: `var(--suk-${item.id})` }" />
                <small>{{ item.label }}</small>
            </div>
        </div>
    </CatalogSection>

    <CatalogSection
        id="kartu"
        title="Kartu"
        component="SukCard"
        usage="Kepala, isi, kaki, gambar, mendatar, dan garis warna."
    >
        <article class="suk-card">
            <header class="suk-card-head"><h3>Kepala kartu</h3></header>
            <div class="suk-card-body">Isi kartu demo.</div>
            <footer class="suk-card-foot">Kaki kartu</footer>
        </article>
        <article class="suk-card is-horizontal">
            <img
                src="/images/slider-loket.jpg"
                alt="Ilustrasi demo loket pelayanan"
            />
            <div class="suk-card-body">
                Kartu mendatar memakai gambar lokal.
            </div>
        </article>
        <article class="suk-card is-primary">
            <div class="suk-card-body">Kartu dengan garis warna utama.</div>
        </article>
    </CatalogSection>

    <CatalogSection
        id="carousel"
        title="Carousel"
        component="SukCarousel"
        usage="Kontrol, indikator, jeda, dan timer yang dibersihkan. Diam jika gerak dikurangi."
    >
        <figure class="suk-carousel">
            <img :src="slides[slide].src" :alt="caption" />
            <figcaption>{{ caption }}</figcaption>
            <div class="suk-carousel-nav">
                <button
                    type="button"
                    class="suk-icon-btn"
                    aria-label="Slide sebelumnya"
                    @click="show(slide - 1)"
                >
                    <i class="ri-arrow-left-s-line" aria-hidden="true" />
                </button>
                <button
                    type="button"
                    class="suk-icon-btn"
                    :aria-pressed="paused"
                    :aria-label="paused ? 'Putar carousel' : 'Jeda carousel'"
                    @click="paused = !paused"
                >
                    <i
                        :class="paused ? 'ri-play-line' : 'ri-pause-line'"
                        aria-hidden="true"
                    />
                </button>
                <button
                    type="button"
                    class="suk-icon-btn"
                    aria-label="Slide berikutnya"
                    @click="show(slide + 1)"
                >
                    <i class="ri-arrow-right-s-line" aria-hidden="true" />
                </button>
            </div>
        </figure>
        <div class="suk-row" role="tablist" aria-label="Indikator slide">
            <button
                v-for="(item, index) in slides"
                :key="item.src"
                type="button"
                class="suk-btn is-sm"
                :class="index === slide ? 'is-primary' : 'is-light'"
                :aria-selected="index === slide"
                @click="show(index)"
            >
                {{ index + 1 }}
            </button>
        </div>
    </CatalogSection>

    <CatalogSection
        id="grid"
        title="Kisi"
        component="SukGrid"
        usage="Dua belas kolom, lebar 6, 4, dan 3, serta sarang."
    >
        <div class="suk-grid">
            <div class="is-6">6</div>
            <div class="is-6">6</div>
            <div class="is-4">4</div>
            <div class="is-4">4</div>
            <div class="is-4">
                <div class="suk-grid">
                    <div class="is-6">Sarang</div>
                    <div class="is-6">Sarang</div>
                </div>
            </div>
            <div class="is-3">3</div>
            <div class="is-3">3</div>
            <div class="is-3">3</div>
            <div class="is-3">3</div>
        </div>
    </CatalogSection>

    <CatalogSection
        id="gambar"
        title="Gambar dan avatar"
        component="SukAvatar"
        usage="Gambar responsif, miniatur, figur, dan kelompok avatar."
    >
        <img
            class="w-full"
            src="/images/slider-kiosk.jpg"
            alt="Ilustrasi demo kios pelayanan"
        />
        <figure class="suk-thumb">
            <img src="/images/slider-meja.jpg" alt="" />
            <figcaption class="suk-label">Miniatur</figcaption>
        </figure>
        <div class="suk-row">
            <span class="suk-avatar is-sm" aria-hidden="true">S</span>
            <span class="suk-avatar" aria-hidden="true">D</span>
            <span class="suk-avatar is-lg" aria-hidden="true">K</span>
            <div class="suk-avatar-group" aria-label="Kelompok avatar demo">
                <span class="suk-avatar is-sm">A</span>
                <span class="suk-avatar is-sm">B</span>
                <span class="suk-avatar is-sm">C</span>
            </div>
        </div>
    </CatalogSection>

    <CatalogSection
        id="tab"
        title="Tab"
        component="SukTabs"
        usage="Garis dan pil. Panah, Home, dan End memindahkan tab."
    >
        <div class="suk-tabs" role="tablist" aria-label="Contoh garis">
            <button
                v-for="(label, index) in tabs"
                :id="`tab-garis-${index}`"
                :key="label"
                type="button"
                role="tab"
                :aria-selected="tab === index"
                :aria-controls="`panel-garis-${index}`"
                :tabindex="tab === index ? 0 : -1"
                @click="tab = index"
                @keydown="onTabKey($event, index, 'line')"
            >
                {{ label }}
            </button>
        </div>
        <div
            :id="`panel-garis-${tab}`"
            class="suk-panel"
            role="tabpanel"
            :aria-labelledby="`tab-garis-${tab}`"
        >
            {{ panels[tab] }}
        </div>
        <div class="suk-tabs is-pills" role="tablist" aria-label="Contoh pil">
            <button
                v-for="(label, index) in tabs"
                :id="`tab-pil-${index}`"
                :key="`pil-${label}`"
                type="button"
                role="tab"
                :aria-selected="pill === index"
                :tabindex="pill === index ? 0 : -1"
                @click="pill = index"
                @keydown="onTabKey($event, index, 'pill')"
            >
                {{ label }}
            </button>
        </div>
        <p class="suk-panel">{{ panels[pill] }}</p>
    </CatalogSection>

    <CatalogSection
        id="akordeon"
        title="Akordeon"
        component="SukAccordion"
        usage="Beberapa panel boleh terbuka. Tombol memakai aria-expanded."
    >
        <div class="suk-acc" @keydown="onAccordionKey">
            <h3>
                <button
                    type="button"
                    :aria-expanded="openItems.includes('satu')"
                    aria-controls="acc-satu"
                    @click="toggleItem('satu')"
                >
                    Panel satu
                </button>
            </h3>
            <div
                v-show="openItems.includes('satu')"
                id="acc-satu"
                role="region"
            >
                Isi panel satu. Tidak menyimpan apa pun.
            </div>
            <h3>
                <button
                    type="button"
                    :aria-expanded="openItems.includes('dua')"
                    aria-controls="acc-dua"
                    @click="toggleItem('dua')"
                >
                    Panel dua
                </button>
            </h3>
            <div v-show="openItems.includes('dua')" id="acc-dua" role="region">
                Isi panel dua dapat terbuka bersamaan.
            </div>
        </div>
    </CatalogSection>

    <CatalogSection
        id="media"
        title="Objek media"
        component="SukMedia"
        usage="Gambar dan teks, termasuk susunan bersarang."
    >
        <div class="suk-media">
            <img src="/images/slider-loket.jpg" alt="" />
            <div>
                <strong>Layanan demo</strong>
                <div class="suk-media" style="margin-top: 8px">
                    <img src="/images/slider-meja.jpg" alt="" />
                    <p>Objek bersarang memakai gambar lokal.</p>
                </div>
            </div>
        </div>
    </CatalogSection>

    <CatalogSection
        id="sematan"
        title="Sematan video"
        component="SukEmbed"
        usage="Rasio 16:9, 4:3, dan 1:1. Poster lokal, tanpa video pihak lain."
    >
        <div class="suk-grid">
            <div class="suk-frame is-16 is-6">
                <img
                    src="/images/slider-kiosk.jpg"
                    alt="Poster rasio 16 banding 9"
                />
            </div>
            <div class="suk-frame is-4 is-3">
                <img
                    src="/images/slider-loket.jpg"
                    alt="Poster rasio 4 banding 3"
                />
            </div>
            <div class="suk-frame is-1 is-3">
                <img
                    src="/images/slider-meja.jpg"
                    alt="Poster rasio 1 banding 1"
                />
            </div>
        </div>
    </CatalogSection>
</template>
