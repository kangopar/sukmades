<script setup lang="ts">
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import type { ActionTone, RowAction } from '@/components/table/types';

defineProps<{
    variant: 'inline' | 'menu';
    actions: RowAction[];
    menuLabel: string;
}>();

const tones: Record<string, ActionTone> = {
    reset: 'warning',
    edit: 'primary',
    detail: 'info',
    view: 'info',
    open: 'info',
    child: 'success',
    revoke: 'danger',
    standard: 'info',
    sop: 'danger',
    decree: 'warning',
    recognition: 'success',
};

function toneOf(action: RowAction): ActionTone {
    if (action.tone) {
        return action.tone;
    }

    if (action.destructive) {
        return 'danger';
    }

    return tones[action.id] ?? 'primary';
}

const emit = defineEmits<{
    choose: [id: string];
}>();
</script>

<template>
    <TooltipProvider v-if="variant === 'inline'" :delay-duration="200">
        <div class="suk-inline">
            <Tooltip v-for="action in actions" :key="action.id">
                <TooltipTrigger as-child>
                    <button
                        type="button"
                        class="suk-icon-btn"
                        :class="`is-${toneOf(action)}`"
                        :aria-label="action.label"
                        @click="emit('choose', action.id)"
                    >
                        <i :class="action.icon" aria-hidden="true" />
                    </button>
                </TooltipTrigger>
                <TooltipContent>{{ action.label }}</TooltipContent>
            </Tooltip>
        </div>
    </TooltipProvider>
    <DropdownMenu v-else>
        <DropdownMenuTrigger
            class="suk-icon-btn"
            type="button"
            :aria-label="menuLabel"
        >
            <i class="ri-more-2-fill" aria-hidden="true" />
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end">
            <DropdownMenuItem
                v-for="action in actions"
                :key="action.id"
                :variant="action.destructive ? 'destructive' : 'default'"
                @select="emit('choose', action.id)"
            >
                <i :class="action.icon" aria-hidden="true" />
                {{ action.label }}
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
