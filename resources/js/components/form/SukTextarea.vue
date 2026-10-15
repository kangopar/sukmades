<script setup lang="ts">
defineProps<{
    modelValue: string;
    id: string;
    rows?: number;
    readonly?: boolean;
    disabled?: boolean;
    invalid?: boolean;
    placeholder?: string;
    maxlength?: number;
}>();

defineEmits<{
    'update:modelValue': [value: string];
}>();
</script>

<template>
    <textarea
        :id="id"
        :value="modelValue"
        :rows="rows ?? 4"
        :readonly="readonly"
        :disabled="disabled"
        :placeholder="placeholder"
        :maxlength="maxlength"
        :aria-invalid="invalid || undefined"
        class="suk-input suk-area"
        @input="
            $emit(
                'update:modelValue',
                ($event.target as HTMLTextAreaElement).value,
            )
        "
    />
</template>
