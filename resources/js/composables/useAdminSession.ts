import { computed, reactive, watch } from 'vue';
import {
    type AdminConfiguration,
    type AdminFilters,
    type DemoRoleId,
    type StandardRevision,
    adminResponses,
    emptyFilters,
    filterResponses,
    initialRevisions,
    matchingConfigurations,
    roleById,
    summarize,
} from '@/data/adminDemo';

export type FollowUp = {
    id: string;
    element: string;
    text: string;
    count: number;
    status: 'terbuka' | 'selesai';
};

export type ExportJob = {
    id: string;
    label: string;
    status: 'antri' | 'memproses' | 'selesai' | 'gagal';
    note: string;
};

export type AuditEntry = {
    id: string;
    at: string;
    actor: string;
    action: string;
    detail: string;
};

const roleKey = 'sukmades-demo-role';

function readRole(): DemoRoleId {
    if (typeof window === 'undefined') {
        return 'kabupaten';
    }

    const stored = window.sessionStorage.getItem(roleKey);
    const known: DemoRoleId[] = [
        'kabupaten',
        'kecamatan',
        'desa',
        'reviewer',
        'pimpinan',
        'auditor',
    ];

    if (stored && known.includes(stored as DemoRoleId)) {
        return stored as DemoRoleId;
    }

    return 'kabupaten';
}

const reasonSeed = summarize(adminResponses, []).reasons.slice(0, 6);

const state = reactive({
    roleId: 'kabupaten' as DemoRoleId,
    filters: { ...emptyFilters } as AdminFilters,
    revisions: initialRevisions() as StandardRevision[],
    extraConfigurations: [] as AdminConfiguration[],
    followUps: reasonSeed.map((item, index) => ({
        id: `demo-tl-${index + 1}`,
        element: item.element,
        text: item.text,
        count: item.count,
        status: (index % 3 === 0 ? 'selesai' : 'terbuka') as FollowUp['status'],
    })),
    jobs: [] as ExportJob[],
    audit: [
        {
            id: 'demo-audit-1',
            at: '2026-10-08T06:40:00.000Z',
            actor: 'sistem demo',
            action: 'Agregasi demo selesai',
            detail: '300 baris sintetis dihitung di peramban. Bukan worker produksi.',
        },
    ] as AuditEntry[],
    showError: false,
    ready: false,
    booted: false,
});

function log(actor: string, action: string, detail: string): void {
    state.audit.unshift({
        id: `demo-audit-${state.audit.length + 1}`,
        at: new Date().toISOString(),
        actor,
        action,
        detail,
    });
}

watch(
    () => state.roleId,
    (value, previous) => {
        if (typeof window !== 'undefined') {
            window.sessionStorage.setItem(roleKey, value);
        }

        if (!previous || previous === value) {
            return;
        }

        state.filters.district = '';
        state.filters.village = '';
        state.filters.service = '';
        state.filters.configuration = '';
        log(
            roleById(value).userName,
            'Peran demo diganti',
            `Peran tampilan menjadi ${roleById(value).label}. Bukan izin server.`,
        );
    },
);

export function useAdminSession() {
    if (!state.booted && typeof window !== 'undefined') {
        state.roleId = readRole();
        state.booted = true;
        window.setTimeout(() => {
            state.ready = true;
        }, 180);
    }

    const role = computed(() => roleById(state.roleId));

    const rows = computed(() => filterResponses(role.value, state.filters));
    const configs = computed(() =>
        matchingConfigurations(
            role.value,
            state.filters,
            state.extraConfigurations,
        ),
    );
    const summary = computed(() => summarize(rows.value, configs.value));

    return {
        state,
        role,
        rows,
        configs,
        summary,
        log,
        setRole(value: DemoRoleId) {
            state.roleId = value;
        },
    };
}
