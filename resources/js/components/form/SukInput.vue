<script setup lang="ts">
import { computed, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        modelValue: string;
        id: string;
        type?:
            | 'text'
            | 'email'
            | 'password'
            | 'search'
            | 'url'
            | 'tel'
            | 'number';
        size?: 'sm' | 'md' | 'lg';
        prefix?: string;
        suffix?: string;
        iconLeft?: string;
        iconRight?: string;
        placeholder?: string;
        readonly?: boolean;
        disabled?: boolean;
        floating?: boolean;
        rounded?: boolean;
        invalid?: boolean;
        autocomplete?: string;
        maxlength?: number;
        inputmode?: 'text' | 'numeric' | 'tel' | 'email' | 'url' | 'decimal';
    }>(),
    {
        type: 'text',
        size: 'md',
        readonly: false,
        disabled: false,
        floating: false,
        rounded: false,
        invalid: false,
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const visible = ref(false);
const inputType = computed(() =>
    props.type === 'password' && visible.value ? 'text' : props.type,
);
</script>

<template>
    <div
        class="suk-control"
        :class="[
            `is-${size}`,
            rounded ? 'is-round' : '',
            invalid ? 'is-invalid' : '',
            floating ? 'is-float' : '',
            disabled ? 'is-disabled' : '',
        ]"
    >
        <span v-if="prefix" class="suk-addon">{{ prefix }}</span>
        <i v-if="iconLeft" :class="iconLeft" aria-hidden="true" />
        <input
            :id="id"
            :value="modelValue"
            :type="inputType"
            :placeholder="floating ? ' ' : placeholder"
            :readonly="readonly"
            :disabled="disabled"
            :autocomplete="autocomplete"
            :maxlength="maxlength"
            :inputmode="inputmode"
            :aria-invalid="invalid || undefined"
            class="suk-input"
            @input="
                emit(
                    'update:modelValue',
                    ($event.target as HTMLInputElement).value,
                )
            "
        />
        <label v-if="floating" class="suk-float-label" :for="id">
            <slot name="float">{{ placeholder }}</slot>
        </label>
        <button
            v-if="type === 'password'"
            type="button"
            class="suk-icon-btn"
            :aria-pressed="visible"
            :aria-label="visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
            @click="visible = !visible"
        >
            <i
                :class="visible ? 'ri-eye-off-line' : 'ri-eye-line'"
                aria-hidden="true"
            />
        </button>
        <i v-if="iconRight" :class="iconRight" aria-hidden="true" />
        <span v-if="suffix" class="suk-addon">{{ suffix }}</span>
        <slot />
    </div>
</template>
