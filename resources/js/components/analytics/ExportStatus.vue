<script setup lang="ts">
import { ref } from 'vue';

defineProps<{
    status: 'siap' | 'belum' | 'gagal';
    filterLabel: string;
    cutoff: string;
    contextId: string;
}>();

const note = ref('');

const labels = {
    siap: 'Siap ditinjau pada demo. Berkas tidak diunduh.',
    belum: 'Belum ada data untuk diekspor pada filter ini.',
    gagal: 'Ekspor demo gagal mengikuti kasus grafik.',
};
</script>

<template>
    <section class="analytic-card analytic-export">
        <h2>Snapshot dan ekspor</h2>
        <p>Publikasi: belum diterbitkan. Ekspor demo tidak memanggil endpoint operasional.</p>
        <dl>
            <div>
                <dt>Filter</dt>
                <dd>{{ filterLabel }}</dd>
            </div>
            <div>
                <dt>Batas hitung</dt>
                <dd>{{ cutoff }}</dd>
            </div>
            <div>
                <dt>Konteks</dt>
                <dd>{{ contextId }}</dd>
            </div>
            <div>
                <dt>Status berkas</dt>
                <dd>{{ labels[status] }}</dd>
            </div>
        </dl>
        <button type="button" class="analytic-btn-soft" @click="note = 'Unduhan demo tidak membuat berkas.'">
            Lihat status unduhan
        </button>
        <p v-if="note" role="status">{{ note }}</p>
    </section>
</template>
