<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PublicLogo from '@/components/public/PublicLogo.vue';
import PublicThemeSwitch from '@/components/public/PublicThemeSwitch.vue';
import { Toaster } from '@/components/ui/sonner';
import { pageLoading } from '@/lib/pageLoading';
import { dashboard, login } from '@/routes';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const path = computed(() => page.url.split('?')[0]);
const menuOpen = ref(false);

const demoPage = computed(
    () =>
        path.value === '/survei' ||
        path.value.startsWith('/survei/demo-') ||
        path.value.startsWith('/kecamatan') ||
        path.value.startsWith('/desa') ||
        path.value.startsWith('/kelurahan') ||
        path.value.startsWith('/layanan/DEMO-'),
);

const links = [
    { href: '/', label: 'Beranda', match: (value: string) => value === '/' },
    {
        href: '/direktori',
        label: 'Kecamatan',
        match: (value: string) => value.startsWith('/direktori') && value.split('/').filter(Boolean).length < 4,
    },
    {
        href: '/layanan',
        label: 'Layanan',
        match: (value: string) => value === '/layanan' || (value.startsWith('/direktori/') && value.split('/').filter(Boolean).length >= 4),
    },
    {
        href: '/hasil',
        label: 'Hasil survei',
        match: (value: string) => value.startsWith('/hasil'),
    },
    {
        href: '/survei',
        label: 'Survei',
        match: (value: string) => value.startsWith('/survei'),
    },
    {
        href: '/tentang',
        label: 'Tentang',
        match: (value: string) => value === '/tentang',
    },
];
</script>

<template>
    <div class="public-ui min-h-screen">
        <a
            href="#isi"
            class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-50 focus:bg-[var(--pub-primary)] focus:px-4 focus:py-3 focus:text-white"
        >
            Loncat ke isi
        </a>
        <p v-if="demoPage" class="bg-amber-50 px-3 py-3 text-center text-[13px] text-amber-950">
            Data pada halaman ini bertanda DEMO dan fiktif. Bukan layanan atau
            hasil resmi.
        </p>
        <header
            class="sticky top-0 z-40 border-b border-[var(--pub-border)] bg-[var(--pub-header)]"
        >
            <div class="pub-container flex h-[72px] items-center gap-3">
                <Link
                    href="/"
                    class="inline-flex shrink-0 items-center text-[var(--pub-text)]"
                >
                    <PublicLogo hide-word-on-narrow />
                </Link>
                <nav
                    class="hidden flex-1 justify-center lg:flex"
                    aria-label="Utama"
                >
                    <ul class="flex items-center">
                        <li v-for="item in links" :key="item.href">
                            <a
                                v-if="item.href.includes('#')"
                                :href="item.href"
                                class="inline-flex h-9 items-center px-[14px] text-[16px] font-medium text-[var(--pub-text)]"
                            >
                                {{ item.label }}
                            </a>
                            <Link
                                v-else
                                :href="item.href"
                                class="inline-flex h-9 items-center px-[14px] text-[16px] font-medium"
                                :class="
                                    item.match(path)
                                        ? 'text-[var(--pub-success)]'
                                        : 'text-[var(--pub-text)]'
                                "
                                :aria-current="
                                    item.match(path) ? 'page' : undefined
                                "
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </nav>
                <div class="ml-auto flex items-center gap-2 lg:ml-0">
                    <PublicThemeSwitch />
                    <Link v-if="user" :href="dashboard()" class="pub-btn-soft"
                        >Dasbor</Link
                    >
                    <Link v-else :href="login()" class="pub-btn-soft"
                        >Masuk</Link
                    >
                    <button
                        type="button"
                        class="inline-flex size-9 items-center justify-center rounded border border-[var(--pub-border)] lg:hidden"
                        :aria-expanded="menuOpen"
                        aria-controls="nav-utama"
                        @click="menuOpen = !menuOpen"
                    >
                        <i class="ri-menu-line text-xl" aria-hidden="true" />
                        <span class="sr-only">Menu</span>
                    </button>
                </div>
            </div>
            <nav
                id="nav-utama"
                class="pub-container hidden pb-3"
                :class="menuOpen ? 'max-lg:block' : ''"
                aria-label="Utama seluler"
            >
                <ul class="flex flex-col">
                    <li v-for="item in links" :key="`m-${item.href}`">
                        <a
                            v-if="item.href.includes('#')"
                            :href="item.href"
                            class="inline-flex min-h-11 items-center px-[14px] text-[16px] font-medium text-[var(--pub-text)]"
                            @click="menuOpen = false"
                        >
                            {{ item.label }}
                        </a>
                        <Link
                            v-else
                            :href="item.href"
                            class="inline-flex min-h-11 items-center px-[14px] text-[16px] font-medium"
                            :class="
                                item.match(path)
                                    ? 'text-[var(--pub-success)]'
                                    : 'text-[var(--pub-text)]'
                            "
                            :aria-current="
                                item.match(path) ? 'page' : undefined
                            "
                            @click="menuOpen = false"
                        >
                            {{ item.label }}
                        </Link>
                    </li>
                </ul>
            </nav>
        </header>
        <main id="isi" class="page-loading-host" :aria-busy="pageLoading.visible || pageLoading.partial">
            <div v-if="path === '/'">
                <slot />
            </div>
            <div v-else class="pub-container py-[54px] lg:py-[90px]">
                <slot />
            </div>
        </main>
        <footer class="pub-footer">
            <div class="pub-container grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <PublicLogo word-class="text-white" />
                    <p class="mt-3 text-[13px] leading-6">
                        Survei kepuasan masyarakat atas layanan pemerintahan
                        desa.{{ demoPage ? ' Tampilan ini demo.' : '' }}
                    </p>
                </div>
                <div>
                    <h2>Jelajah</h2>
                    <ul class="mt-3 space-y-1">
                        <li>
                            <Link
                                href="/"
                                class="inline-flex min-h-11 items-center hover:text-white"
                                >Beranda</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/direktori"
                                class="inline-flex min-h-11 items-center hover:text-white"
                                >Kecamatan</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/layanan"
                                class="inline-flex min-h-11 items-center hover:text-white"
                                >Layanan</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/hasil"
                                class="inline-flex min-h-11 items-center hover:text-white"
                                >Hasil survei</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/survei"
                                class="inline-flex min-h-11 items-center hover:text-white"
                                >Survei</Link
                            >
                        </li>
                    </ul>
                </div>
                <div>
                    <h2>Bantuan</h2>
                    <ul class="mt-3 space-y-1">
                        <li>
                            <Link
                                href="/tentang"
                                class="inline-flex min-h-11 items-center hover:text-white"
                                >Tentang</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/faq"
                                class="inline-flex min-h-11 items-center hover:text-white"
                                >FAQ</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/kontak"
                                class="inline-flex min-h-11 items-center hover:text-white"
                                >Kontak</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/privasi"
                                class="inline-flex min-h-11 items-center hover:text-white"
                                >Privasi</Link
                            >
                        </li>
                    </ul>
                </div>
                <div>
                    <h2>Perhatian</h2>
                    <p v-if="demoPage" class="mt-3 text-[13px] leading-6">
                        Kode dan nama pada halaman ini fiktif. Bukan layanan
                        atau hasil resmi Kabupaten Banyuwangi.
                    </p>
                    <p v-else class="mt-3 text-[13px] leading-6">
                        Contoh fiktif tetap berlabel demo. Skor IPKP dan IPAK
                        memakai jawaban tersimpan pada konfigurasi yang sudah
                        mencapai target responden.
                    </p>
                    <p class="mt-3 text-[13px] leading-6">
                        Halaman publik di luar contoh demo dapat mencatat
                        kunjungan tanpa identitas.
                        <Link href="/privasi#kunjungan" class="underline">Penjelasannya</Link>.
                    </p>
                </div>
            </div>
        </footer>
        <Toaster />
    </div>
</template>

<style>
.public-ui input:focus-visible,
.public-ui select:focus-visible,
.public-ui textarea:focus-visible,
.public-ui button:focus-visible,
.public-ui summary:focus-visible,
.public-ui a:focus-visible {
    outline: 2px solid #405189;
    outline-offset: 2px;
}
</style>
