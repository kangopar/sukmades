<script setup lang="ts">
import { computed, onMounted, ref, toRef, watch } from 'vue';
import SukChoice from '@/components/form/SukChoice.vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukEditor from '@/components/form/SukEditor.vue';
import SukField from '@/components/form/SukField.vue';
import SukFiles from '@/components/form/SukFiles.vue';
import SukInput from '@/components/form/SukInput.vue';
import SukMask from '@/components/form/SukMask.vue';
import SukSelect from '@/components/form/SukSelect.vue';
import SukSlider from '@/components/form/SukSlider.vue';
import SukStepper from '@/components/form/SukStepper.vue';
import SukTags from '@/components/form/SukTags.vue';
import SukTextarea from '@/components/form/SukTextarea.vue';
import {
    channelOptions,
    educationOptions,
    keywordOptions,
    occupationOptions,
    serviceOptions,
    sexOptions,
} from '@/components/form/options';
import type { DemoFormModel, UploadItem } from '@/components/form/types';
import { useOptionSearch } from '@/components/form/useOptionSearch';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

const props = defineProps<{
    model: DemoFormModel;
    errors: Record<string, string>;
}>();

const districtId = toRef(props.model, 'districtId');
const noParent = ref<string | null>(null);
const {
    items: districtOptions,
    loading: districtLoading,
    error: districtError,
    nextCursor: districtCursor,
    search: searchDistricts,
    retry: retryDistricts,
    loadMore: moreDistricts,
} = useOptionSearch('kecamatan', noParent);
const {
    items: villageOptions,
    loading: villageLoading,
    error: villageError,
    search: searchVillages,
    retry: retryVillages,
} = useOptionSearch('desa', districtId);
const scoreModel = computed({
    get: () => [props.model.score],
    set: (value: number[]) => {
        props.model.score = value[0] ?? 0;
    },
});
const rangeModel = computed({
    get: () => [props.model.rangeLow, props.model.rangeHigh],
    set: (value: number[]) => {
        props.model.rangeLow = value[0] ?? 0;
        props.model.rangeHigh = value[1] ?? value[0] ?? 0;
    },
});

onMounted(() => {
    searchDistricts('');
});

watch(
    () => props.model.districtId,
    (next, previous) => {
        if (previous !== undefined && next !== previous) {
            props.model.villageId = null;
        }

        if (next) {
            searchVillages('');
        }
    },
);

function filesModel(value: UploadItem[]): void {
    props.model.files = value;
}

function avatarModel(value: UploadItem[]): void {
    props.model.avatar = value[0] ?? null;
}

const sampleSmall = ref('');
const sampleMedium = ref('Sedang');
const sampleLarge = ref('');
const sampleGroup = ref('contoh');
const sampleFloat = ref('');
const sampleOk = ref('Valid');
</script>

<template>
    <section id="identitas" class="adm-card suk-block">
        <h2>Identitas</h2>
        <p class="suk-hint">
            Wajib pada form utama: nama, email, pendidikan, jenis kelamin, dan
            usia. NIK, telepon, serta alamat opsional. NIK tidak diubah menjadi
            angka.
        </p>
        <div class="suk-form-grid is-profile">
            <SukField
                label="NIK"
                field-id="nik"
                :error="errors.nik"
                hint="String 16 digit. Tidak masuk URL atau ringkasan utuh."
            >
                <SukMask id="nik" v-model="model.nik" kind="nik" :invalid="!!errors.nik" />
            </SukField>
            <SukField label="Nama lengkap" field-id="nama" required :error="errors.fullName">
                <SukInput id="nama" v-model="model.fullName" :invalid="!!errors.fullName" autocomplete="name" />
            </SukField>
            <SukField label="Telepon" field-id="telepon" :error="errors.phone" hint="0… atau +62…">
                <SukMask id="telepon" v-model="model.phone" kind="phone" :invalid="!!errors.phone" />
            </SukField>
            <SukField label="Email" field-id="email" required :error="errors.email">
                <SukInput id="email" v-model="model.email" type="email" icon-left="ri-mail-line" :invalid="!!errors.email" />
            </SukField>
            <SukField label="Kata sandi contoh" field-id="sandi" :error="errors.password">
                <SukInput id="sandi" v-model="model.password" type="password" autocomplete="new-password" :invalid="!!errors.password" />
            </SukField>
            <SukField label="Usia" field-id="usia" required :error="errors.age">
                <SukStepper id="usia" v-model="model.age" :invalid="!!errors.age" />
            </SukField>
            <SukField label="Alamat" field-id="alamat" :error="errors.address" class="is-wide">
                <SukInput id="alamat" v-model="model.address" :invalid="!!errors.address" />
            </SukField>
            <SukField label="RT" field-id="rt" :error="errors.rt">
                <SukInput id="rt" v-model="model.rt" inputmode="numeric" :maxlength="3" />
            </SukField>
            <SukField label="RW" field-id="rw" :error="errors.rw">
                <SukInput id="rw" v-model="model.rw" inputmode="numeric" :maxlength="3" />
            </SukField>
        </div>
        <div class="suk-form-grid">
            <SukField label="Cari" field-id="cari">
                <SukInput id="cari" v-model="model.search" type="search" icon-left="ri-search-line" />
            </SukField>
            <SukField label="URL" field-id="url" :error="errors.url">
                <SukInput id="url" v-model="model.url" type="url" icon-right="ri-links-line" :invalid="!!errors.url" />
            </SukField>
            <SukField label="Tel" field-id="tel">
                <SukInput id="tel" v-model="model.phone" type="tel" />
            </SukField>
            <SukField label="Catatan" field-id="catatan">
                <SukTextarea id="catatan" v-model="model.notes" :maxlength="255" />
            </SukField>
        </div>
        <h3>Variasi visual</h3>
        <p class="suk-hint">Contoh ini tidak wajib diisi.</p>
        <div class="suk-form-grid">
            <SukField label="Kecil" field-id="kecil">
                <SukInput id="kecil" v-model="sampleSmall" size="sm" placeholder="Kecil" />
            </SukField>
            <SukField label="Sedang" field-id="sedang">
                <SukInput id="sedang" v-model="sampleMedium" />
            </SukField>
            <SukField label="Besar" field-id="besar">
                <SukInput id="besar" v-model="sampleLarge" size="lg" placeholder="Besar" />
            </SukField>
            <SukField label="Awalan dan akhiran" field-id="grup">
                <SukInput id="grup" v-model="sampleGroup" prefix="Rp" suffix=",00" icon-left="ri-price-tag-3-line" />
            </SukField>
            <SukField label="Hanya baca" field-id="baca">
                <SukInput id="baca" model-value="Tidak diubah" readonly />
            </SukField>
            <SukField label="Nonaktif" field-id="mati">
                <SukInput id="mati" model-value="Nonaktif" disabled />
            </SukField>
            <SukField label="Label mengambang" field-id="ambang">
                <SukInput id="ambang" v-model="sampleFloat" floating rounded placeholder="Nama tampilan" />
            </SukField>
            <SukField label="Berhasil" field-id="ok" success="Contoh status berhasil.">
                <SukInput id="ok" v-model="sampleOk" />
            </SukField>
        </div>
    </section>

    <section id="pilihan" class="adm-card suk-block">
        <h2>Pilihan dan wilayah</h2>
        <div class="suk-form-grid">
            <SukField label="Pendidikan" field-id="pendidikan" required :error="errors.education" hint="Katalog aplikasi, belum lampiran kuesioner.">
                <SukCombobox
                    v-model="model.education"
                    :options="educationOptions"
                    label="Pendidikan"
                    clearable
                />
            </SukField>
            <SukField label="Pekerjaan" field-id="pekerjaan" hint="Pilihan berkelompok dan dapat dibersihkan.">
                <SukCombobox
                    v-model="model.occupation"
                    :options="occupationOptions"
                    label="Pekerjaan"
                    clearable
                />
            </SukField>
            <SukField label="Jenis kelamin" field-id="kelamin" required :error="errors.sex">
                <SukSelect id="kelamin" v-model="model.sex" :options="sexOptions" :invalid="!!errors.sex" />
            </SukField>
            <SukField label="Layanan demo" hint="Pilih banyak, termasuk opsi nonaktif.">
                <SukCombobox
                    v-model="model.services"
                    :options="serviceOptions"
                    label="Layanan demo"
                    multiple
                    clearable
                />
            </SukField>
            <SukField label="Kecamatan demo">
                <SukCombobox
                    v-model="model.districtId"
                    :options="districtOptions"
                    label="Kecamatan demo"
                    remote
                    clearable
                    :loading="districtLoading"
                    :error="districtError"
                    @search="searchDistricts"
                    @retry="retryDistricts"
                />
                <button
                    v-if="districtCursor"
                    type="button"
                    class="adm-btn-soft"
                    @click="moreDistricts"
                >
                    Muat lagi
                </button>
            </SukField>
            <SukField label="Desa atau kelurahan" :error="errors.villageId" hint="Mengganti kecamatan mengosongkan pilihan yang tidak lagi valid.">
                <SukCombobox
                    v-model="model.villageId"
                    :options="villageOptions"
                    label="Desa atau kelurahan"
                    remote
                    clearable
                    :disabled="!model.districtId"
                    :loading="villageLoading"
                    :error="villageError"
                    empty-label="Ketik nama, atau ketik gagal untuk contoh error."
                    @search="searchVillages"
                    @retry="retryVillages"
                />
            </SukField>
            <SukField label="Saluran">
                <SukChoice v-model="model.channels" :options="channelOptions" name="Saluran" inline />
            </SukField>
            <SukField label="Jenis kelamin, tombol radio">
                <SukChoice v-model="model.sex" kind="radio" :options="sexOptions" name="Jenis kelamin radio" />
            </SukField>
            <SukField label="Pemberitahuan">
                <SukChoice v-model="model.notify" kind="switch" name="Kirim pemberitahuan demo" />
            </SukField>
            <SukField label="Pekerjaan di dalam modal">
                <Dialog>
                    <DialogTrigger class="adm-btn-soft" type="button">
                        Buka modal
                    </DialogTrigger>
                    <DialogContent>
                        <DialogHeader>
                            <DialogTitle>Pilih pekerjaan</DialogTitle>
                            <DialogDescription>
                                Daftar ini tetap di dalam dialog agar fokus tidak lepas.
                            </DialogDescription>
                        </DialogHeader>
                        <SukCombobox
                            v-model="model.occupation"
                            :options="occupationOptions"
                            label="Pekerjaan di modal"
                            in-modal
                            clearable
                        />
                    </DialogContent>
                </Dialog>
            </SukField>
        </div>
    </section>

    <section id="waktu" class="adm-card suk-block">
        <h2>Tanggal dan waktu</h2>
        <div class="suk-form-grid">
            <SukField label="Tanggal kunjungan" field-id="tanggal" :error="errors.visitDate" hint="Minimum 1 Oktober 2026, maksimum 31 Desember 2026. 17 Oktober dinonaktifkan.">
                <input id="tanggal" v-model="model.visitDate" class="suk-input" type="date" min="2026-10-01" max="2026-12-31" />
            </SukField>
            <SukField label="Waktu" field-id="waktu" hint="08:00–16:00">
                <input id="waktu" v-model="model.visitTime" class="suk-input" type="time" min="08:00" max="16:00" aria-label="Waktu" />
            </SukField>
            <SukField label="Tanggal dan waktu" field-id="kapan">
                <input id="kapan" v-model="model.visitAt" class="suk-input" type="datetime-local" />
            </SukField>
            <SukField label="Rentang awal" field-id="awal">
                <input id="awal" v-model="model.rangeStart" class="suk-input" type="date" />
            </SukField>
            <SukField label="Rentang akhir" field-id="akhir" :error="errors.rangeEnd">
                <input id="akhir" v-model="model.rangeEnd" class="suk-input" type="date" :min="model.rangeStart || undefined" />
            </SukField>
            <SukField label="Tanggal nonaktif" field-id="tanggal-mati">
                <input id="tanggal-mati" class="suk-input" type="date" disabled value="2026-10-09" />
            </SukField>
            <SukField label="Warna" field-id="warna">
                <input id="warna" v-model="model.color" class="suk-color" type="color" />
            </SukField>
            <SukField label="Tanggal bertopeng" field-id="topeng" :error="errors.maskedDate">
                <SukMask id="topeng" v-model="model.maskedDate" kind="date" :invalid="!!errors.maskedDate" />
            </SukField>
        </div>
    </section>

    <section id="nilai" class="adm-card suk-block">
        <h2>Preferensi dan nilai</h2>
        <div class="suk-form-grid">
            <SukField label="Saran kata" hint="Autocomplete dari tiga kata demo.">
                <SukCombobox v-model="model.suggestion" :options="keywordOptions" label="Saran kata" clearable />
            </SukField>
            <SukField label="Tag" field-id="tag">
                <SukTags id="tag" v-model="model.tags" />
            </SukField>
            <SukField :label="`Nilai ${model.score}`">
                <SukSlider v-model="scoreModel" label="Nilai" />
            </SukField>
            <SukField :label="`Rentang ${model.rangeLow}–${model.rangeHigh}`">
                <SukSlider v-model="rangeModel" label="Rentang nilai" tone="success" />
            </SukField>
            <SukField label="Slider nonaktif">
                <SukSlider :model-value="[1]" label="Slider nonaktif" disabled />
            </SukField>
        </div>
    </section>

    <section id="lampiran" class="adm-card suk-block">
        <h2>Lampiran</h2>
        <div class="suk-form-grid">
            <SukField label="Satu berkas">
                <SukFiles
                    id="berkas-satu"
                    :model-value="model.attachment ? [model.attachment] : []"
                    accept=".pdf,.txt,image/*"
                    :max-bytes="512 * 1024"
                    @update:model-value="
                        model.attachment = $event[0] ?? null
                    "
                />
            </SukField>
            <SukField label="Dropzone beberapa berkas">
                <SukFiles
                    id="berkas-banyak"
                    :model-value="model.files"
                    multiple
                    dropzone
                    accept="image/*,.pdf"
                    :max-count="3"
                    :max-bytes="512 * 1024"
                    @update:model-value="filesModel"
                />
            </SukField>
            <SukField label="Pratinjau avatar">
                <SukFiles
                    id="avatar"
                    :model-value="model.avatar ? [model.avatar] : []"
                    images-only
                    accept="image/*"
                    :max-bytes="512 * 1024"
                    @update:model-value="avatarModel"
                />
            </SukField>
        </div>
    </section>

    <section id="konten" class="adm-card suk-block">
        <h2>Konten rich text</h2>
        <p class="suk-hint">
            Format kanonik HTML terbatas. Kritik dan saran responden tetap teks
            biasa. HTML ini belum disanitasi di server karena belum disimpan.
        </p>
        <SukEditor v-model="model.contentHtml" :error="errors.contentHtml" />
    </section>
</template>
