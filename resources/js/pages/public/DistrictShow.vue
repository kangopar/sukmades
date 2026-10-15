<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import DemoLoad from '@/components/public/DemoLoad.vue';
import {
    districtByCode,
    unitLabel,
    unitPath,
    villagesInDistrict,
} from '@/data/demo';

const props = defineProps<{ code: string }>();
const district = computed(() => districtByCode(props.code));
const units = computed(() => villagesInDistrict(props.code));
</script>

<template>
    <Head :title="district?.name ?? 'Kecamatan demo'" />
    <DemoLoad>
        <p
            v-if="!district"
            class="rounded-xl border border-red-700 bg-red-50 p-6 text-red-800"
            role="alert"
        >
            Kecamatan demo tidak ditemukan.
        </p>
        <template v-else>
            <p class="text-sm">
                <Link href="/kecamatan" class="text-[#14532D] underline"
                    >Direktori</Link
                >
            </p>
            <h1 class="mt-2 text-3xl font-semibold">{{ district.name }}</h1>
            <p class="mt-2 text-sm">
                DEMO. Desa dan kelurahan dicantumkan terpisah menurut jenis
                unitnya.
            </p>
            <p
                v-if="units.length === 0"
                class="mt-6 rounded-xl border border-slate-200 bg-white p-6"
            >
                Belum ada unit demo pada kecamatan ini.
            </p>
            <ul v-else class="mt-6 grid gap-4 md:grid-cols-2">
                <li v-for="unit in units" :key="unit.code">
                    <Link
                        :href="unitPath(unit)"
                        class="block min-h-11 rounded-xl border border-slate-200 bg-white p-5"
                    >
                        <span class="text-xs font-medium text-[#0F766E]">{{
                            unitLabel(unit.kind)
                        }}</span>
                        <span class="mt-1 block font-semibold">{{
                            unit.name
                        }}</span>
                        <span class="mt-1 block text-sm text-slate-600">{{
                            unit.code
                        }}</span>
                    </Link>
                </li>
            </ul>
        </template>
    </DemoLoad>
</template>
