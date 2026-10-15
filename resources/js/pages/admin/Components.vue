<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminCard from '@/components/admin/AdminCard.vue';
import AdminState from '@/components/admin/AdminState.vue';
import SukChoice from '@/components/form/SukChoice.vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukInput from '@/components/form/SukInput.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import { canOpen } from '@/data/adminDemo';

const { state, role } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'komponen'));
const openPanel = ref(true);
const sampleName = ref('');
const sampleStatus = ref<string | null>('draf');
const sampleFlag = ref<string[]>([]);
const sampleError = ref('');
const statusOptions = [
    { id: 'draf', label: 'Draf' },
    { id: 'diajukan', label: 'Diajukan' },
];

function checkSample(): void {
    sampleError.value =
        sampleName.value.trim() === '' ? 'Isi nama catatan demo.' : '';
}
</script>

<template>
    <Head title="Komponen antarmuka" />
    <AdminState
        title="Komponen"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <p class="adm-card">
            Katalog UI dasar ada di
            <a class="adm-link" href="/demo/admin/komponen/ui">/demo/admin/komponen/ui</a>.
            Katalog form ada di
            <a class="adm-link" href="/demo/admin/komponen/form">/demo/admin/komponen/form</a>.
            Katalog tabel ada di
            <a class="adm-link" href="/demo/admin/komponen/tabel">/demo/admin/komponen/tabel</a>.
        </p>
        <section id="base" class="adm-showcase">
            <AdminCard title="Tombol">
                <div class="adm-card-actions">
                    <button type="button" class="adm-btn">Utama</button>
                    <button type="button" class="adm-btn-soft">Lunak</button>
                    <button type="button" class="adm-btn" disabled>
                        Nonaktif
                    </button>
                </div>
            </AdminCard>
            <AdminCard title="Lencana">
                <div class="adm-card-actions">
                    <span class="suk-badge is-success">Valid</span>
                    <span class="suk-badge is-danger">Dibatalkan</span>
                    <span class="suk-badge is-warning">Draf</span>
                    <span class="suk-badge is-primary">Dipublikasikan</span>
                </div>
            </AdminCard>
            <AdminCard title="Peringatan" wide>
                <p class="suk-alert is-info">
                    Contoh ini hanya menampilkan komponen. Bukan data survei.
                </p>
                <p class="suk-alert is-warning mt-3">
                    Seluruh angka pada panel tetap fixture DEMO.
                </p>
            </AdminCard>
        </section>

        <section id="lanjut" class="adm-showcase">
            <AdminCard title="Panel lipat">
                <button
                    type="button"
                    class="adm-btn-soft"
                    :aria-expanded="openPanel"
                    @click="openPanel = !openPanel"
                >
                    {{ openPanel ? 'Sembunyikan' : 'Tampilkan' }} catatan
                </button>
                <p v-if="openPanel" class="adm-help">
                    Panel ini contoh UI lanjutan. Tidak menyimpan isian.
                </p>
            </AdminCard>
            <AdminCard title="Progres">
                <p class="adm-help">
                    Capaian target pada fixture kabupaten: 63%
                </p>
                <div
                    class="adm-progress mt-3"
                    role="progressbar"
                    aria-valuenow="63"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Capaian target demo 63 persen"
                >
                    <span style="width: 63%" />
                </div>
            </AdminCard>
        </section>

        <section id="widget" class="adm-showcase">
            <AdminCard title="Responden unik">
                <strong>203</strong>
                <span>Contoh widget. Angka mengikuti fixture kabupaten.</span>
            </AdminCard>
            <AdminCard title="Pengiriman valid">
                <strong>283</strong>
                <span>Dari 300 baris fixture, 17 dibatalkan secara sah.</span>
            </AdminCard>
        </section>

        <section id="formulir" class="adm-showcase">
            <AdminCard title="Isian demo" wide>
                <form class="grid gap-3" @submit.prevent="checkSample">
                    <label class="adm-field" for="nama-catatan">Nama catatan</label>
                    <SukInput id="nama-catatan" v-model="sampleName" :maxlength="150" />
                    <SukCombobox
                        :model-value="sampleStatus"
                        :options="statusOptions"
                        label="Status contoh"
                        @update:model-value="
                            sampleStatus = typeof $event === 'string' ? $event : null
                        "
                    />
                    <SukChoice
                        v-model="sampleFlag"
                        :options="[
                            {
                                id: 'contoh',
                                label: 'Tandai sebagai contoh, bukan pengiriman survei',
                            },
                        ]"
                        kind="checkbox"
                        name="tanda-contoh"
                    />
                    <p v-if="sampleError" class="adm-error" role="alert">
                        {{ sampleError }}
                    </p>
                    <button type="submit" class="adm-btn w-fit">
                        Periksa isian
                    </button>
                </form>
            </AdminCard>
        </section>

        <section id="tabel" class="adm-showcase">
            <AdminCard title="Tabel indeks" wide>
                <p>
                    Daftar indeks memakai komponen di
                    <a class="adm-link" href="/demo/admin/komponen/tabel"
                        >/admin/komponen/tabel</a
                    >. Halaman wilayah, pengguna, audit, ekspor, respons,
                    konfigurasi, dan tindak lanjut memakai komponen yang sama.
                </p>
            </AdminCard>
        </section>
    </AdminState>
</template>
