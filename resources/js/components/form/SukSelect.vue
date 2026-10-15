<script setup lang="ts">
import SukCombobox from '@/components/form/SukCombobox.vue';
import type { FormOption } from '@/components/form/types';

withDefaults(
    defineProps<{
        modelValue: string;
        id: string;
        options: FormOption[];
        placeholder?: string;
        disabled?: boolean;
        invalid?: boolean;
        size?: 'sm' | 'md' | 'lg';
        allowEmpty?: boolean;
        inModal?: boolean;
        label?: string;
    }>(),
    {
        allowEmpty: true,
        inModal: false,
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

function update(value: string | string[] | null): void {
    emit('update:modelValue', typeof value === 'string' ? value : '');
}
</script>

<template>
    <SukCombobox
        :model-value="modelValue === '' ? null : modelValue"
        :options="options"
        :label="label || placeholder || 'Pilih'"
        :placeholder="placeholder || 'Pilih'"
        :clearable="allowEmpty !== false"
        :disabled="disabled"
        :in-modal="inModal"
        @update:model-value="update"
    />
</template>
