<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PageLoading from '@/components/PageLoading.vue';
import { Toaster } from '@/components/ui/sonner';
import PublicLogo from '@/components/public/PublicLogo.vue';
import { useAppearance } from '@/composables/useAppearance';
import { pageLoading } from '@/lib/pageLoading';
import { logout } from '@/routes';

type AccessShare = {
    menu: string[];
    assignments: { role: string; territory: string }[];
};

type NavLink = { permission: string; href: string; label: string; icon: string };
type NavGroup = { id: string; label: string; icon: string; children: NavLink[] };

const page = usePage<{
    auth: { access: AccessShare | null };
}>();
const path = computed(() => page.url.split('?')[0]);
const analyticSheet = computed(() => path.value === '/admin' || path.value === '/admin/laporan');
const open = ref(false);
const { appearance, updateAppearance } = useAppearance();
const menu = computed(() => page.props.auth.access?.menu ?? []);
const assignments = computed(() => page.props.auth.access?.assignments ?? []);
const opened = ref<Record<string, boolean>>({});

const dashboard: NavLink = { permission: 'dashboard.view', href: '/admin', label: 'Dasbor', icon: 'ri-dashboard-2-line' };

const groups = computed<NavGroup[]>(() =>
    [
        {
            id: 'jenis-layanan',
            label: 'Jenis Layanan',
            icon: 'ri-service-line',
            children: [
                { permission: 'service_categories.view', href: '/admin/kategori-pelayanan', label: 'Kategori', icon: 'ri-price-tag-3-line' },
                { permission: 'services.view', href: '/admin/layanan', label: 'Layanan', icon: 'ri-service-line' },
                { permission: 'standards.view', href: '/admin/standar', label: 'Standar', icon: 'ri-article-line' },
            ],
        },
        {
            id: 'pengguna',
            label: 'Manajemen Pengguna',
            icon: 'ri-team-line',
            children: [
                { permission: 'territories.view', href: '/admin/wilayah', label: 'Kelurahan/Desa', icon: 'ri-map-pin-2-line' },
                { permission: 'access.manage', href: '/admin/peran', label: 'Peran dan izin', icon: 'ri-shield-user-line' },
                { permission: 'users.view', href: '/admin/pengguna', label: 'Pengguna', icon: 'ri-user-3-line' },
            ],
        },
        {
            id: 'masterdata',
            label: 'Masterdata',
            icon: 'ri-database-2-line',
            children: [
                { permission: 'catalogs.view', href: '/admin/master/pendidikan', label: 'Pendidikan', icon: 'ri-book-open-line' },
                { permission: 'catalogs.view', href: '/admin/master/pekerjaan', label: 'Pekerjaan', icon: 'ri-briefcase-line' },
                { permission: 'catalogs.view', href: '/admin/master/wilayah-administrasi', label: 'Wilayah administrasi', icon: 'ri-road-map-line' },
            ],
        },
    ]
        .map((group) => ({
            ...group,
            children: group.children.filter((item) => menu.value.includes(item.permission)),
        }))
        .filter((group) => group.children.length > 0),
);

const rest = computed(() =>
    [
        { permission: 'reports.view', href: '/admin/laporan', label: 'Laporan', icon: 'ri-bar-chart-2-line' },
        { permission: 'survey_configs.view', href: '/admin/konfigurasi', label: 'Konfigurasi', icon: 'ri-settings-3-line' },
        { permission: 'standards.view', href: '/admin/instrumen', label: 'Instrumen', icon: 'ri-questionnaire-line' },
        { permission: 'followups.view', href: '/admin/tindak-lanjut', label: 'Tindak lanjut', icon: 'ri-task-line' },
        { permission: 'audits.view', href: '/admin/riwayat-akses', label: 'Riwayat akses', icon: 'ri-history-line' },
        { permission: 'audits.view', href: '/admin/audit-operasional', label: 'Audit operasional', icon: 'ri-file-search-line' },
    ].filter((item) => menu.value.includes(item.permission)),
);

function current(href: string): boolean {
    if (href === '/admin') {
        return path.value === '/admin';
    }

    return path.value.startsWith(href);
}

function groupOpen(group: NavGroup): boolean {
    if (opened.value[group.id] !== undefined) {
        return opened.value[group.id];
    }

    return group.children.some((item) => current(item.href));
}

function toggleGroup(id: string, value: boolean): void {
    opened.value = { ...opened.value, [id]: !value };
}
</script>

<template>
    <div class="admin-ui min-h-screen">
        <aside class="admin-sidebar" :class="open ? 'is-open' : ''">
            <Link href="/admin" class="admin-brand" @click="open = false">
                <PublicLogo word-class="text-white" />
            </Link>
            <p class="admin-role-label">Panel operasional</p>
            <nav aria-label="Panel operasional">
                <Link
                    v-if="menu.includes(dashboard.permission)"
                    :href="dashboard.href"
                    :class="current(dashboard.href) ? 'is-active' : ''"
                    :aria-current="current(dashboard.href) ? 'page' : undefined"
                    @click="open = false"
                >
                    <i :class="dashboard.icon" aria-hidden="true" />
                    {{ dashboard.label }}
                </Link>
                <div v-for="group in groups" :key="group.id">
                    <button type="button" class="admin-group" :aria-expanded="groupOpen(group)" @click="toggleGroup(group.id, groupOpen(group))">
                        <i :class="group.icon" aria-hidden="true" />
                        {{ group.label }}
                        <i class="ri-arrow-right-s-line admin-chevron" :class="groupOpen(group) ? 'is-open' : ''" aria-hidden="true" />
                    </button>
                    <div v-show="groupOpen(group)" class="admin-sub">
                        <Link
                            v-for="item in group.children"
                            :key="item.href"
                            :href="item.href"
                            :class="current(item.href) ? 'is-active' : ''"
                            :aria-current="current(item.href) ? 'page' : undefined"
                            @click="open = false"
                        >
                            <i :class="item.icon" aria-hidden="true" />
                            {{ item.label }}
                        </Link>
                    </div>
                </div>
                <p v-if="rest.length" class="admin-menu-label">Lainnya</p>
                <Link
                    v-for="item in rest"
                    :key="item.href"
                    :href="item.href"
                    :class="current(item.href) ? 'is-active' : ''"
                    :aria-current="current(item.href) ? 'page' : undefined"
                    @click="open = false"
                >
                    <i :class="item.icon" aria-hidden="true" />
                    {{ item.label }}
                </Link>
            </nav>
        </aside>
        <div v-if="open" class="admin-backdrop" @click="open = false" />
        <div class="admin-main">
            <header class="admin-topbar">
                <button type="button" class="adm-btn-soft" @click="open = true">
                    Menu
                </button>
                <p v-if="assignments.length" class="admin-role-label">
                    {{ assignments.map((item) => `${item.role} · ${item.territory}`).join('; ') }}
                </p>
                <div class="admin-theme">
                    <button type="button" class="adm-btn-soft" :aria-pressed="appearance === 'light'" aria-label="Terang" @click="updateAppearance('light')">
                        <i class="ri-sun-line" aria-hidden="true" />
                    </button>
                    <button type="button" class="adm-btn-soft" :aria-pressed="appearance === 'dark'" aria-label="Gelap" @click="updateAppearance('dark')">
                        <i class="ri-moon-line" aria-hidden="true" />
                    </button>
                    <button type="button" class="adm-btn-soft" :aria-pressed="appearance === 'system'" aria-label="Sistem" @click="updateAppearance('system')">
                        <i class="ri-computer-line" aria-hidden="true" />
                    </button>
                </div>
            </header>
            <main id="isi" class="admin-page">
                <div :class="analyticSheet ? '' : 'adm-card admin-sheet'">
                    <slot />
                </div>
            </main>
        </div>
        <Toaster />
    </div>
</template>
