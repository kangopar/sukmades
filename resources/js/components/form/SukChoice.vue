<script setup lang="ts">
import { Checkbox } from '@/components/ui/checkbox';
import { RadioGroupItem, RadioGroupRoot } from 'reka-ui';
import type { FormOption } from '@/components/form/types';

const props = withDefaults(
    defineProps<{
        modelValue: string | string[] | boolean;
        options?: FormOption[];
        kind?: 'checkbox' | 'radio' | 'switch';
        name: string;
        inline?: boolean;
        disabled?: boolean;
    }>(),
    {
        options: () => [],
        kind: 'checkbox',
        inline: false,
        disabled: false,
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string | string[] | boolean];
}>();

function checked(id: string): boolean {
    return Array.isArray(props.modelValue) && props.modelValue.includes(id);
}

function toggle(id: string, on: boolean): void {
    const current = Array.isArray(props.modelValue) ? props.modelValue : [];

    emit(
        'update:modelValue',
        on ? [...current, id] : current.filter((item) => item !== id),
    );
}
</script>

<template>
    <div v-if="kind === 'switch'" class="suk-switch-row">
        <button
            type="button"
            class="suk-switch"
            role="switch"
            :aria-checked="modelValue === true"
            :aria-label="name"
            :disabled="disabled"
            @click="emit('update:modelValue', modelValue !== true)"
        >
            <span />
        </button>
        <span>{{ name }}</span>
    </div>
    <RadioGroupRoot
        v-else-if="kind === 'radio'"
        :model-value="String(modelValue)"
        class="suk-choices"
        :class="inline ? 'is-inline' : ''"
        :disabled="disabled"
        @update:model-value="emit('update:modelValue', String($event))"
    >
        <label
            v-for="option in options"
            :key="option.id"
            class="suk-choice"
            :class="option.disabled ? 'is-disabled' : ''"
        >
            <RadioGroupItem
                :value="option.id"
                :disabled="disabled || option.disabled"
                class="suk-radio"
            />
            {{ option.label }}
        </label>
    </RadioGroupRoot>
    <div v-else class="suk-choices" :class="inline ? 'is-inline' : ''">
        <label
            v-for="option in options"
            :key="option.id"
            class="suk-choice"
            :class="option.disabled ? 'is-disabled' : ''"
        >
            <Checkbox
                :model-value="checked(option.id)"
                :disabled="disabled || option.disabled"
                @update:model-value="toggle(option.id, $event === true)"
            />
            {{ option.label }}
        </label>
    </div>
</template>
