<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

type District = { code: string; name: string; units: number };
type Place = { code: string; name: string; kind: string; district: string; districtName: string };
type ServiceCard = { code: string; name: string; village: string; district: string; path: string };
type Score = {
    name: string;
    year: number;
    territory: string;
    score: string | null;
    valid_submissions: number;
    unique_respondents: number;
    excluded: number;
    reason: string | null;
};
type SurveyCard = {
    token: string;
    name: string;
    village: string;
    district: string;
    period: string;
    availability: string;
};
type FaqCard = { id: number; category: string; question: string; answer: string };
const props = withDefaults(
    defineProps<{
        categories?: { name: string; icon: string; total: number }[];
        districts?: District[];
        places?: Place[];
        serviceCount?: number;
        publishedSurveyCount?: number;
        services?: ServiceCard[];
        openSurveys?: SurveyCard[];
        closedSurveys?: SurveyCard[];
        faqs?: FaqCard[];
        scores?: { ipkp: Score; ipak: Score };
        visitorSummary?: {
            active: true;
            pageviews: number | null;
            sessions: number | null;
            browsers: number | null;
            note: string;
        };
    }>(),
    {
        categories: () => [],
        districts: () => [],
        places: () => [],
        serviceCount: 0,
        publishedSurveyCount: 0,
        services: () => [],
        openSurveys: () => [],
        closedSurveys: () => [],
        faqs: () => [],
        scores: undefined,
        visitorSummary: () => ({
            active: true,
            pageviews: null,
            sessions: null,
            browsers: null,
            note: 'Ringkasan kunjungan belum dapat dimuat.',
        }),
    },
);

const query = ref('');
const districtCode = ref('');
const unitCode = ref('');
const needle = computed(() => query.value.trim().toLowerCase());
const blocked = computed(() => /^\d{16}$/.test(query.value.trim()));
const placeOptions = computed(() => props.places.filter((place) => districtCode.value === '' || place.district === districtCode.value));
const selectedPlace = computed(() => props.places.find((place) => place.code === unitCode.value));
const tones = ['pub-tone-navy', 'pub-tone-teal', 'pub-tone-amber', 'pub-tone-coral'];

watch(districtCode, () => {
    if (selectedPlace.value && selectedPlace.value.district !== districtCode.value) {
        unitCode.value = '';
    }
});

const filteredDistricts = computed(() =>
    props.districts.filter((district) => {
        if (blocked.value) {
            return false;
        }

        const matchesDistrict = districtCode.value === '' || district.code === districtCode.value;
        const matchesUnit = selectedPlace.value === undefined || selectedPlace.value.district === district.code;
        const matchesQuery = needle.value === '' || district.name.toLowerCase().includes(needle.value);

        return matchesDistrict && matchesUnit && matchesQuery;
    }),
);

const filteredServices = computed(() =>
    props.services.filter((service) => {
        if (blocked.value) {
            return false;
        }

        const matchesDistrict = districtCode.value === '' || props.districts.find((district) => district.code === districtCode.value)?.name === service.district;
        const matchesUnit = selectedPlace.value === undefined || selectedPlace.value.name === service.village;
        const matchesQuery =
            needle.value === '' ||
            service.name.toLowerCase().includes(needle.value) ||
            service.village.toLowerCase().includes(needle.value);

        return matchesDistrict && matchesUnit && matchesQuery;
    }),
);

const filteredOpen = computed(() => filterSurveys(props.openSurveys));
const filteredClosed = computed(() => filterSurveys(props.closedSurveys));

function scoreText(value: string | null | undefined): string {
    return value == null ? '—' : value.replace('.', ',');
}

function filterSurveys(rows: SurveyCard[]): SurveyCard[] {
    return rows.filter((survey) => {
        if (blocked.value) {
            return false;
        }

        const matchesDistrict = districtCode.value === '' || props.districts.find((district) => district.code === districtCode.value)?.name === survey.district;
        const matchesUnit = selectedPlace.value === undefined || selectedPlace.value.name === survey.village;
        const matchesQuery =
            needle.value === '' ||
            survey.name.toLowerCase().includes(needle.value) ||
            survey.village.toLowerCase().includes(needle.value);

        return matchesDistrict && matchesUnit && matchesQuery;
    });
}

</script>

<template>
    <Head title="Beranda">
        <meta
            head-key="description"
            name="description"
            content="Portal layanan desa Kabupaten Banyuwangi: wilayah, layanan yang standarnya terbit, hasil survei yang sudah disetujui, dan pertanyaan yang sudah diterbitkan."
        />
    </Head>
    <section class="pub-hero">
        <div class="pub-container grid items-center gap-8 lg:grid-cols-2">
            <div>
                <p class="text-[13px] font-medium text-[var(--pub-success)]">Sistem Informasi Pelayanan Publik</p>
                <h1 class="pub-display mt-3">Portal layanan desa Kabupaten Banyuwangi</h1>
                <p class="mt-3 text-[16px] leading-7 text-[var(--pub-muted)]">
                    Cari kecamatan, desa, atau layanan yang standarnya sudah diterbitkan.
                </p>
                <form class="pub-search mt-6" role="search" @submit.prevent>
                    <label class="sr-only" for="kecamatan-beranda">Kecamatan</label>
                    <select id="kecamatan-beranda" v-model="districtCode">
                        <option value="">Semua kecamatan</option>
                        <option v-for="district in districts" :key="district.code" :value="district.code">{{ district.name }}</option>
                    </select>
                    <label class="sr-only" for="desa-beranda">Desa atau kelurahan</label>
                    <select id="desa-beranda" v-model="unitCode">
                        <option value="">Semua desa</option>
                        <option v-for="place in placeOptions" :key="place.code" :value="place.code">{{ place.name }}</option>
                    </select>
                    <label class="sr-only" for="cari-beranda">Cari layanan</label>
                    <input id="cari-beranda" v-model="query" type="search" placeholder="Cari layanan" />
                    <button type="submit" class="pub-btn rounded-none">
                        <i class="ri-search-2-line" aria-hidden="true" />
                        Cari
                    </button>
                </form>
                <dl class="mt-6 grid grid-cols-2 gap-4">
                    <div class="pub-card pub-tone-navy flex flex-col p-4">
                        <dt class="order-2 mt-1 text-[13px] text-[var(--pub-muted)]">Kecamatan</dt>
                        <dd class="pub-num order-1">{{ districts.length }}</dd>
                    </div>
                    <div class="pub-card pub-tone-teal flex flex-col p-4">
                        <dt class="order-2 mt-1 text-[13px] text-[var(--pub-muted)]">Layanan</dt>
                        <dd class="pub-num order-1">{{ serviceCount }}</dd>
                    </div>
                </dl>
            </div>
            <img
                class="pub-hero-photo"
                src="/images/layanan-desa-banyuwangi.jpg"
                alt="Petugas melayani warga di loket pelayanan desa."
            />
        </div>
    </section>

    <section class="pub-section pub-wash-navy">
        <div class="pub-container">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="pub-display">Kecamatan</h2>
                <Link href="/direktori" class="inline-flex min-h-11 items-center font-medium text-[var(--pub-link)]">Lihat semua wilayah</Link>
            </div>
            <p v-if="filteredDistricts.length === 0" class="pub-card mt-6 p-4">Belum ada kecamatan yang ditampilkan untuk pencarian ini.</p>
            <ul v-else class="mt-6 grid gap-6 md:grid-cols-3">
                <li v-for="(district, index) in filteredDistricts" :key="district.code">
                    <Link :href="`/direktori/${district.code}`" class="pub-card flex min-h-11 flex-col p-4" :class="tones[index % tones.length]">
                        <i class="ri-map-pin-2-line pub-icon" aria-hidden="true" />
                        <span class="mt-4 text-[15px] font-medium text-[var(--pub-heading)]">{{ district.name }}</span>
                        <span class="mt-1 text-[13px] text-[var(--pub-muted)]">{{ district.units }} desa dan kelurahan</span>
                    </Link>
                </li>
            </ul>
        </div>
    </section>

    <section id="layanan" class="pub-section pub-wash-teal">
        <div class="pub-container">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="pub-display">Kategori layanan</h2>
                <Link href="/layanan" class="inline-flex min-h-11 items-center font-medium text-[var(--pub-link)]">Lihat semua layanan</Link>
            </div>
            <p v-if="categories.length === 0" class="pub-card mt-6 p-4">Belum ada kategori dengan layanan yang standarnya diterbitkan.</p>
            <ul v-else class="mt-6 grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
                <li v-for="(category, index) in categories" :key="category.name" class="pub-card p-4" :class="tones[index % tones.length]">
                    <i :class="category.icon" class="pub-icon" aria-hidden="true" />
                    <p class="mt-3 text-[14px] font-medium">{{ category.name }}</p>
                    <p class="mt-1 text-[13px] text-[var(--pub-muted)]">{{ category.total }} layanan</p>
                </li>
            </ul>
            <h3 id="layanan-terbit" class="pub-display mt-8">Layanan dengan standar terbit</h3>
            <p v-if="filteredServices.length === 0" class="pub-card mt-6 p-4">Belum ada layanan yang standarnya diterbitkan.</p>
            <ul v-else class="mt-6 grid gap-6 lg:grid-cols-3">
                <li v-for="service in filteredServices" :key="service.path || service.code" class="pub-card flex flex-col p-4">
                    <h3>{{ service.name }}</h3>
                    <p class="mt-2 flex items-center gap-1 text-[13px] text-[var(--pub-muted)]">
                        <i class="ri-building-line" aria-hidden="true" />
                        {{ service.village }}
                    </p>
                    <p class="mt-1 flex items-center gap-1 text-[13px] text-[var(--pub-muted)]">
                        <i class="ri-map-pin-2-line" aria-hidden="true" />
                        {{ service.district }}
                    </p>
                    <Link :href="service.path" class="mt-4 inline-flex min-h-11 items-center gap-1 font-medium text-[var(--pub-link)]">
                        Lihat layanan
                        <i class="ri-arrow-right-line" aria-hidden="true" />
                    </Link>
                </li>
            </ul>
        </div>
    </section>

    <section class="pub-section bg-[var(--pub-hero)]">
        <div class="pub-container">
            <h2 class="pub-display">Survei sedang berjalan</h2>
            <p v-if="filteredOpen.length === 0" class="pub-card mt-6 p-4">Tidak ada survei berjalan pada filter ini.</p>
            <ul v-else class="mt-6 grid gap-6 md:grid-cols-2">
                <li v-for="survey in filteredOpen" :key="survey.token" class="pub-card p-4">
                    <span class="pub-badge">{{ survey.availability }}</span>
                    <h3 class="mt-3">{{ survey.name }}</h3>
                    <p class="mt-2 text-[13px] text-[var(--pub-muted)]">{{ survey.village }} · {{ survey.period }}</p>
                    <Link :href="`/survei/${survey.token}`" class="pub-btn mt-4">Buka survei</Link>
                </li>
            </ul>
            <h2 class="pub-display mt-8">Survei yang sedang tutup</h2>
            <p v-if="filteredClosed.length === 0" class="pub-card mt-6 p-4">Tidak ada survei tutup yang diterbitkan pada filter ini.</p>
            <ul v-else class="mt-6 grid gap-6 md:grid-cols-2">
                <li v-for="survey in filteredClosed" :key="survey.token" class="pub-card p-4">
                    <span class="pub-badge">{{ survey.availability }}</span>
                    <h3 class="mt-3">{{ survey.name }}</h3>
                    <p class="mt-2 text-[13px] text-[var(--pub-muted)]">{{ survey.village }} · {{ survey.period }}</p>
                    <Link :href="`/survei/${survey.token}`" class="pub-btn mt-4">Lihat status</Link>
                </li>
            </ul>
        </div>
    </section>

    <section id="hasil" class="pub-section">
        <div class="pub-container">
            <div class="pub-band">
                <h2 class="pub-display">Hasil survei yang diterbitkan</h2>
                <p v-if="publishedSurveyCount === 0" class="mt-2 max-w-3xl text-[13px] leading-6">
                    Belum ada survei yang diterbitkan.
                </p>
                <p v-else class="mt-2 max-w-3xl text-[13px] leading-6">
                    {{ publishedSurveyCount }} survei sudah diterbitkan. Skor dihitung langsung dari jawaban yang tersimpan. Konfigurasi yang belum mencapai target responden tidak masuk skor.
                </p>
                <dl v-if="scores" class="mt-6 grid gap-6 sm:grid-cols-2">
                    <div v-for="item in [scores.ipkp, scores.ipak]" :key="item.name">
                        <dt class="text-[13px]">{{ item.name }} {{ item.year }}</dt>
                        <dd class="text-[32px] font-semibold">{{ scoreText(item.score) }}</dd>
                        <dd v-if="item.score" class="text-[13px]">{{ item.valid_submissions }} pengiriman valid · {{ item.unique_respondents }} responden unik</dd>
                    </div>
                </dl>
                <Link href="/hasil" class="mt-4 inline-flex min-h-11 items-center rounded bg-white px-4 font-medium text-[var(--pub-primary)]">Lihat hasil survei</Link>
            </div>
        </div>
    </section>

    <section class="pub-section bg-[var(--pub-hero)]">
        <div class="pub-container">
            <div class="pub-band">
                <h2 class="pub-display">Butuh bantuan?</h2>
                <p class="mt-2 max-w-3xl text-[13px] leading-6">
                    Baca pertanyaan yang sudah diterbitkan, atau kirim pesan lewat halaman kontak.
                </p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <Link href="/faq" class="pub-btn">Lihat semua FAQ</Link>
                    <Link href="/kontak" class="pub-btn-soft">Kontak</Link>
                </div>
            </div>
            <h2 class="pub-display mt-8">Pertanyaan yang sering diajukan</h2>
            <p v-if="faqs.length === 0" class="pub-card mt-6 p-4">Belum ada pertanyaan yang diterbitkan.</p>
            <div v-else class="mt-6 grid gap-6">
                <details v-for="item in faqs" :key="item.id" class="pub-card p-4">
                    <summary class="min-h-11 cursor-pointer text-[15px] font-medium text-[var(--pub-heading)]">{{ item.question }}</summary>
                    <div class="mt-2 text-[13px] leading-6 text-[var(--pub-muted)]" v-html="item.answer" />
                </details>
            </div>
        </div>
    </section>

    <section class="pub-section">
        <div class="pub-container">
            <div class="pub-card px-4 py-8">
                <h2 class="pub-display">Ringkasan kunjungan</h2>
                <p class="mt-2 max-w-2xl text-[13px] leading-6 text-[var(--pub-muted)]">
                    {{ visitorSummary.note }}
                </p>
                <dl v-if="(visitorSummary.pageviews ?? 0) > 0" class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div>
                        <dt class="text-[13px]">Tayangan halaman</dt>
                        <dd class="text-[32px] font-semibold">{{ visitorSummary.pageviews }}</dd>
                    </div>
                    <div>
                        <dt class="text-[13px]">Sesi kunjungan</dt>
                        <dd class="text-[32px] font-semibold">{{ visitorSummary.sessions === null ? 'Belum tersedia' : visitorSummary.sessions }}</dd>
                    </div>
                    <div>
                        <dt class="text-[13px]">Estimasi peramban</dt>
                        <dd class="text-[32px] font-semibold">{{ visitorSummary.browsers === null ? 'Belum tersedia' : visitorSummary.browsers }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>
</template>
