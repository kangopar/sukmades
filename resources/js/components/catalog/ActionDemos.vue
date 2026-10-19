<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import CatalogSection from '@/components/catalog/CatalogSection.vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuRadioGroup,
    DropdownMenuRadioItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import {
    PopoverContent,
    PopoverPortal,
    PopoverRoot,
    PopoverTrigger,
} from 'reka-ui';

const loading = ref(false);
const choice = ref('draf');
const sides = [
    { side: 'right', label: 'Kanan' },
    { side: 'left', label: 'Kiri' },
    { side: 'top', label: 'Atas' },
    { side: 'bottom', label: 'Bawah' },
] as const;

function loadSample(): void {
    loading.value = true;
    window.setTimeout(() => {
        loading.value = false;
    }, 1200);
}

function keepOpen(event: Event): void {
    event.preventDefault();
}
</script>

<template>
    <CatalogSection
        id="tombol"
        title="Tombol"
        component="SukButton"
        usage="Padat, garis, lunak, ukuran, grup, blok, nonaktif, dan memuat."
    >
        <TooltipProvider :delay-duration="200">
            <div class="suk-row">
                <button type="button" class="suk-btn is-primary">Utama</button>
                <button type="button" class="suk-btn is-secondary">
                    Sekunder
                </button>
                <button type="button" class="suk-btn is-success">
                    Berhasil
                </button>
                <button type="button" class="suk-btn is-danger">Bahaya</button>
                <button type="button" class="suk-btn is-warning">
                    Peringatan
                </button>
                <button type="button" class="suk-btn is-info">Info</button>
                <button type="button" class="suk-btn is-light">Terang</button>
                <button type="button" class="suk-btn is-dark">Gelap</button>
                <button type="button" class="suk-btn is-link">Tautan</button>
            </div>
            <div class="suk-row">
                <button type="button" class="suk-btn is-outline is-primary">
                    Garis
                </button>
                <button type="button" class="suk-btn is-soft is-success">
                    Lunak
                </button>
                <button type="button" class="suk-btn is-primary is-pill">
                    Pil
                </button>
                <button type="button" class="suk-btn is-primary is-sm">
                    Kecil
                </button>
                <button type="button" class="suk-btn is-primary is-lg">
                    Besar
                </button>
                <button type="button" class="suk-btn is-primary" disabled>
                    Nonaktif
                </button>
                <button
                    type="button"
                    class="suk-btn is-primary"
                    :class="loading ? 'is-loading' : ''"
                    :disabled="loading"
                    :aria-busy="loading"
                    @click="loadSample"
                >
                    <i
                        v-if="loading"
                        class="ri-loader-4-line"
                        aria-hidden="true"
                    />
                    {{ loading ? 'Memuat' : 'Muat contoh' }}
                </button>
            </div>
            <div class="suk-group" role="group" aria-label="Grup tombol">
                <button type="button" class="suk-btn is-outline is-primary">
                    Kiri
                </button>
                <button type="button" class="suk-btn is-outline is-primary">
                    Tengah
                </button>
                <button type="button" class="suk-btn is-outline is-primary">
                    Kanan
                </button>
            </div>
            <button type="button" class="suk-btn is-primary is-block">
                Lebar penuh
            </button>
            <Tooltip>
                <TooltipTrigger as-child>
                    <button
                        type="button"
                        class="suk-icon-btn"
                        aria-label="Sunting contoh"
                    >
                        <i class="ri-pencil-line" aria-hidden="true" />
                    </button>
                </TooltipTrigger>
                <TooltipContent>Sunting contoh</TooltipContent>
            </Tooltip>
        </TooltipProvider>
    </CatalogSection>

    <CatalogSection
        id="dropdown"
        title="Menu jatuh"
        component="DropdownMenu"
        usage="Label, pemisah, pilihan radio, dan posisi yang tidak terpotong kartu."
    >
        <div class="suk-card" style="overflow: hidden">
            <div class="suk-card-body suk-row">
                <DropdownMenu>
                    <DropdownMenuTrigger class="suk-btn is-primary">
                        Status contoh
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="start" :collision-padding="12">
                        <DropdownMenuLabel>Pilih status</DropdownMenuLabel>
                        <DropdownMenuSeparator />
                        <DropdownMenuRadioGroup v-model="choice">
                            <DropdownMenuRadioItem value="draf"
                                >Draf</DropdownMenuRadioItem
                            >
                            <DropdownMenuRadioItem value="diajukan"
                                >Diajukan</DropdownMenuRadioItem
                            >
                        </DropdownMenuRadioGroup>
                    </DropdownMenuContent>
                </DropdownMenu>
                <DropdownMenu>
                    <DropdownMenuTrigger class="suk-btn is-light"
                        >Rata kanan</DropdownMenuTrigger
                    >
                    <DropdownMenuContent align="end" :collision-padding="12">
                        <DropdownMenuItem>Lihat</DropdownMenuItem>
                        <DropdownMenuItem disabled
                            >Hapus, nonaktif</DropdownMenuItem
                        >
                    </DropdownMenuContent>
                </DropdownMenu>
                <span class="suk-label">Terpilih: {{ choice }}</span>
            </div>
        </div>
    </CatalogSection>

    <CatalogSection
        id="modal"
        title="Modal"
        component="Dialog"
        usage="Fokus terkunci, Escape menutup, fokus kembali, dan gulir halaman terkunci."
    >
        <div class="suk-row">
            <Dialog>
                <DialogTrigger class="suk-btn is-primary"
                    >Buka modal</DialogTrigger
                >
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Modal demo</DialogTitle>
                        <DialogDescription>
                            Tekan Escape atau tombol tutup. Fokus kembali ke
                            pemicu.
                        </DialogDescription>
                    </DialogHeader>
                </DialogContent>
            </Dialog>
            <Dialog>
                <DialogTrigger class="suk-btn is-light">Kecil</DialogTrigger>
                <DialogContent class="sm:max-w-xs">
                    <DialogHeader>
                        <DialogTitle>Ukuran kecil</DialogTitle>
                        <DialogDescription>Lebar terbatas.</DialogDescription>
                    </DialogHeader>
                </DialogContent>
            </Dialog>
            <Dialog>
                <DialogTrigger class="suk-btn is-light">Gulir</DialogTrigger>
                <DialogContent class="max-h-[70vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>Isi panjang</DialogTitle>
                        <DialogDescription
                            >Badan modal dapat digulir.</DialogDescription
                        >
                    </DialogHeader>
                    <p v-for="n in 8" :key="n">
                        Baris contoh {{ n }}. Bukan naskah survei.
                    </p>
                </DialogContent>
            </Dialog>
            <Dialog>
                <DialogTrigger class="suk-btn is-outline is-primary"
                    >Latar diam</DialogTrigger
                >
                <DialogContent @interact-outside="keepOpen">
                    <DialogHeader>
                        <DialogTitle>Latar tidak menutup</DialogTitle>
                        <DialogDescription>
                            Klik di luar tidak menutup. Escape dan tombol tutup
                            tetap bekerja.
                        </DialogDescription>
                    </DialogHeader>
                </DialogContent>
            </Dialog>
        </div>
    </CatalogSection>

    <CatalogSection
        id="offcanvas"
        title="Panel sisi"
        component="Sheet"
        usage="Kanan, kiri, atas, dan bawah. Escape mengembalikan fokus."
    >
        <div class="suk-row">
            <Sheet v-for="item in sides" :key="item.side">
                <SheetTrigger class="suk-btn is-primary">{{
                    item.label
                }}</SheetTrigger>
                <SheetContent :side="item.side">
                    <SheetHeader>
                        <SheetTitle>Panel {{ item.label }}</SheetTitle>
                        <SheetDescription
                            >Contoh panel. Tidak menyimpan
                            data.</SheetDescription
                        >
                    </SheetHeader>
                </SheetContent>
            </Sheet>
        </div>
    </CatalogSection>

    <CatalogSection
        id="umum"
        title="Umum"
        component="Tooltip, Popover, jejak, halaman, pemutar"
        usage="Tooltip empat arah, popover, jejak, halaman, dan pemutar."
    >
        <TooltipProvider :delay-duration="200">
            <div class="suk-row">
                <Tooltip v-for="item in sides" :key="item.side">
                    <TooltipTrigger as-child>
                        <button type="button" class="suk-btn is-light">
                            {{ item.label }}
                        </button>
                    </TooltipTrigger>
                    <TooltipContent :side="item.side"
                        >Petunjuk {{ item.label }}</TooltipContent
                    >
                </Tooltip>
            </div>
        </TooltipProvider>
        <PopoverRoot>
            <PopoverTrigger class="suk-btn is-primary"
                >Buka popover</PopoverTrigger
            >
            <PopoverPortal>
                <PopoverContent
                    class="suk-card"
                    side="bottom"
                    :side-offset="8"
                    :collision-padding="12"
                    style="z-index: 60; width: 220px"
                >
                    <div class="suk-card-body">
                        <p>Popover contoh. Tidak terpotong tepi layar.</p>
                    </div>
                </PopoverContent>
            </PopoverPortal>
        </PopoverRoot>
        <nav aria-label="Jejak">
            <ol class="suk-list is-row">
                <li><Link class="suk-link" href="/demo/admin">Dasbor</Link></li>
                <li>Komponen</li>
                <li aria-current="page">UI dasar</li>
            </ol>
        </nav>
        <nav class="suk-row" aria-label="Halaman contoh">
            <button type="button" class="suk-btn is-light" disabled>
                Sebelumnya
            </button>
            <button
                type="button"
                class="suk-btn suk-page-btn"
                aria-current="page"
            >
                1
            </button>
            <button type="button" class="suk-btn is-light">2</button>
            <button type="button" class="suk-btn is-light">Berikutnya</button>
        </nav>
        <div class="suk-row" role="status" aria-label="Memuat contoh">
            <span class="suk-spin" />
            <span class="suk-label">Memuat</span>
        </div>
    </CatalogSection>
</template>
