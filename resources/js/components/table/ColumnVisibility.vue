<script setup lang="ts">
import {
    DropdownMenu,
    DropdownMenuCheckboxItem,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import type { TableColumn } from '@/components/table/types';

defineProps<{
    columns: TableColumn[];
    visible: string[];
}>();

const emit = defineEmits<{
    toggle: [id: string, on: boolean];
}>();
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger class="adm-btn-soft" type="button">
            Kolom
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end">
            <DropdownMenuCheckboxItem
                v-for="column in columns"
                :key="column.id"
                :model-value="visible.includes(column.id)"
                @update:model-value="emit('toggle', column.id, $event === true)"
            >
                {{ column.header }}
            </DropdownMenuCheckboxItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
