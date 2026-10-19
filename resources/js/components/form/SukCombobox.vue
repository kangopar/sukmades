<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import {
    ComboboxAnchor,
    ComboboxContent,
    ComboboxEmpty,
    ComboboxGroup,
    ComboboxInput,
    ComboboxItem,
    ComboboxItemIndicator,
    ComboboxLabel,
    ComboboxPortal,
    ComboboxRoot,
    ComboboxTrigger,
    ComboboxViewport,
} from 'reka-ui';
import type { FormOption } from '@/components/form/types';

const props = withDefaults(
    defineProps<{
        modelValue: string | string[] | null;
        options: FormOption[];
        label: string;
        multiple?: boolean;
        clearable?: boolean;
        disabled?: boolean;
        loading?: boolean;
        error?: string | null;
        placeholder?: string;
        emptyLabel?: string;
        inModal?: boolean;
        remote?: boolean;
        showLabel?: boolean;
        light?: boolean;
    }>(),
    {
        multiple: false,
        clearable: false,
        disabled: false,
        loading: false,
        error: null,
        placeholder: 'Cari atau pilih',
        emptyLabel: 'Tidak ada pilihan',
        inModal: false,
        remote: false,
        showLabel: false,
        light: false,
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string | string[] | null];
    search: [query: string];
    retry: [];
}>();

const search = ref('');
const open = ref(false);
const closedLabel = computed(() => selectedIds.value.map((id) => labelOf(id)).join(', '));
const labels = ref<Record<string, string>>({});

function asId(value: unknown): string | null {
    if (typeof value === 'string') {
        return value === '' ? null : value;
    }

    if (typeof value === 'number' && Number.isFinite(value)) {
        return String(value);
    }

    return null;
}

watch(
    () => props.options,
    (options) => {
        options.forEach((option) => {
            labels.value[String(option.id)] = option.label;
        });
    },
    { immediate: true, deep: true },
);

const selectedIds = computed(() => {
    if (props.multiple) {
        return Array.isArray(props.modelValue) ? props.modelValue.map((id) => String(id)) : [];
    }

    const id = asId(props.modelValue);

    return id === null ? [] : [id];
});

const listed = computed(() => {
    const known = new Set(props.options.map((option) => String(option.id)));
    const missing = selectedIds.value
        .filter((id) => !known.has(id))
        .map((id) => ({
            id,
            label: labels.value[id] ?? id,
            group: 'Terpilih',
        }));

    return [...missing, ...props.options];
});

const groups = computed(() => {
    const map = new Map<string, FormOption[]>();

    listed.value.forEach((option) => {
        const name = option.group ?? '';
        map.set(name, [...(map.get(name) ?? []), option]);
    });

    return [...map.entries()].map(([name, items]) => ({ name, items }));
});

const value = computed({
    get: () =>
        props.multiple ? selectedIds.value : (selectedIds.value[0] ?? undefined),
    set: (next: string | string[] | undefined) => {
        if (props.multiple) {
            const ids = Array.isArray(next) ? next.map(String) : [];

            ids.forEach((id) => {
                const option = listed.value.find((item) => String(item.id) === id);

                if (option) {
                    labels.value[id] = option.label;
                }
            });
            emit('update:modelValue', ids);

            return;
        }

        const id = asId(next);

        if (id) {
            const option = listed.value.find((item) => String(item.id) === id);

            if (option) {
                labels.value[id] = option.label;
            }
        }

        emit('update:modelValue', id);
    },
});

function labelOf(id: string): string {
    return labels.value[id] ?? id;
}

function onSearch(query: string): void {
    search.value = query;

    if (!open.value) {
        return;
    }

    emit('search', query);
}

function clearValue(): void {
    emit('update:modelValue', props.multiple ? [] : null);
    search.value = '';
}

function removeId(id: string): void {
    emit(
        'update:modelValue',
        selectedIds.value.filter((item) => item !== id),
    );
}
</script>

<template>
    <ComboboxRoot
        v-model="value"
        v-model:open="open"
        :multiple="multiple"
        :disabled="disabled"
        :ignore-filter="remote"
        :open-on-click="true"
        :reset-search-term-on-select="!multiple"
        class="suk-combo"
        :class="light ? 'is-light' : ''"
    >
        <span v-if="showLabel" class="mb-1 block text-sm font-medium text-slate-700">{{ label }}</span>
        <ComboboxAnchor class="suk-combo-anchor" :aria-disabled="disabled">
            <span v-if="multiple" class="suk-chips">
                <button
                    v-for="id in selectedIds"
                    :key="id"
                    type="button"
                    class="suk-chip"
                    :disabled="disabled"
                    @click="removeId(id)"
                >
                    {{ labelOf(id) }}
                    <span class="sr-only">hapus</span>
                </button>
            </span>
            <ComboboxInput
                :key="open ? 'open' : closedLabel"
                :model-value="search"
                :display-value="
                    (current: string | undefined) =>
                        multiple ? '' : current ? labelOf(String(current)) : ''
                "
                :placeholder="placeholder"
                :aria-label="label"
                class="suk-input"
                autocomplete="off"
                @update:model-value="onSearch"
            />
            <button
                v-if="clearable && selectedIds.length > 0"
                type="button"
                class="suk-icon-btn"
                aria-label="Bersihkan pilihan"
                :disabled="disabled"
                @click="clearValue"
            >
                <i class="ri-close-line" aria-hidden="true" />
            </button>
            <ComboboxTrigger class="suk-icon-btn" :aria-label="`Buka ${label}`">
                <i class="ri-arrow-down-s-line" aria-hidden="true" />
            </ComboboxTrigger>
        </ComboboxAnchor>
        <ComboboxPortal :disabled="inModal">
            <ComboboxContent
                class="suk-combo-pop"
                :class="[inModal ? 'is-inline' : '', light ? 'is-light' : '']"
                :position="inModal ? 'inline' : 'popper'"
                :side-offset="4"
            >
                <ComboboxViewport class="suk-combo-list">
                    <p v-if="loading" class="suk-hint">Memuat pilihan…</p>
                    <p v-else-if="error" class="suk-msg is-error" role="alert">
                        {{ error }}
                        <button type="button" class="adm-btn-soft" @click="emit('retry')">
                            Coba lagi
                        </button>
                    </p>
                    <ComboboxEmpty v-else class="suk-hint">
                        {{ emptyLabel }}
                    </ComboboxEmpty>
                    <ComboboxGroup
                        v-for="group in groups"
                        :key="group.name || 'semua'"
                    >
                        <ComboboxLabel v-if="group.name" class="suk-combo-label">
                            {{ group.name }}
                        </ComboboxLabel>
                        <ComboboxItem
                            v-for="option in group.items"
                            :key="option.id"
                            :value="String(option.id)"
                            :disabled="option.disabled"
                            class="suk-combo-item"
                        >
                            <ComboboxItemIndicator class="suk-combo-mark">
                                <i class="ri-check-line" aria-hidden="true" />
                            </ComboboxItemIndicator>
                            {{ option.label }}
                        </ComboboxItem>
                    </ComboboxGroup>
                </ComboboxViewport>
            </ComboboxContent>
        </ComboboxPortal>
    </ComboboxRoot>
</template>
