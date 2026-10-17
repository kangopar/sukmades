<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import PageLoading from '@/components/PageLoading.vue';
import { Toaster } from '@/components/ui/sonner';
import PublicLogo from '@/components/public/PublicLogo.vue';
import { useAppearance } from '@/composables/useAppearance';
import { pageLoading } from '@/lib/pageLoading';
import { useAdminSession } from '@/composables/useAdminSession';
import {
    type AdminPageId,
    type DemoRoleId,
    canOpen,
    demoRoles,
} from '@/data/adminDemo';

const page = usePage();
const path = computed(() => page.url.split('?')[0]);
const open = ref(false);
const collapsed = ref(false);

onMounted(() => {
    collapsed.value = window.sessionStorage.getItem('sukmades-demo-sidebar') === 'collapsed';
});

function toggleSidebar(): void {
    collapsed.value = !collapsed.value;
    window.sessionStorage.setItem(
        'sukmades-demo-sidebar',
        collapsed.value ? 'collapsed' : 'open',
    );
}
const { appearance, updateAppearance } = useAppearance();
const { state, role, setRole } = useAdminSession();

const links: { id: AdminPageId; href: string; label: string; icon: string }[] =
    [
        {
            id: 'dashboard',
            href: '/demo/admin',
            label: 'Dasbor',
            icon: 'ri-dashboard-2-line',
        },
        {
            id: 'wilayah',
            href: '/demo/admin/wilayah',
            label: 'Wilayah dan layanan',
            icon: 'ri-map-pin-2-line',
        },
        {
            id: 'standar',
            href: '/demo/admin/standar',
            label: 'Standar pelayanan',
            icon: 'ri-file-list-3-line',
        },
        {
            id: 'tinjauan',
            href: '/demo/admin/tinjauan',
            label: 'Tinjauan',
            icon: 'ri-checkbox-circle-line',
        },
        {
            id: 'konfigurasi',
            href: '/demo/admin/konfigurasi',
            label: 'Konfigurasi',
            icon: 'ri-settings-3-line',
        },
        {
            id: 'instrumen',
            href: '/demo/admin/instrumen',
            label: 'Pratinjau instrumen',
            icon: 'ri-question-answer-line',
        },
        {
            id: 'respons',
            href: '/demo/admin/respons',
            label: 'Respons',
            icon: 'ri-chat-3-line',
        },
        {
            id: 'laporan',
            href: '/demo/admin/laporan',
            label: 'Laporan',
            icon: 'ri-bar-chart-box-line',
        },
        {
            id: 'ekspor',
            href: '/demo/admin/ekspor',
            label: 'Ekspor',
            icon: 'ri-download-2-line',
        },
        {
            id: 'pengguna',
            href: '/demo/admin/pengguna',
            label: 'Pengguna',
            icon: 'ri-team-line',
        },
        {
            id: 'audit',
            href: '/demo/admin/audit',
            label: 'Audit',
            icon: 'ri-shield-check-line',
        },
        {
            id: 'tindak',
            href: '/demo/admin/tindak-lanjut',
            label: 'Tindak lanjut',
            icon: 'ri-flag-2-line',
        },
    ];

const visibleLinks = computed(() =>
    links.filter((item) => canOpen(role.value, item.id)),
);

const componentGroups = [
    {
        hash: 'ui',
        label: 'UI dasar',
        icon: 'ri-box-3-line',
        href: '/demo/admin/komponen/ui',
    },
    { hash: 'lanjut', label: 'UI lanjutan', icon: 'ri-stack-line' },
    { hash: 'widget', label: 'Widget', icon: 'ri-apps-2-line' },
    {
        hash: 'formulir',
        label: 'Formulir',
        icon: 'ri-file-list-3-line',
        href: '/demo/admin/komponen/form',
    },
    {
        hash: 'tabel',
        label: 'Tabel',
        icon: 'ri-table-line',
        href: '/demo/admin/komponen/tabel',
    },
];

const componentsOpen = ref(true);
const showComponents = computed(() => canOpen(role.value, 'komponen'));
const componentSection = ref(
    typeof window === 'undefined' ? '' : window.location.hash.replace('#', ''),
);

function current(href: string): boolean {
    if (href === '/demo/admin') {
        return path.value === '/demo/admin';
    }

    return path.value.startsWith(href);
}
</script>

<template>
    <div class="admin-ui min-h-screen" :class="{ 'is-collapsed': collapsed }">
        <aside id="panel-demo" class="admin-sidebar" :class="open ? 'is-open' : ''">
            <Link href="/demo/admin" class="admin-brand" @click="open = false">
                <PublicLogo word-class="text-white" />
            </Link>
            <p class="admin-role-label">{{ role.scopeLabel }}</p>
            <nav aria-label="Panel demo">
                <Link
                    v-for="item in visibleLinks"
                    :key="item.href"
                    :href="item.href"
                    :class="current(item.href) ? 'is-active' : ''"
                    :aria-current="current(item.href) ? 'page' : undefined"
                    @click="open = false"
                >
                    <i :class="item.icon" aria-hidden="true" />
                    {{ item.label }}
                </Link>
                <template v-if="showComponents">
                    <p class="admin-menu-label">Komponen</p>
                    <button
                        type="button"
                        class="admin-group"
                        :aria-expanded="componentsOpen"
                        @click="componentsOpen = !componentsOpen"
                    >
                        <i class="ri-layout-grid-line" aria-hidden="true" />
                        Pustaka komponen
                        <i
                            class="ri-arrow-right-s-line admin-chevron"
                            :class="componentsOpen ? 'is-open' : ''"
                            aria-hidden="true"
                        />
                    </button>
                    <div v-show="componentsOpen" class="admin-sub">
                        <Link
                            v-for="group in componentGroups"
                            :key="group.hash"
                            :href="
                                group.href ?? `/demo/admin/komponen#${group.hash}`
                            "
                            :class="
                                (
                                    group.href
                                        ? path.startsWith(group.href)
                                        : path === '/demo/admin/komponen' &&
                                          componentSection === group.hash
                                )
                                    ? 'is-active'
                                    : ''
                            "
                            @click="
                                componentSection = group.hash;
                                open = false;
                            "
                        >
                            <i :class="group.icon" aria-hidden="true" />
                            {{ group.label }}
                        </Link>
                    </div>
                </template>
            </nav>
        </aside>
        <div v-if="open" class="admin-backdrop" @click="open = false" />
        <div class="admin-main">
            <header class="admin-topbar">
                <button
                    type="button"
                    class="adm-icon-btn admin-menu-toggle"
                    aria-label="Menu panel"
                    @click="open = !open"
                >
                    <i class="ri-menu-line" aria-hidden="true" />
                </button>
                <button
                    type="button"
                    class="adm-icon-btn admin-sidebar-collapse"
                    :aria-expanded="!collapsed"
                    aria-controls="panel-demo"
                    :aria-label="collapsed ? 'Buka menu panel' : 'Tutup menu panel'"
                    @click="toggleSidebar"
                >
                    <i
                        :class="collapsed ? 'ri-menu-unfold-line' : 'ri-menu-fold-line'"
                        aria-hidden="true"
                    />
                </button>
                <p
                    class="hidden min-w-0 flex-1 truncate text-[13px] text-[var(--adm-muted)] sm:block"
                >
                    Panel demo SUKMADES
                </p>
                <label class="admin-role">
                    <span class="sr-only">Peran demo</span>
                    <select
                        :value="state.roleId"
                        @change="
                            setRole(
                                ($event.target as HTMLSelectElement)
                                    .value as DemoRoleId,
                            )
                        "
                    >
                        <option
                            v-for="item in demoRoles"
                            :key="item.id"
                            :value="item.id"
                        >
                            {{ item.label }}
                        </option>
                    </select>
                </label>
                <button
                    type="button"
                    class="adm-icon-btn"
                    :aria-pressed="appearance === 'light'"
                    aria-label="Terang"
                    @click="updateAppearance('light')"
                >
                    <i class="ri-sun-line" aria-hidden="true" />
                </button>
                <button
                    type="button"
                    class="adm-icon-btn"
                    :aria-pressed="appearance === 'dark'"
                    aria-label="Gelap"
                    @click="updateAppearance('dark')"
                >
                    <i class="ri-moon-line" aria-hidden="true" />
                </button>
                <button
                    type="button"
                    class="adm-icon-btn"
                    :aria-pressed="appearance === 'system'"
                    aria-label="Sistem"
                    @click="updateAppearance('system')"
                >
                    <i class="ri-computer-line" aria-hidden="true" />
                </button>
                <button
                    type="button"
                    class="adm-btn-soft"
                    :aria-pressed="state.showError"
                    @click="state.showError = !state.showError"
                >
                    {{ state.showError ? 'Sembunyikan gagal' : 'Contoh gagal' }}
                </button>
            </header>
            <p class="admin-banner">
                Data DEMO dan fiktif. Pergantian peran hanya mengubah tampilan.
                Bukan pemeriksaan izin produksi.
            </p>
            <main id="isi" class="admin-page page-loading-host" :aria-busy="pageLoading.visible || pageLoading.partial">
                <PageLoading />
                <div :class="{ 'is-data-pending': pageLoading.partial }">
                    <slot />
                </div>
            </main>
            <Toaster
                position="top-right"
                close-button
                :toast-options="{
                    closeButtonAriaLabel: 'Tutup pemberitahuan',
                }"
            />
        </div>
    </div>
</template>
