<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import DemoLoad from '@/components/public/DemoLoad.vue';
import {
    servicePath,
    servicesInVillage,
    unitLabel,
    unitPath,
    villageByCode,
} from '@/data/demo';

const props = defineProps<{ code: string }>();
const village = computed(() => villageByCode(props.code));
const serviceList = computed(() => servicesInVillage(props.code));
</script>

<template>
    <Head :title="village ? `Layanan ${village.name}` : 'Layanan demo'" />
    <DemoLoad>
        <p
            v-if="!village"
            class="rounded-xl border border-red-700 bg-red-50 p-6 text-red-800"
            role="alert"
        >
            Unit demo tidak ditemukan.
        </p>
        <template v-else>
            <p class="text-sm">
                <Link :href="unitPath(village)" class="text-[#14532D] underline"
                    >{{ unitLabel(village.kind) }} {{ village.name }}</Link
                >
            </p>
            <h1 class="mt-2 text-3xl font-semibold">
                Layanan {{ unitLabel(village.kind) }} {{ village.name }}
            </h1>
            <p class="mt-2 text-sm">
                Daftar ini demo. Standar yang ditampilkan bukan naskah resmi
                yang sudah diterbitkan.
            </p>
            <p
                v-if="serviceList.length === 0"
                class="mt-6 rounded-xl border border-slate-200 bg-white p-6"
            >
                Belum ada layanan demo pada unit ini.
            </p>
            <ul v-else class="mt-6 grid gap-4 md:grid-cols-2">
                <li
                    v-for="service in serviceList"
                    :key="service.code"
                    class="rounded-xl border border-slate-200 bg-white p-5"
                >
                    <p class="text-xs font-medium text-[#0F766E]">DEMO</p>
                    <h2 class="mt-1 text-xl font-semibold">
                        {{ service.name }}
                    </h2>
                    <p class="mt-2 text-sm leading-6">{{ service.summary }}</p>
                    <Link
                        :href="servicePath(service.code)"
                        class="mt-3 inline-flex min-h-11 items-center font-medium text-[#14532D] underline"
                    >
                        Detail standar pelayanan
                    </Link>
                </li>
            </ul>
        </template>
    </DemoLoad>
</template>
