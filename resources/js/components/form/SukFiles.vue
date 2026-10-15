<script setup lang="ts">
import { onUnmounted, ref } from 'vue';
import type { UploadItem } from '@/components/form/types';
import { revokeUpload, startDemoProgress } from '@/components/form/uploads';

const props = withDefaults(
    defineProps<{
        modelValue: UploadItem[];
        id: string;
        multiple?: boolean;
        accept?: string;
        maxBytes?: number;
        maxCount?: number;
        dropzone?: boolean;
        imagesOnly?: boolean;
    }>(),
    {
        multiple: false,
        accept: '',
        maxBytes: 1024 * 1024,
        maxCount: 1,
        dropzone: false,
        imagesOnly: false,
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: UploadItem[]];
}>();

const dragging = ref(false);
const message = ref('');

function matches(file: File): boolean {
    if (!props.accept) {
        return true;
    }

    return props.accept.split(',').some((rule) => {
        const token = rule.trim();

        if (token.endsWith('/*')) {
            return file.type.startsWith(token.slice(0, -1));
        }

        return file.type === token || file.name.endsWith(token);
    });
}

function take(list: FileList | File[]): void {
    message.value = '';
    const incoming = [...list];
    const next = props.multiple ? [...props.modelValue] : [];

    if (!props.multiple) {
        props.modelValue.forEach(revokeUpload);
    }

    incoming.forEach((file) => {
        if (next.length >= props.maxCount) {
            message.value = `Maksimal ${props.maxCount} berkas.`;

            return;
        }

        if (file.size > props.maxBytes) {
            message.value = 'Berkas melewati batas ukuran contoh.';

            return;
        }

        if (!matches(file)) {
            message.value = 'Jenis berkas tidak diizinkan pada contoh ini.';

            return;
        }

        const item: UploadItem = {
            id: crypto.randomUUID(),
            file,
            name: file.name,
            size: file.size,
            type: file.type,
            progress: 0,
            error: null,
            previewUrl: file.type.startsWith('image/')
                ? URL.createObjectURL(file)
                : null,
        };

        next.push(item);
        startDemoProgress(item);
    });

    emit('update:modelValue', next);
}

function remove(id: string): void {
    const item = props.modelValue.find((entry) => entry.id === id);

    revokeUpload(item ?? null);
    emit(
        'update:modelValue',
        props.modelValue.filter((entry) => entry.id !== id),
    );
}

function onDrop(event: DragEvent): void {
    dragging.value = false;

    if (event.dataTransfer?.files) {
        take(event.dataTransfer.files);
    }
}

onUnmounted(() => {
    props.modelValue.forEach(revokeUpload);
});
</script>

<template>
    <div>
        <label
            class="suk-drop"
            :class="[dropzone ? 'is-zone' : '', dragging ? 'is-over' : '']"
            :for="id"
            @dragover.prevent="dragging = true"
            @dragleave="dragging = false"
            @drop.prevent="onDrop"
        >
            <input
                :id="id"
                type="file"
                class="sr-only"
                :accept="accept"
                :multiple="multiple"
                @change="
                    take(($event.target as HTMLInputElement).files ?? []);
                    ($event.target as HTMLInputElement).value = '';
                "
            />
            {{
                dropzone
                    ? 'Lepas berkas di sini atau pilih dari perangkat'
                    : imagesOnly
                      ? 'Pilih gambar'
                      : 'Pilih berkas'
            }}
        </label>
        <p class="suk-hint">
            Progres unggah di bawah ini simulasi demo, bukan unggahan server.
            Batas {{ Math.round(maxBytes / 1024) }} KB, {{ maxCount }} berkas.
        </p>
        <p v-if="message" class="suk-msg is-error" role="alert">{{ message }}</p>
        <ul class="suk-files">
            <li v-for="item in modelValue" :key="item.id">
                <img
                    v-if="item.previewUrl"
                    :src="item.previewUrl"
                    alt=""
                    class="suk-preview"
                />
                <span>{{ item.name }}</span>
                <span class="suk-hint">Progres demo {{ item.progress }}%</span>
                <button type="button" @click="remove(item.id)">Hapus</button>
            </li>
        </ul>
    </div>
</template>
