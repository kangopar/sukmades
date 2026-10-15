<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    modelValue: string;
    id: string;
    kind: 'phone' | 'date' | 'nik';
    invalid?: boolean;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const display = computed(() => {
    if (props.kind === 'date') {
        const digits = props.modelValue.replace(/\D/g, '').slice(0, 8);

        return [digits.slice(0, 2), digits.slice(2, 4), digits.slice(4)]
            .filter(Boolean)
            .join('/');
    }

    if (props.kind === 'nik') {
        const digits = props.modelValue.replace(/\D/g, '').slice(0, 16);

        return [digits.slice(0, 6), digits.slice(6, 12), digits.slice(12)]
            .filter(Boolean)
            .join(' ');
    }

    return props.modelValue;
});

function onInput(raw: string): void {
    if (props.kind === 'phone') {
        const cleaned = raw.replace(/[^\d+]/g, '').replace(/(?!^)\+/g, '');

        emit('update:modelValue', cleaned.slice(0, 16));

        return;
    }

    emit('update:modelValue', raw.replace(/\D/g, '').slice(0, props.kind === 'nik' ? 16 : 8));
}
</script>

<template>
    <input
        :id="id"
        :value="display"
        type="text"
        class="suk-input"
        :inputmode="kind === 'phone' ? 'tel' : 'numeric'"
        :aria-invalid="invalid || undefined"
        :placeholder="
            kind === 'date' ? 'HH/BB/TTTT' : kind === 'nik' ? '16 digit' : '08… atau +62…'
        "
        autocomplete="off"
        @input="onInput(($event.target as HTMLInputElement).value)"
    />
</template>
