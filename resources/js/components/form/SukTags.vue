<script setup lang="ts">
import { ref } from 'vue';

const props = withDefaults(
    defineProps<{
        modelValue: string[];
        id: string;
        max?: number;
    }>(),
    { max: 8 },
);

const emit = defineEmits<{
    'update:modelValue': [value: string[]];
}>();

const draft = ref('');

function add(raw: string): void {
    const value = raw.trim().toLowerCase();

    if (value === '' || props.modelValue.includes(value) || props.modelValue.length >= props.max) {
        draft.value = '';

        return;
    }

    emit('update:modelValue', [...props.modelValue, value]);
    draft.value = '';
}

function onKey(event: KeyboardEvent): void {
    if (event.key === 'Enter' || event.key === ',') {
        event.preventDefault();
        add(draft.value);
    }

    if (event.key === 'Backspace' && draft.value === '' && props.modelValue.length > 0) {
        emit('update:modelValue', props.modelValue.slice(0, -1));
    }
}
</script>

<template>
    <div class="suk-tags">
        <button
            v-for="tag in modelValue"
            :key="tag"
            type="button"
            class="suk-chip"
            @click="emit('update:modelValue', modelValue.filter((item) => item !== tag))"
        >
            {{ tag }}
            <span class="sr-only">hapus</span>
        </button>
        <input
            :id="id"
            v-model="draft"
            type="text"
            class="suk-input"
            placeholder="Tambah, lalu Enter"
            aria-label="Tag contoh"
            @keydown="onKey"
            @blur="add(draft)"
        />
    </div>
</template>
