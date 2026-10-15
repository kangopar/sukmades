<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import DemoLoad from '@/components/public/DemoLoad.vue';
import {
    districtByCode,
    districtPath,
    servicesInVillage,
    statusLabel,
    surveyPath,
    surveysForVillage,
    unitLabel,
    villageByCode,
} from '@/data/demo';

const props = defineProps<{ code: string }>();
const village = computed(() => villageByCode(props.code));
const district = computed(() =>
    village.value ? districtByCode(village.value.districtCode) : undefined,
);
const serviceList = computed(() =>
    village.value ? servicesInVillage(village.value.code) : [],
);
const surveyList = computed(() =>
    village.value ? surveysForVillage(village.value.code) : [],
);
const serviceHref = computed(() => {
    if (!village.value) {
        return '/kecamatan';
    }

    const prefix = village.value.kind === 'kelurahan' ? '/kelurahan' : '/desa';

    return `${prefix}/${village.value.code}/layanan`;
});
</script>

<template>
    <Head
        :title="
            village ? `${unitLabel(village.kind)} ${village.name}` : 'Unit demo'
        "
    />
    <DemoLoad>
        <p
            v-if="!village"
            class="rounded-xl border border-red-700 bg-red-50 p-6 text-red-800"
            role="alert"
        >
            Desa atau kelurahan demo tidak ditemukan.
        </p>
        <template v-else>
            <p class="text-sm">
                <Link href="/kecamatan" class="text-[#14532D] underline"
                    >Direktori</Link
                >
                <span v-if="district">
                    /
                    <Link
                        :href="districtPath(district.code)"
                        class="text-[#14532D] underline"
                        >{{ district.name }}</Link
                    ></span
                >
            </p>
            <p class="mt-3 text-sm font-medium text-[#0F766E]">
                {{ unitLabel(village.kind) }} · DEMO
            </p>
            <h1 class="mt-1 text-3xl font-semibold">{{ village.name }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6">
                Profil ini fiktif. Domisili responden pada survei tidak otomatis
                sama dengan unit layanan ini.
            </p>
            <dl class="mt-6 grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <dt class="text-sm">Jenis unit</dt>
                    <dd class="font-semibold">{{ unitLabel(village.kind) }}</dd>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <dt class="text-sm">Kecamatan</dt>
                    <dd class="font-semibold">{{ district?.name }}</dd>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <dt class="text-sm">Kode demo</dt>
                    <dd class="font-semibold">{{ village.code }}</dd>
                </div>
            </dl>
            <div class="mt-6 flex flex-wrap gap-3">
                <Link
                    :href="serviceHref"
                    class="inline-flex min-h-11 items-center rounded-md bg-[#14532D] px-4 font-medium text-white"
                >
                    Daftar layanan
                </Link>
            </div>
            <section class="mt-8">
                <h2 class="text-2xl font-semibold">Layanan</h2>
                <p
                    v-if="serviceList.length === 0"
                    class="mt-3 rounded-xl border border-slate-200 bg-white p-5"
                >
                    Belum ada layanan demo pada unit ini.
                </p>
                <ul v-else class="mt-3 grid gap-3 md:grid-cols-2">
                    <li
                        v-for="service in serviceList"
                        :key="service.code"
                        class="rounded-xl border border-slate-200 bg-white p-4"
                    >
                        <h3 class="font-semibold">{{ service.name }}</h3>
                        <p class="mt-1 text-sm">{{ service.summary }}</p>
                    </li>
                </ul>
            </section>
            <section class="mt-8">
                <h2 class="text-2xl font-semibold">Survei</h2>
                <p
                    v-if="surveyList.length === 0"
                    class="mt-3 rounded-xl border border-slate-200 bg-white p-5"
                >
                    Belum ada survei demo pada unit ini.
                </p>
                <ul v-else class="mt-3 space-y-3">
                    <li
                        v-for="survey in surveyList"
                        :key="survey.token"
                        class="rounded-xl border border-slate-200 bg-white p-4"
                    >
                        <p class="text-sm font-medium text-[#0F766E]">
                            {{ statusLabel(survey.status) }}
                        </p>
                        <h3 class="font-semibold">{{ survey.name }}</h3>
                        <Link
                            :href="surveyPath(survey.token)"
                            class="mt-2 inline-flex min-h-11 items-center text-[#14532D] underline"
                            >Buka status atau formulir</Link
                        >
                    </li>
                </ul>
            </section>
        </template>
    </DemoLoad>
</template>
