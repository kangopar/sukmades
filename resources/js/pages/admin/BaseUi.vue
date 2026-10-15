<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import ActionDemos from '@/components/catalog/ActionDemos.vue';
import FeedbackDemos from '@/components/catalog/FeedbackDemos.vue';
import LayoutDemos from '@/components/catalog/LayoutDemos.vue';
import TextDemos from '@/components/catalog/TextDemos.vue';
import UtilitiesDemo from '@/components/catalog/UtilitiesDemo.vue';
import AdminState from '@/components/admin/AdminState.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import { canOpen } from '@/data/adminDemo';

const groups = [
    ['peringatan', 'Peringatan'],
    ['lencana', 'Lencana'],
    ['tombol', 'Tombol'],
    ['warna', 'Warna'],
    ['kartu', 'Kartu'],
    ['carousel', 'Carousel'],
    ['dropdown', 'Menu jatuh'],
    ['grid', 'Kisi'],
    ['gambar', 'Gambar'],
    ['tab', 'Tab'],
    ['akordeon', 'Akordeon'],
    ['modal', 'Modal'],
    ['offcanvas', 'Panel sisi'],
    ['kerangka', 'Kerangka'],
    ['progres', 'Progres'],
    ['toast', 'Pemberitahuan'],
    ['media', 'Media'],
    ['sematan', 'Sematan'],
    ['tipografi', 'Tipografi'],
    ['daftar', 'Daftar'],
    ['tautan', 'Tautan'],
    ['umum', 'Umum'],
    ['pita', 'Pita'],
    ['utilitas', 'Utilitas'],
] as const;

const { state, role } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'komponen'));
</script>

<template>
    <Head title="UI dasar" />
    <AdminState
        title="UI dasar"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <div class="suk-catalog">
            <nav class="suk-toc" aria-label="Kategori UI dasar">
                <a
                    v-for="item in groups"
                    :key="item[0]"
                    :href="`#${item[0]}`"
                    >{{ item[1] }}</a
                >
            </nav>
            <FeedbackDemos />
            <LayoutDemos />
            <ActionDemos />
            <TextDemos />
            <UtilitiesDemo />
        </div>
    </AdminState>
</template>
