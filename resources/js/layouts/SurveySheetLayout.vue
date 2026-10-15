<script setup lang="ts">
import { Toaster } from '@/components/ui/sonner';
</script>

<template>
    <div class="min-h-screen bg-[#eef0f6] text-[#1c1f24]">
        <slot />
        <Toaster />
    </div>
</template>
