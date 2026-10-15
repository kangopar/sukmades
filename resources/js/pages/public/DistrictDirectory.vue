<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import DemoLoad from '@/components/public/DemoLoad.vue';
import { districts, districtPath, villagesInDistrict } from '@/data/demo';
</script>

<template>
    <Head title="Direktori kecamatan" />
    <DemoLoad>
        <h1 class="text-3xl font-semibold">Direktori kecamatan</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6">
            Tiga kecamatan fiktif. Kode berawalan DEMO, bukan kode wilayah
            resmi.
        </p>
        <ul class="mt-6 grid gap-4 md:grid-cols-3">
            <li v-for="district in districts" :key="district.code">
                <Link
                    :href="districtPath(district.code)"
                    class="block min-h-11 rounded-xl border border-slate-200 bg-white p-5 focus-visible:outline-2 focus-visible:outline-[#0F766E]"
                >
                    <span class="font-semibold">{{ district.name }}</span>
                    <span class="mt-2 block text-sm text-slate-600"
                        >{{ villagesInDistrict(district.code).length }} desa dan
                        kelurahan demo</span
                    >
                </Link>
            </li>
        </ul>
    </DemoLoad>
</template>
