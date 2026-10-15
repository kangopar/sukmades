<script setup lang="ts">
defineProps<{
    label: string;
    fieldId?: string;
    hint?: string;
    error?: string;
    success?: string;
    required?: boolean;
}>();
</script>

<template>
    <div class="suk-field" :class="error ? 'is-invalid' : success ? 'is-valid' : ''">
        <label v-if="label" class="suk-label" :for="fieldId">
            {{ label }}
            <span v-if="required" class="suk-req">wajib</span>
        </label>
        <slot />
        <p v-if="error" class="suk-msg is-error" role="alert">{{ error }}</p>
        <p v-else-if="success" class="suk-msg is-ok">{{ success }}</p>
        <p v-if="hint" class="suk-hint">{{ hint }}</p>
    </div>
</template>
