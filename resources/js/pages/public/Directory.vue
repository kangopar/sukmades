<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    districts: { code: string; name: string; units: number }[];
}>();
</script>

<template>
    <Head title="Direktori kecamatan">
        <meta head-key="description" name="description" content="Daftar kecamatan yang aktif di SUKMADES Kabupaten Banyuwangi." />
    </Head>
    <h1 class="text-3xl font-semibold">Direktori kecamatan</h1>
    <p class="mt-2 max-w-2xl text-sm leading-6">Kecamatan yang aktif. Contoh fiktif tetap berada di halaman demo.</p>
    <p v-if="districts.length === 0" class="mt-6 rounded-xl border border-slate-200 bg-white p-4">Belum ada kecamatan yang ditampilkan.</p>
    <ul v-else class="mt-6 grid gap-4 md:grid-cols-3">
        <li v-for="(district, index) in districts" :key="district.code">
            <Link :href="`/direktori/${district.code}`" class="pub-card block min-h-11 p-5" :class="['pub-tone-navy', 'pub-tone-teal', 'pub-tone-amber', 'pub-tone-coral'][index % 4]">
                <span class="font-semibold">{{ district.name }}</span>
                <span class="mt-2 block text-sm text-slate-600">{{ district.units }} desa dan kelurahan</span>
            </Link>
        </li>
    </ul>
    <Link href="/kecamatan" class="mt-4 inline-flex min-h-11 items-center font-medium text-[#0F766E]">Contoh direktori demo</Link>
</template>
