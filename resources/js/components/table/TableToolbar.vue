<script setup lang="ts">
import { pageSizes, type PageSize } from '@/components/table/types';

withDefaults(
    defineProps<{
        search: string;
        pageSize: PageSize;
        searchLabel?: string;
        showSearch?: boolean;
    }>(),
    { searchLabel: 'Cari nama', showSearch: true },
);

const emit = defineEmits<{
    'update:search': [value: string];
    'update:pageSize': [value: PageSize];
}>();
</script>

<template>
    <div class="suk-toolbar-table">
        <div class="suk-toolbar-start">
            <label class="suk-page-size">
                <span class="suk-label">Jumlah data</span>
                <select
                    :value="pageSize"
                    aria-label="Jumlah data"
                    @change="
                        emit(
                            'update:pageSize',
                            Number(($event.target as HTMLSelectElement).value) as PageSize,
                        )
                    "
                >
                    <option v-for="size in pageSizes" :key="size" :value="size">
                        {{ size }}
                    </option>
                </select>
            </label>
            <div v-if="$slots['after-count']" class="suk-toolbar-filters">
                <slot name="after-count" />
            </div>
        </div>
        <div class="suk-toolbar-end">
            <slot name="columns" />
            <input
                v-if="showSearch"
                class="suk-input"
                type="search"
                :value="search"
                :placeholder="searchLabel"
                :aria-label="searchLabel"
                @input="emit('update:search', ($event.target as HTMLInputElement).value)"
            />
        </div>
    </div>
</template>
