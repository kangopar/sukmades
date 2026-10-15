<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import DemoLoad from '@/components/public/DemoLoad.vue';
import PublicHeroSlider from '@/components/public/PublicHeroSlider.vue';
import {
    activeSurveys,
    demoResult,
    districtByCode,
    districtPath,
    districts,
    faqItems,
    formatDate,
    guideSteps,
    servicePath,
    services,
    statusLabel,
    surveyPath,
    surveys,
    unitLabel,
    villageByCode,
    villages,
    villagesInDistrict,
} from '@/data/demo';

const props = withDefaults(
    defineProps<{
        categories?: { name: string; icon: string }[];
    }>(),
    {
        categories: () => [],
    },
);

const query = ref('');
const districtCode = ref('');

const needle = computed(() => query.value.trim().toLowerCase());

const filteredDistricts = computed(() =>
    districts.filter((district) => {
        const matchesDistrict =
            districtCode.value === '' || district.code === districtCode.value;
        const matchesQuery =
            needle.value === '' ||
            district.name.toLowerCase().includes(needle.value);

        return matchesDistrict && matchesQuery;
    }),
);

const filteredVillages = computed(() =>
    villages.filter((village) => {
        const matchesDistrict =
            districtCode.value === '' ||
            village.districtCode === districtCode.value;
        const matchesQuery =
            needle.value === '' ||
            village.name.toLowerCase().includes(needle.value);

        return matchesDistrict && matchesQuery;
    }),
);

const filteredServices = computed(() =>
    services.filter((service) => {
        const village = villageByCode(service.villageCode);
        const matchesDistrict =
            districtCode.value === '' ||
            village?.districtCode === districtCode.value;
        const matchesQuery =
            needle.value === '' ||
            service.name.toLowerCase().includes(needle.value) ||
            (village?.name.toLowerCase().includes(needle.value) ?? false);

        return matchesDistrict && matchesQuery && service.popular;
    }),
);

const filteredSurveys = computed(() =>
    activeSurveys().filter((survey) => {
        const village = villageByCode(survey.villageCode);
        const matchesDistrict =
            districtCode.value === '' ||
            village?.districtCode === districtCode.value;
        const matchesQuery =
            needle.value === '' ||
            survey.name.toLowerCase().includes(needle.value) ||
            (village?.name.toLowerCase().includes(needle.value) ?? false);

        return matchesDistrict && matchesQuery;
    }),
);

const resultVillage = villageByCode(demoResult.villageCode);
const stepIcons = [
    'ri-map-pin-line',
    'ri-book-open-line',
    'ri-checkbox-circle-line',
];
</script>

<template>
    <Head title="Beranda" />
    <DemoLoad>
        <section class="pub-hero">
            <div class="pub-container grid items-center gap-8 lg:grid-cols-2">
                <div>
                    <p
                        class="text-[13px] font-medium text-[var(--pub-success)]"
                    >
                        Kabupaten Banyuwangi · DEMO
                    </p>
                    <h1 class="pub-display mt-3">
                        Temukan layanan desa, lalu nilai yang sedang berjalan
                    </h1>
                    <p
                        class="mt-3 text-[16px] leading-7 text-[var(--pub-muted)]"
                    >
                        Cari desa atau kelurahan demo, baca standar pelayanan,
                        lalu isi survei yang sedang berjalan.
                    </p>
                    <form
                        class="pub-card mt-4 grid overflow-hidden lg:grid-cols-[1fr_9rem_auto]"
                        role="search"
                        @submit.prevent
                    >
                        <label class="sr-only" for="cari-demo"
                            >Cari desa, kelurahan, atau layanan</label
                        >
                        <input
                            id="cari-demo"
                            v-model="query"
                            type="search"
                            placeholder="Desa, kelurahan, atau layanan"
                            class="h-[45px] border-0 bg-transparent px-3 text-[13px]"
                        />
                        <label class="sr-only" for="kecamatan-demo"
                            >Kecamatan</label
                        >
                        <select
                            id="kecamatan-demo"
                            v-model="districtCode"
                            class="h-[45px] border-0 border-t border-[var(--pub-border)] bg-transparent px-3 text-[13px] lg:border-t-0 lg:border-l"
                        >
                            <option value="">Semua kecamatan demo</option>
                            <option
                                v-for="district in districts"
                                :key="district.code"
                                :value="district.code"
                            >
                                {{ district.name }}
                            </option>
                        </select>
                        <button type="submit" class="pub-btn rounded-none">
                            <i class="ri-search-2-line" aria-hidden="true" />
                            Cari
                        </button>
                    </form>
                    <p
                        class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-[13px]"
                    >
                        <span
                            class="inline-flex items-center gap-1 font-medium text-[var(--pub-danger)]"
                        >
                            <i class="ri-price-tag-3-line" aria-hidden="true" />
                            Kecamatan demo:
                        </span>
                        <button
                            v-for="district in districts"
                            :key="district.code"
                            type="button"
                            class="inline-flex min-h-11 items-center font-medium text-[var(--pub-link)]"
                            @click="districtCode = district.code"
                        >
                            {{ district.name }}
                        </button>
                        <span class="text-[var(--pub-muted)]"
                            >{{ filteredVillages.length }} unit demo</span
                        >
                    </p>
                </div>
                <PublicHeroSlider />
            </div>
        </section>

        <section v-if="props.categories.length > 0" class="pub-section">
            <div class="pub-container">
                <h2 class="pub-display">Kategori pelayanan desa</h2>
                <ul class="mt-6 grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
                    <li v-for="category in props.categories" :key="category.name" class="pub-card p-4">
                        <i :class="category.icon" class="pub-icon" aria-hidden="true" />
                        <p class="mt-3 text-[14px] font-medium">{{ category.name }}</p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="pub-section">
            <div class="pub-container">
                <h2 class="pub-display">Cara memakai halaman ini</h2>
                <ol class="mt-6 grid gap-6 md:grid-cols-3">
                    <li v-for="(step, index) in guideSteps" :key="step">
                        <i
                            :class="stepIcons[index]"
                            class="pub-icon"
                            aria-hidden="true"
                        />
                        <p class="pub-num mt-4">{{ index + 1 }}</p>
                        <p
                            class="mt-2 text-[13px] leading-6 text-[var(--pub-muted)]"
                        >
                            {{ step }}
                        </p>
                    </li>
                </ol>
            </div>
        </section>

        <section class="pub-section bg-[var(--pub-hero)]">
            <div class="pub-container">
                <h2 class="pub-display">Direktori kecamatan</h2>
                <p
                    v-if="filteredDistricts.length === 0"
                    class="pub-card mt-6 p-4"
                >
                    Tidak ada kecamatan demo yang cocok dengan pencarian.
                </p>
                <ul v-else class="mt-6 grid gap-6 md:grid-cols-3">
                    <li
                        v-for="district in filteredDistricts"
                        :key="district.code"
                    >
                        <Link
                            :href="districtPath(district.code)"
                            class="pub-card flex min-h-11 flex-col p-4"
                        >
                            <i
                                class="ri-map-pin-2-line pub-icon"
                                aria-hidden="true"
                            />
                            <span
                                class="mt-4 text-[15px] font-medium text-[var(--pub-heading)]"
                                >{{ district.name }}</span
                            >
                            <span
                                class="mt-1 text-[13px] text-[var(--pub-muted)]"
                                >{{
                                    villagesInDistrict(district.code).length
                                }}
                                desa dan kelurahan demo</span
                            >
                        </Link>
                    </li>
                </ul>
            </div>
        </section>

        <section class="pub-section">
            <div class="pub-container">
                <h2 class="pub-display">Layanan yang sering dilihat</h2>
                <p
                    v-if="filteredServices.length === 0"
                    class="pub-card mt-6 p-4"
                >
                    Tidak ada layanan populer pada filter ini.
                </p>
                <ul v-else class="mt-6 grid gap-6 lg:grid-cols-3">
                    <li
                        v-for="service in filteredServices"
                        :key="service.code"
                        class="pub-card flex flex-col p-4"
                    >
                        <span class="pub-badge">DEMO</span>
                        <h3 class="mt-3">{{ service.name }}</h3>
                        <p
                            class="mt-2 flex items-center gap-1 text-[13px] text-[var(--pub-muted)]"
                        >
                            <i class="ri-building-line" aria-hidden="true" />
                            {{ villageByCode(service.villageCode)?.name }}
                        </p>
                        <p
                            class="mt-1 flex items-center gap-1 text-[13px] text-[var(--pub-muted)]"
                        >
                            <i class="ri-map-pin-2-line" aria-hidden="true" />
                            {{
                                districtByCode(
                                    villageByCode(service.villageCode)
                                        ?.districtCode ?? '',
                                )?.name
                            }}
                        </p>
                        <p class="mt-3 flex-1 text-[13px] leading-6">
                            {{ service.summary }}
                        </p>
                        <Link
                            :href="servicePath(service.code)"
                            class="mt-4 inline-flex min-h-11 items-center gap-1 font-medium text-[var(--pub-link)]"
                        >
                            Lihat 14 komponen
                            <i class="ri-arrow-right-line" aria-hidden="true" />
                        </Link>
                    </li>
                </ul>
            </div>
        </section>

        <section class="pub-section bg-[var(--pub-hero)]">
            <div class="pub-container">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <h2 class="pub-display">Survei sedang berjalan</h2>
                    <Link
                        href="/survei"
                        class="inline-flex min-h-11 items-center gap-1 font-medium text-[var(--pub-link)]"
                    >
                        Semua status
                        <i class="ri-arrow-right-line" aria-hidden="true" />
                    </Link>
                </div>
                <p
                    v-if="filteredSurveys.length === 0"
                    class="pub-card mt-6 p-4"
                >
                    Tidak ada survei berjalan pada filter ini. Survei yang tutup
                    tetap ada di daftar survei.
                </p>
                <ul v-else class="mt-6 grid gap-6 md:grid-cols-2">
                    <li
                        v-for="survey in filteredSurveys"
                        :key="survey.token"
                        class="pub-card p-4"
                    >
                        <span class="pub-badge"
                            >{{ statusLabel(survey.status) }} · DEMO</span
                        >
                        <h3 class="mt-3">{{ survey.name }}</h3>
                        <p class="mt-2 text-[13px] text-[var(--pub-muted)]">
                            {{ formatDate(survey.startDate) }} –
                            {{ formatDate(survey.endDate) }} WIB
                        </p>
                        <Link
                            :href="surveyPath(survey.token)"
                            class="pub-btn mt-4"
                            >Buka survei</Link
                        >
                    </li>
                </ul>
            </div>
        </section>

        <section class="pub-section">
            <div class="pub-container">
                <div class="pub-band">
                    <h2 class="pub-display">Ringkasan hasil demo</h2>
                    <p class="mt-2 max-w-3xl text-[13px] leading-6">
                        {{
                            resultVillage
                                ? `${unitLabel(resultVillage.kind)} ${resultVillage.name}`
                                : 'Unit demo'
                        }}. Ini agregat pengiriman demo, bukan rata-rata unik
                        penduduk dan bukan sampel acak yang representatif.
                        Indeks mutu tidak ditampilkan karena bobot belum
                        dikunci.
                    </p>
                    <dl class="mt-6 grid grid-cols-2 gap-6 lg:grid-cols-4">
                        <div>
                            <dt class="text-[13px]">Pengiriman valid</dt>
                            <dd class="text-[32px] font-semibold">
                                {{ demoResult.validSubmissions }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[13px]">Responden unik</dt>
                            <dd class="text-[32px] font-semibold">
                                {{ demoResult.uniqueRespondents }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[13px]">Jawaban valid per unsur</dt>
                            <dd class="text-[32px] font-semibold">
                                {{ demoResult.validAnswers }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[13px]">Pembatalan sah</dt>
                            <dd class="text-[32px] font-semibold">
                                {{ demoResult.cancelled }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <section class="pub-section bg-[var(--pub-hero)]">
            <div class="pub-container">
                <h2 class="pub-display">Pertanyaan yang sering diajukan</h2>
                <div class="mt-6 grid gap-6">
                    <details
                        v-for="item in faqItems.slice(0, 3)"
                        :key="item.question"
                        class="pub-card p-4"
                    >
                        <summary
                            class="min-h-11 cursor-pointer text-[15px] font-medium text-[var(--pub-heading)]"
                        >
                            {{ item.question }}
                        </summary>
                        <p
                            class="mt-2 text-[13px] leading-6 text-[var(--pub-muted)]"
                        >
                            {{ item.answer }}
                        </p>
                    </details>
                </div>
                <Link
                    href="/faq"
                    class="mt-4 inline-flex min-h-11 items-center gap-1 font-medium text-[var(--pub-link)]"
                >
                    FAQ selengkapnya
                    <i class="ri-arrow-right-line" aria-hidden="true" />
                </Link>
            </div>
        </section>

        <section class="pub-section">
            <div class="pub-container">
                <div class="pub-card px-4 py-8">
                    <h2 class="pub-display">Siap melihat survei demo?</h2>
                    <p
                        class="mt-2 max-w-2xl text-[13px] leading-6 text-[var(--pub-muted)]"
                    >
                        Daftar memuat survei berjalan, belum mulai, selesai,
                        dijeda, dan kuota penuh.
                    </p>
                    <Link href="/survei" class="pub-btn mt-4"
                        >Buka daftar survei</Link
                    >
                </div>
            </div>
        </section>
        <p class="sr-only">{{ surveys.length }} survei demo tersedia.</p>
    </DemoLoad>
</template>
