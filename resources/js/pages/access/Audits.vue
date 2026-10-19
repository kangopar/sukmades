<script setup lang="ts">
import AuditBoard from '@/components/audit/AuditBoard.vue';
import type { FormOption } from '@/components/form/types';

type Row = {
    id: string;
    action: string;
    permission: string;
    module: string;
    result: string;
    actor: string;
    territory: string;
    correlation: string;
    created_at: string;
};
type Pager = {
    data: Row[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

defineProps<{
    logs: Pager;
    filters: { q: string; actor: string; module: string; action: string; result: string; territory: string; from: string; until: string };
    modules: FormOption[];
    results: FormOption[];
    actors: FormOption[];
    units: FormOption[];
    canExport: boolean;
    loadError: string | null;
}>();
</script>

<template>
    <AuditBoard
        title="Riwayat akses"
        endpoint="/admin/riwayat-akses"
        export-url="/admin/riwayat-akses/ekspor"
        detail-base="/admin/riwayat-akses"
        :rows="logs"
        :filters="filters"
        :modules="modules"
        :results="results"
        :actors="actors"
        :units="units"
        :can-export="canExport"
        :load-error="loadError"
    />
</template>
