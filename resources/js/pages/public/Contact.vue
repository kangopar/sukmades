<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const name = ref('');
const email = ref('');
const message = ref('');
const errors = ref<Record<string, string>>({});
const sent = ref(false);

function submit(): void {
    const next: Record<string, string> = {};
    if (name.value.trim() === '') {
        next.name = 'Nama wajib diisi.';
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        next.email = 'Isi alamat email yang valid.';
    }
    if (message.value.trim().length < 10) {
        next.message = 'Pesan minimal 10 karakter.';
    }
    errors.value = next;
    sent.value = Object.keys(next).length === 0;
}
</script>

<template>
    <Head title="Kontak" />
    <h1 class="text-3xl font-semibold">Kontak</h1>
    <p class="mt-2 max-w-2xl text-sm leading-6">
        Alamat demo: Balai Desa Mulyosari, Kecamatan Sumberejo. Surel
        demo@example.com. Pesan tidak dikirim ke instansi mana pun.
    </p>
    <p
        v-if="sent"
        class="mt-4 rounded-xl border border-[#14532D] bg-white p-4 text-sm"
        role="status"
    >
        Pesan demo ditampilkan di halaman ini dan tidak dikirim.
    </p>
    <form
        v-else
        class="mt-6 max-w-xl space-y-4"
        novalidate
        @submit.prevent="submit"
    >
        <label class="block text-sm font-medium"
            >Nama
            <input
                v-model="name"
                class="mt-1 min-h-11 w-full rounded-md border border-slate-300 px-3"
            />
            <span
                v-if="errors.name"
                class="mt-1 block font-normal text-red-800"
                role="alert"
                >{{ errors.name }}</span
            >
        </label>
        <label class="block text-sm font-medium"
            >Email
            <input
                v-model="email"
                type="email"
                class="mt-1 min-h-11 w-full rounded-md border border-slate-300 px-3"
            />
            <span
                v-if="errors.email"
                class="mt-1 block font-normal text-red-800"
                role="alert"
                >{{ errors.email }}</span
            >
        </label>
        <label class="block text-sm font-medium"
            >Pesan
            <textarea
                v-model="message"
                rows="4"
                class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2"
            />
            <span
                v-if="errors.message"
                class="mt-1 block font-normal text-red-800"
                role="alert"
                >{{ errors.message }}</span
            >
        </label>
        <button
            type="submit"
            class="inline-flex min-h-11 items-center rounded-md bg-[#14532D] px-4 font-medium text-white"
        >
            Kirim pesan demo
        </button>
    </form>
</template>
