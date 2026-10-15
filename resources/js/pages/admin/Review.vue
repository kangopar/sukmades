<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import AdminState from '@/components/admin/AdminState.vue';
import SukTextarea from '@/components/form/SukTextarea.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import { canOpen, demoRoles, serviceName } from '@/data/adminDemo';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

const { state, role, log } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'tinjauan'));
const note = ref('');
const noteError = ref('');
const pendingDecision = ref<{
    id: string;
    status: 'disetujui' | 'perlu revisi';
} | null>(null);
const pending = computed(() =>
    state.revisions.filter((item) => item.status === 'diajukan'),
);

function actorName(userId: string): string {
    return demoRoles.find((item) => item.userId === userId)?.userName ?? userId;
}

function plainText(value: string): string {
    return value
        .replace(/<[^>]+>/g, ' ')
        .replace(/&nbsp;/g, ' ')
        .trim();
}

function ask(id: string, status: 'disetujui' | 'perlu revisi'): void {
    if (status === 'perlu revisi' && note.value.trim() === '') {
        noteError.value = 'Isi catatan revisi.';

        return;
    }

    noteError.value = '';
    pendingDecision.value = { id, status };
}

function decide(): void {
    const request = pendingDecision.value;

    if (!request) {
        return;
    }

    const { id, status } = request;
    pendingDecision.value = null;
    const revision = state.revisions.find((item) => item.id === id);

    if (!revision || revision.submittedBy === role.value.userId) {
        return;
    }

    if (status === 'perlu revisi' && note.value.trim() === '') {
        noteError.value = 'Isi catatan revisi.';

        return;
    }

    revision.status = status;
    revision.note = note.value.trim();
    note.value = '';
    noteError.value = '';
    log(
        role.value.userName,
        status === 'disetujui' ? 'Revisi disetujui' : 'Revisi dikembalikan',
        serviceName(revision.serviceCode),
    );
    toast.success(
        status === 'disetujui'
            ? 'Persetujuan demo tercatat di peramban.'
            : 'Catatan revisi demo tercatat di peramban.',
        { closeButton: true },
    );
}
</script>

<template>
    <Head title="Tinjauan standar" />
    <AdminState
        title="Revisi dan tinjauan"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        :empty="pending.length === 0"
        empty-text="Tidak ada revisi yang menunggu tinjauan."
        @retry="state.showError = false"
    >
        <article
            v-for="revision in pending"
            :key="revision.id"
            class="adm-card mb-4"
        >
            <h2>
                {{ serviceName(revision.serviceCode) }} · versi
                {{ revision.version }}
            </h2>
            <p>
                Diajukan oleh {{ actorName(revision.submittedBy) }}. Pengaju
                tidak dapat menyetujui pengajuannya sendiri.
            </p>
            <p class="mt-2">{{ plainText(revision.fields[2] ?? '') }}</p>
            <label class="adm-field mt-3" for="catatan-tinjauan">Catatan</label>
            <SukTextarea
                id="catatan-tinjauan"
                v-model="note"
                :rows="3"
                :invalid="noteError !== ''"
                placeholder="Catatan tinjauan, teks biasa"
            />
            <p v-if="noteError" class="adm-error">{{ noteError }}</p>
            <div class="mt-3 flex flex-wrap gap-2">
                <button
                    type="button"
                    class="adm-btn"
                    :disabled="revision.submittedBy === role.userId"
                    @click="ask(revision.id, 'disetujui')"
                >
                    Setujui
                </button>
                <button
                    type="button"
                    class="adm-btn-soft"
                    :disabled="revision.submittedBy === role.userId"
                    @click="ask(revision.id, 'perlu revisi')"
                >
                    Minta revisi
                </button>
            </div>
            <p v-if="revision.submittedBy === role.userId" class="adm-help">
                Tombol mati karena peran demo ini adalah pengaju revisi
                tersebut.
            </p>
        </article>
        <Dialog
            :open="pendingDecision !== null"
            @update:open="pendingDecision = $event ? pendingDecision : null"
        >
            <DialogContent :show-close-button="false">
                <DialogHeader>
                    <DialogTitle>
                        {{
                            pendingDecision?.status === 'disetujui'
                                ? 'Setujui revisi demo'
                                : 'Minta revisi demo'
                        }}
                    </DialogTitle>
                    <DialogDescription>
                        Keputusan hanya mengubah fixture di peramban.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <button
                        type="button"
                        class="adm-btn-soft"
                        @click="pendingDecision = null"
                    >
                        Batal
                    </button>
                    <button type="button" class="adm-btn" @click="decide">
                        Lanjut
                    </button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AdminState>
</template>
