<script setup lang="ts">
const props = withDefaults(
    defineProps<{
        modelValue: number | null;
        id: string;
        min?: number;
        max?: number;
        invalid?: boolean;
    }>(),
    { min: 1, max: 120 },
);

const emit = defineEmits<{
    'update:modelValue': [value: number | null];
}>();

function setValue(raw: string): void {
    if (raw === '') {
        emit('update:modelValue', null);

        return;
    }

    const value = Number(raw);

    if (!Number.isInteger(value)) {
        return;
    }

    emit('update:modelValue', Math.min(props.max, Math.max(props.min, value)));
}

function step(delta: number): void {
    const current = props.modelValue ?? props.min - 1;
    setValue(String(current + delta));
}
</script>

<template>
    <div class="suk-stepper">
        <button type="button" aria-label="Kurangi" @click="step(-1)">−</button>
        <input
            :id="id"
            :value="modelValue ?? ''"
            type="text"
            inputmode="numeric"
            class="suk-input"
            :aria-invalid="invalid || undefined"
            @change="setValue(($event.target as HTMLInputElement).value)"
        />
        <button type="button" aria-label="Tambah" @click="step(1)">+</button>
    </div>
</template>
