<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import DemoLoad from '@/components/public/DemoLoad.vue';
import {
    componentBody,
    districtByCode,
    orderedComponents,
    serviceByCode,
    statuteComponents,
    unitLabel,
    unitPath,
    villageByCode,
} from '@/data/demo';

const props = defineProps<{ code: string }>();
const service = computed(() => serviceByCode(props.code));
const village = computed(() =>
    service.value ? villageByCode(service.value.villageCode) : undefined,
);
const district = computed(() =>
    village.value ? districtByCode(village.value.districtCode) : undefined,
);
const facing = computed(() =>
    orderedComponents().filter((item) => item.userFacing),
);
const rest = computed(() =>
    orderedComponents().filter((item) => !item.userFacing),
);
</script>

<template>
    <Head :title="service?.name ?? 'Standar pelayanan'" />
    <DemoLoad>
        <p
            v-if="!service || !village"
            class="rounded-xl border border-red-700 bg-red-50 p-6 text-red-800"
            role="alert"
        >
            Layanan demo tidak ditemukan.
        </p>
        <template v-else>
            <p class="text-sm">
                <Link :href="unitPath(village)" class="text-[#14532D] underline"
                    >{{ unitLabel(village.kind) }} {{ village.name }}</Link
                >
                <span v-if="district"> · {{ district.name }}</span>
            </p>
            <p class="mt-3 text-sm font-medium text-[#0F766E]">
                Standar pelayanan · DEMO
            </p>
            <h1 class="mt-1 text-3xl font-semibold">{{ service.name }}</h1>
            <p class="mt-3 max-w-3xl text-sm leading-6">
                Empat belas komponen mengikuti urutan Pasal 21. Enam komponen
                yang langsung dipakai pengguna ditampilkan lebih dulu, dengan
                nomor undang-undang tetap. Komponen ini bukan pertanyaan survei.
            </p>
            <section class="mt-8">
                <h2 class="text-2xl font-semibold">Untuk pengguna layanan</h2>
                <ul class="mt-4 grid gap-4 lg:grid-cols-2">
                    <li
                        v-for="item in facing"
                        :key="item.number"
                        class="rounded-xl border border-slate-200 bg-white p-5"
                    >
                        <p class="text-sm font-medium text-[#0F766E]">
                            Komponen {{ item.number }} dari
                            {{ statuteComponents.length }}
                        </p>
                        <h3 class="mt-1 text-lg font-semibold">
                            {{ item.title }}
                        </h3>
                        <p class="mt-2 text-sm leading-6">
                            {{ componentBody(service.name, item) }}
                        </p>
                    </li>
                </ul>
            </section>
            <section class="mt-8">
                <h2 class="text-2xl font-semibold">
                    Komponen lain menurut Pasal 21
                </h2>
                <ul class="mt-4 grid gap-4 lg:grid-cols-2">
                    <li
                        v-for="item in rest"
                        :key="item.number"
                        class="rounded-xl border border-slate-200 bg-white p-5"
                    >
                        <p class="text-sm font-medium text-[#0F766E]">
                            Komponen {{ item.number }} dari
                            {{ statuteComponents.length }}
                        </p>
                        <h3 class="mt-1 text-lg font-semibold">
                            {{ item.title }}
                        </h3>
                        <p class="mt-2 text-sm leading-6">
                            {{ componentBody(service.name, item) }}
                        </p>
                    </li>
                </ul>
            </section>
        </template>
    </DemoLoad>
</template>
