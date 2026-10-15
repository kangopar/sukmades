<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';

const slides = [
    {
        src: '/images/slider-loket.jpg',
        title: 'Loket pelayanan desa',
        caption:
            'Petugas membantu warga di meja layanan. Gambar ilustrasi demo, bukan foto instansi resmi.',
    },
    {
        src: '/images/slider-kiosk.jpg',
        title: 'Kios informasi layanan',
        caption:
            'Layar informasi di balai desa menampilkan ringkasan layanan. Bukan sistem produksi.',
    },
    {
        src: '/images/slider-meja.jpg',
        title: 'Meja dokumen pelayanan',
        caption:
            'Penataan berkas layanan di ruang kerja desa. Tidak memuat identitas warga.',
    },
];

const index = ref(0);
const playing = ref(true);
const pointerInside = ref(false);
const focusInside = ref(false);
let timer = 0;

function reducedMotion(): boolean {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function stopTimer(): void {
    window.clearInterval(timer);
    timer = 0;
}

function startTimer(): void {
    stopTimer();

    if (
        !playing.value ||
        pointerInside.value ||
        focusInside.value ||
        reducedMotion()
    ) {
        return;
    }

    timer = window.setInterval(() => {
        index.value = (index.value + 1) % slides.length;
    }, 6000);
}

function show(next: number): void {
    index.value = (next + slides.length) % slides.length;
    startTimer();
}

function togglePlay(): void {
    playing.value = !playing.value;
    startTimer();
}

function onFocusOut(event: FocusEvent): void {
    const next = event.relatedTarget;

    if (
        next instanceof Node &&
        event.currentTarget instanceof Node &&
        event.currentTarget.contains(next)
    ) {
        return;
    }

    focusInside.value = false;
    startTimer();
}

function onKeydown(event: KeyboardEvent): void {
    if (event.key === 'ArrowLeft') {
        event.preventDefault();
        show(index.value - 1);
    }

    if (event.key === 'ArrowRight') {
        event.preventDefault();
        show(index.value + 1);
    }
}

onMounted(() => {
    if (reducedMotion()) {
        playing.value = false;
    }

    startTimer();
});

onUnmounted(stopTimer);
</script>

<template>
    <section
        class="pub-slider"
        aria-roledescription="carousel"
        aria-label="Layanan informasi publik"
        @mouseenter="
            pointerInside = true;
            stopTimer();
        "
        @mouseleave="
            pointerInside = false;
            startTimer();
        "
        @focusin="
            focusInside = true;
            stopTimer();
        "
        @focusout="onFocusOut"
        @keydown="onKeydown"
    >
        <div class="relative overflow-hidden rounded">
            <img
                :src="slides[index].src"
                :alt="slides[index].title"
                class="h-[320px] w-full object-cover lg:h-[420px]"
            />
            <p
                class="absolute right-14 bottom-3 left-14 rounded bg-black/55 px-3 py-2 text-[13px] text-white"
            >
                {{ slides[index].caption }}
            </p>
            <button
                type="button"
                class="pub-slider-arrow left-3"
                aria-label="Slide sebelumnya"
                @click="show(index - 1)"
            >
                <i class="ri-arrow-left-s-line text-xl" aria-hidden="true" />
            </button>
            <button
                type="button"
                class="pub-slider-arrow right-3"
                aria-label="Slide berikutnya"
                @click="show(index + 1)"
            >
                <i class="ri-arrow-right-s-line text-xl" aria-hidden="true" />
            </button>
        </div>
        <div class="mt-3 flex items-center justify-between gap-3">
            <p class="text-[15px] font-medium text-[var(--pub-heading)]">
                {{ slides[index].title }}
            </p>
            <div class="flex items-center gap-2">
                <div class="flex gap-2" role="group" aria-label="Pilih slide">
                    <button
                        v-for="(slide, slideIndex) in slides"
                        :key="slide.src"
                        type="button"
                        class="size-2.5 rounded-full"
                        :class="
                            slideIndex === index
                                ? 'bg-[var(--pub-primary)]'
                                : 'bg-[var(--pub-border)]'
                        "
                        :aria-label="slide.title"
                        :aria-pressed="slideIndex === index"
                        @click="show(slideIndex)"
                    />
                </div>
                <button
                    type="button"
                    class="inline-flex size-9 items-center justify-center rounded border border-[var(--pub-border)] text-[var(--pub-text)]"
                    :aria-pressed="!playing"
                    :aria-label="playing ? 'Jeda slider' : 'Putar slider'"
                    @click="togglePlay"
                >
                    <i
                        :class="playing ? 'ri-pause-line' : 'ri-play-line'"
                        class="text-base"
                        aria-hidden="true"
                    />
                </button>
            </div>
        </div>
    </section>
</template>
