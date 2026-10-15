<script setup lang="ts">
defineProps<{
    title?: string;
    wide?: boolean;
}>();
</script>

<template>
    <article class="adm-card adm-section" :class="wide ? 'is-wide' : ''">
        <header v-if="title || $slots.actions" class="adm-card-head">
            <h2 v-if="title">{{ title }}</h2>
            <div v-if="$slots.actions" class="adm-card-actions">
                <slot name="actions" />
            </div>
        </header>
        <div class="adm-card-body">
            <slot />
        </div>
        <footer v-if="$slots.footer" class="adm-card-foot">
            <slot name="footer" />
        </footer>
    </article>
</template>
