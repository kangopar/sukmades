<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    items: { label: string; value: number }[];
    max?: number;
}>();

const peak = computed(
    () => props.max ?? Math.max(1, ...props.items.map((item) => item.value)),
);
</script>

<template>
    <div class="adm-bars" aria-hidden="true">
        <div v-for="item in items" :key="item.label" class="adm-bar">
            <span>{{ item.label }}</span>
            <span class="adm-bar-track"
                ><span
                    class="adm-bar-fill"
                    :style="{
                        width: `${Math.round((item.value / peak) * 100)}%`,
                    }"
            /></span>
            <strong>{{
                Number.isInteger(item.value)
                    ? item.value
                    : item.value.toFixed(2)
            }}</strong>
        </div>
    </div>
</template>
