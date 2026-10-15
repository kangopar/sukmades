<script setup lang="ts">
defineProps<{
    id: string;
    title: string;
    component: string;
    usage: string;
}>();
</script>

<template>
    <section :id="id" class="suk-section">
        <header class="suk-section-head">
            <h2>{{ title }}</h2>
            <code>{{ component }}</code>
        </header>
        <p class="suk-usage">{{ usage }}</p>
        <div class="adm-card suk-block">
            <slot />
        </div>
    </section>
</template>
