<script setup lang="ts">
import { computed, ref } from 'vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import SukSelect from '@/components/form/SukSelect.vue';
import SukStepper from '@/components/form/SukStepper.vue';
import { educationOptions, sexOptions } from '@/components/form/options';
import type { DemoFormModel } from '@/components/form/types';
import { validateForm } from '@/components/form/validateForm';

const props = defineProps<{
    model: DemoFormModel;
}>();

const step = ref(0);
const message = ref('');
const steps = ['Identitas', 'Pilihan', 'Lampiran'];

const progress = computed(() => `${((step.value + 1) / steps.length) * 100}%`);

function next(): void {
    const errors = validateForm(props.model);
    const keys =
        step.value === 0
            ? ['fullName', 'email', 'age']
            : step.value === 1
              ? ['education', 'sex']
              : [];
    const hit = keys.find((key) => errors[key]);

    if (hit) {
        message.value = errors[hit];

        return;
    }

    message.value = '';
    step.value = Math.min(steps.length - 1, step.value + 1);
}
</script>

<template>
    <section class="adm-card suk-block">
        <h2>Langkah</h2>
        <p class="suk-hint">
            Langkah memakai model yang sama. Tidak ada form bersarang.
        </p>
        <ol class="suk-steps">
            <li
                v-for="(label, index) in steps"
                :key="label"
                :class="index === step ? 'is-current' : index < step ? 'is-done' : ''"
                :aria-current="index === step ? 'step' : undefined"
            >
                {{ label }}
            </li>
        </ol>
        <div class="suk-progress" role="progressbar" :aria-valuenow="step + 1" aria-valuemin="1" aria-valuemax="3">
            <span :style="{ width: progress }" />
        </div>
        <div v-if="step === 0" class="suk-form-grid">
            <SukField label="Nama" field-id="wiz-nama">
                <SukInput id="wiz-nama" v-model="model.fullName" />
            </SukField>
            <SukField label="Email" field-id="wiz-email">
                <SukInput id="wiz-email" v-model="model.email" type="email" />
            </SukField>
            <SukField label="Usia" field-id="wiz-usia">
                <SukStepper id="wiz-usia" v-model="model.age" />
            </SukField>
        </div>
        <div v-else-if="step === 1" class="suk-form-grid">
            <SukField label="Pendidikan" field-id="wiz-pendidikan">
                <SukSelect id="wiz-pendidikan" :model-value="model.education ?? ''" :options="educationOptions" @update:model-value="model.education = $event || null" />
            </SukField>
            <SukField label="Jenis kelamin" field-id="wiz-kelamin">
                <SukSelect id="wiz-kelamin" v-model="model.sex" :options="sexOptions" />
            </SukField>
        </div>
        <p v-else>Langkah lampiran memakai berkas pada tab formulir. Tidak ada unggahan baru di sini.</p>
        <p v-if="message" class="suk-msg is-error" role="alert">{{ message }}</p>
        <div class="adm-card-actions">
            <button type="button" class="adm-btn-soft" :disabled="step === 0" @click="step -= 1">
                Sebelumnya
            </button>
            <button type="button" class="adm-btn" :disabled="step === steps.length - 1" @click="next">
                Berikutnya
            </button>
        </div>
    </section>
</template>
