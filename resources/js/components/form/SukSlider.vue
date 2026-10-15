<script setup lang="ts">
import { computed } from 'vue';
import { SliderRange, SliderRoot, SliderThumb, SliderTrack } from 'reka-ui';

const props = withDefaults(
    defineProps<{
        modelValue: number[];
        min?: number;
        max?: number;
        step?: number;
        disabled?: boolean;
        label: string;
        tone?: 'primary' | 'success' | 'warning' | 'danger';
    }>(),
    {
        min: 0,
        max: 5,
        step: 1,
        disabled: false,
        tone: 'primary',
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: number[]];
}>();

const value = computed({
    get: () => props.modelValue,
    set: (next: number[] | undefined) => emit('update:modelValue', next ?? []),
});
</script>

<template>
    <SliderRoot
        v-model="value"
        :min="min"
        :max="max"
        :step="step"
        :disabled="disabled"
        :aria-label="label"
        class="suk-slider"
        :class="`is-${tone}`"
    >
        <SliderTrack class="suk-slider-track">
            <SliderRange class="suk-slider-range" />
        </SliderTrack>
        <SliderThumb
            v-for="index in modelValue.length"
            :key="index"
            class="suk-slider-thumb"
            :aria-label="modelValue.length > 1 ? `${label} ${index}` : label"
        />
    </SliderRoot>
</template>
