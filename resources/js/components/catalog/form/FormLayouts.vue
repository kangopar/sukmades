<script setup lang="ts">
import SukChoice from '@/components/form/SukChoice.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import SukSelect from '@/components/form/SukSelect.vue';
import { sexOptions } from '@/components/form/options';
import type { DemoFormModel } from '@/components/form/types';

defineProps<{
    model: DemoFormModel;
}>();
</script>

<template>
    <section class="adm-card suk-block">
        <h2>Menegak</h2>
        <p class="suk-hint">Label di atas isian. Bukan form terpisah.</p>
        <SukField label="Nama" field-id="lay-nama">
            <SukInput id="lay-nama" v-model="model.fullName" />
        </SukField>
        <SukField label="Email" field-id="lay-email">
            <SukInput id="lay-email" v-model="model.email" type="email" />
        </SukField>
    </section>
    <section class="adm-card suk-block">
        <h2>Mendatar</h2>
        <div class="suk-horizontal">
            <label for="hor-nama">Nama</label>
            <SukInput id="hor-nama" v-model="model.fullName" />
            <label for="hor-email">Email</label>
            <SukInput id="hor-email" v-model="model.email" type="email" />
        </div>
    </section>
    <section class="adm-card suk-block">
        <h2>Kisi</h2>
        <div class="suk-form-grid is-profile">
            <SukField label="Nama" field-id="kisi-nama">
                <SukInput id="kisi-nama" v-model="model.fullName" />
            </SukField>
            <SukField label="Email" field-id="kisi-email">
                <SukInput id="kisi-email" v-model="model.email" type="email" />
            </SukField>
            <SukField label="Usia" field-id="kisi-usia">
                <SukInput
                    id="kisi-usia"
                    :model-value="model.age === null ? '' : String(model.age)"
                    inputmode="numeric"
                    @update:model-value="
                        model.age = $event === '' ? null : Number($event)
                    "
                />
            </SukField>
        </div>
    </section>
    <section class="adm-card suk-block">
        <h2>Sebaris</h2>
        <div class="suk-inline">
            <SukInput id="baris-nama" v-model="model.fullName" placeholder="Nama" />
            <SukSelect id="baris-kelamin" v-model="model.sex" :options="sexOptions" />
            <SukChoice v-model="model.notify" kind="switch" name="Ingat demo" />
        </div>
    </section>
</template>
