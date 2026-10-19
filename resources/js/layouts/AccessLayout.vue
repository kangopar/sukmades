<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Toaster } from '@/components/ui/sonner';
import PublicLogo from '@/components/public/PublicLogo.vue';
import { useAppearance } from '@/composables/useAppearance';
import { pageLoading } from '@/lib/pageLoading';
import { logout } from '@/routes';
import { edit as editProfile } from '@/routes/profile';

type AccessShare = {
    menu: string[];
    assignments: { role: string; territory: string }[];
};

type NavLink = { permission: string; href: string; label: string; icon: string };
type NavGroup = { id: string; label: string; icon: string; children: NavLink[] };
type NavEntry =
    | { kind: 'link'; key: string; item: NavLink }
    | { kind: 'group'; key: string; group: NavGroup }
    | { kind: 'separator'; key: string };

const page = usePage<{
    auth: { access: AccessShare | null };
}>();
const path = computed(() => page.url.split('?')[0]);
const analyticSheet = computed(() => path.value === '/admin' || path.value === '/admin/laporan');
const open = ref(false);
const collapsed = ref(false);
const wide = ref(false);
const { appearance, updateAppearance } = useAppearance();
const menu = computed(() => page.props.auth.access?.menu ?? []);
const opened = ref<Record<string, boolean>>({});
const sidebarExpanded = computed(() => (wide.value ? !collapsed.value : open.value));

function syncWidth(): void {
    wide.value = window.matchMedia('(min-width: 1024px)').matches;
}

onMounted(() => {
    syncWidth();
    window.addEventListener('resize', syncWidth);
});

onUnmounted(() => {
    window.removeEventListener('resize', syncWidth);
});

function toggleMenu(): void {
    if (window.matchMedia('(min-width: 1024px)').matches) {
        collapsed.value = !collapsed.value;
        open.value = false;

        return;
    }

    open.value = !open.value;
}

function leave(): void {
    router.flushAll();
}

const entries = computed<NavEntry[]>(() => {
    const result: NavEntry[] = [];
    const allowed = (item: NavLink) => menu.value.includes(item.permission);

    const pushLink = (item: NavLink) => {
        if (allowed(item)) {
            result.push({ kind: 'link', key: item.href, item });
        }
    };

    const pushGroup = (group: NavGroup) => {
        const children = group.children.filter(allowed);

        if (children.length > 0) {
            result.push({ kind: 'group', key: group.id, group: { ...group, children } });
        }
    };

    const pushSeparator = (key: string) => {
        result.push({ kind: 'separator', key });
    };

    pushLink({ permission: 'dashboard.view', href: '/admin', label: 'Dasbor', icon: 'ri-dashboard-2-line' });
    pushSeparator('setelah-dasbor');
    pushGroup({
        id: 'jenis-layanan',
        label: 'Jenis Layanan',
        icon: 'ri-service-line',
        children: [
            { permission: 'service_categories.view', href: '/admin/kategori-pelayanan', label: 'Kategori', icon: 'ri-price-tag-3-line' },
            { permission: 'services.view', href: '/admin/layanan', label: 'Layanan', icon: 'ri-service-line' },
            { permission: 'standards.view', href: '/admin/standar', label: 'Standar', icon: 'ri-article-line' },
        ],
    });
    pushGroup({
        id: 'survey',
        label: 'Survey',
        icon: 'ri-survey-line',
        children: [
            { permission: 'instruments.view', href: '/admin/instrumen', label: 'Instrumen', icon: 'ri-questionnaire-line' },
            { permission: 'survey_configs.view', href: '/admin/konfigurasi', label: 'Konfigurasi', icon: 'ri-settings-3-line' },
        ],
    });
    pushSeparator('setelah-survei');
    pushLink({ permission: 'reports.view', href: '/admin/laporan', label: 'Laporan', icon: 'ri-bar-chart-2-line' });
    pushGroup({
        id: 'pengaduan',
        label: 'Pengaduan dan Tindak Lanjut',
        icon: 'ri-customer-service-2-line',
        children: [
            { permission: 'feedback.view', href: '/admin/kritik-saran', label: 'Kritik dan Saran', icon: 'ri-chat-1-line' },
            { permission: 'feedback.view', href: '/admin/alasan-nilai-rendah', label: 'Alasan Nilai Rendah', icon: 'ri-chat-quote-line' },
            { permission: 'followups.view', href: '/admin/tindak-lanjut', label: 'Tindak lanjut', icon: 'ri-task-line' },
        ],
    });
    pushLink({ permission: 'analytics.view', href: '/admin/statistik-pengunjung', label: 'Statistik Pengunjung', icon: 'ri-line-chart-line' });
    pushSeparator('setelah-statistik');
    pushLink({ permission: 'faqs.view', href: '/admin/faq', label: 'FAQ', icon: 'ri-question-answer-line' });
    pushSeparator('setelah-faq');
    pushGroup({
        id: 'pengguna',
        label: 'Manajemen Pengguna',
        icon: 'ri-team-line',
        children: [
            { permission: 'users.view', href: '/admin/pengguna', label: 'Pengguna', icon: 'ri-user-3-line' },
            { permission: 'access.manage', href: '/admin/peran', label: 'Peran dan izin', icon: 'ri-shield-user-line' },
            { permission: 'territories.view', href: '/admin/wilayah', label: 'Kelurahan/Desa', icon: 'ri-map-pin-2-line' },
        ],
    });
    pushGroup({
        id: 'masterdata',
        label: 'Masterdata',
        icon: 'ri-database-2-line',
        children: [
            { permission: 'catalogs.view', href: '/admin/master/pendidikan', label: 'Pendidikan', icon: 'ri-book-open-line' },
            { permission: 'catalogs.view', href: '/admin/master/pekerjaan', label: 'Pekerjaan', icon: 'ri-briefcase-line' },
            { permission: 'catalogs.view', href: '/admin/master/wilayah-administrasi', label: 'Wilayah administrasi', icon: 'ri-road-map-line' },
        ],
    });
    pushGroup({
        id: 'audit',
        label: 'Audit',
        icon: 'ri-shield-check-line',
        children: [
            { permission: 'audits.view', href: '/admin/riwayat-akses', label: 'Riwayat akses', icon: 'ri-history-line' },
            { permission: 'audits.view', href: '/admin/audit-operasional', label: 'Audit operasional', icon: 'ri-file-search-line' },
        ],
    });

    const compact: NavEntry[] = [];

    for (const entry of result) {
        if (entry.kind === 'separator' && (compact.length === 0 || compact[compact.length - 1]?.kind === 'separator')) {
            continue;
        }

        compact.push(entry);
    }

    while (compact[compact.length - 1]?.kind === 'separator') {
        compact.pop();
    }

    return compact;
});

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
    <div class="admin-ui min-h-screen" :class="{ 'is-collapsed': collapsed }">
        <aside id="panel-operasional" class="admin-sidebar" :class="open ? 'is-open' : ''">
            <Link href="/admin" class="admin-brand" @click="open = false">
                <PublicLogo word-class="text-white" />
            </Link>
            <nav aria-label="Menu utama">
                <template v-for="entry in entries" :key="entry.key">
                    <hr v-if="entry.kind === 'separator'" class="admin-menu-separator" />
                    <Link
                        v-else-if="entry.kind === 'link'"
                        :href="entry.item.href"
                        :class="current(entry.item.href) ? 'is-active' : ''"
                        :aria-current="current(entry.item.href) ? 'page' : undefined"
                        @click="open = false"
                    >
                        <i :class="entry.item.icon" aria-hidden="true" />
                        {{ entry.item.label }}
                    </Link>
                    <div v-else>
                        <button type="button" class="admin-group" :aria-expanded="groupOpen(entry.group)" @click="toggleGroup(entry.group.id, groupOpen(entry.group))">
                            <i :class="entry.group.icon" aria-hidden="true" />
                            {{ entry.group.label }}
                            <i class="ri-arrow-right-s-line admin-chevron" :class="groupOpen(entry.group) ? 'is-open' : ''" aria-hidden="true" />
                        </button>
                        <div v-show="groupOpen(entry.group)" class="admin-sub">
                            <Link
                                v-for="item in entry.group.children"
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
                </template>
                <hr class="admin-menu-separator" />
                <Link :href="editProfile()" @click="open = false">
                    <i class="ri-user-line" aria-hidden="true" />
                    Profil
                </Link>
                <Link :href="logout()" as="button" class="admin-side-button" data-test="logout-button" @click="leave">
                    <i class="ri-logout-box-r-line" aria-hidden="true" />
                    Keluar
                </Link>
            </nav>
        </aside>
        <div v-if="open" class="admin-backdrop" @click="open = false" />
        <div class="admin-main">
            <header class="admin-topbar">
                <button
                    type="button"
                    class="adm-btn-soft"
                    :aria-expanded="sidebarExpanded"
                    aria-controls="panel-operasional"
                    :aria-label="sidebarExpanded ? 'Tutup menu' : 'Buka menu'"
                    @click="toggleMenu"
                >
                    Menu
                </button>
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
            <main id="isi" class="admin-page page-loading-host" :aria-busy="pageLoading.visible || pageLoading.partial">
                <div :class="[analyticSheet ? '' : 'adm-card admin-sheet', pageLoading.partial ? 'is-data-pending' : '']">
                    <slot />
                </div>
            </main>
        </div>
        <Toaster />
    </div>
</template>
