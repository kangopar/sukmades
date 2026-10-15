<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import DemoLoad from '@/components/public/DemoLoad.vue';
import {
    formatDate,
    statusLabel,
    surveyPath,
    surveys,
    unitLabel,
    villageByCode,
} from '@/data/demo';
</script>

<template>
    <Head title="Daftar survei" />
    <DemoLoad>
        <h1 class="text-3xl font-semibold">Daftar survei demo</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6">
            Tautan tetap ada meski survei belum mulai, selesai, dijeda, atau
            kuotanya penuh. Halaman tujuan menampilkan status, bukan formulir
            kosong.
        </p>
        <ul class="mt-6 grid gap-4 md:grid-cols-2">
            <li
                v-for="survey in surveys"
                :key="survey.token"
                class="rounded-xl border border-slate-200 bg-white p-5"
            >
                <p
                    class="text-sm font-medium"
                    :class="
                        survey.status === 'active'
                            ? 'text-[#0F766E]'
                            : 'text-amber-950'
                    "
                >
                    {{ statusLabel(survey.status) }}
                </p>
                <h2 class="mt-1 text-xl font-semibold">{{ survey.name }}</h2>
                <p class="mt-2 text-sm">
                    {{
                        villageByCode(survey.villageCode)
                            ? `${unitLabel(villageByCode(survey.villageCode)!.kind)} ${villageByCode(survey.villageCode)!.name}`
                            : survey.villageCode
                    }}
                </p>
                <p class="mt-1 text-sm">
                    {{ formatDate(survey.startDate) }} –
                    {{ formatDate(survey.endDate) }} WIB
                </p>
                <p class="mt-1 text-sm">
                    Target unik {{ survey.uniqueTarget }}. Tercatat
                    {{ survey.uniqueCount }}.
                    {{
                        survey.targetMode === 'hard_quota'
                            ? 'Kuota keras.'
                            : 'Mode pemantauan tidak menutup survei saat target tercapai.'
                    }}
                </p>
                <Link
                    :href="surveyPath(survey.token)"
                    class="mt-3 inline-flex min-h-11 items-center rounded-md bg-[#14532D] px-4 font-medium text-white"
                >
                    Buka
                </Link>
            </li>
        </ul>
    </DemoLoad>
</template>
