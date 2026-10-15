<script setup lang="ts">
import Link from '@tiptap/extension-link';
import Placeholder from '@tiptap/extension-placeholder';
import TextAlign from '@tiptap/extension-text-align';
import StarterKit from '@tiptap/starter-kit';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import { watch } from 'vue';
import { sanitizeRichHtml } from '@/components/form/sanitizeRichHtml';

const props = withDefaults(
    defineProps<{
        modelValue: string;
        readonly?: boolean;
        error?: string;
        placeholder?: string;
    }>(),
    {
        readonly: false,
        error: '',
        placeholder: 'Tulis konten admin atau standar. Bukan kritik responden.',
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const editor = useEditor({
    content: props.modelValue,
    editable: !props.readonly,
    extensions: [
        StarterKit.configure({ link: false }),
        Link.configure({
            openOnClick: false,
            autolink: false,
            protocols: ['http', 'https', 'mailto'],
            validate: (href) => /^(https?:|mailto:)/i.test(href),
        }),
        TextAlign.configure({ types: ['heading', 'paragraph'] }),
        Placeholder.configure({ placeholder: props.placeholder }),
    ],
    onUpdate: ({ editor: current }) => {
        const html = sanitizeRichHtml(current.getHTML());

        if (html !== props.modelValue) {
            emit('update:modelValue', html);
        }
    },
});

watch(
    () => props.modelValue,
    (value) => {
        const current = editor.value;

        if (!current) {
            return;
        }

        if (sanitizeRichHtml(value) !== sanitizeRichHtml(current.getHTML())) {
            current.commands.setContent(sanitizeRichHtml(value), {
                emitUpdate: false,
            });
        }
    },
);

watch(
    () => props.readonly,
    (readonly) => {
        editor.value?.setEditable(!readonly);
    },
);

function addLink(): void {
    const current = editor.value;

    if (!current) {
        return;
    }

    const href = window.prompt('Tautan http, https, atau mailto', 'https://');

    if (!href) {
        return;
    }

    if (!/^(https?:|mailto:)/i.test(href) || /javascript\s*:/i.test(href)) {
        window.alert('Tautan javascript atau data tidak diizinkan.');

        return;
    }

    current.chain().focus().extendMarkRange('link').setLink({ href }).run();
}

function run(action: () => void): void {
    action();
}

function setBlock(value: string): void {
    const current = editor.value;

    if (!current) {
        return;
    }

    const chain = current.chain().focus();

    if (value === 'h2') {
        chain.setHeading({ level: 2 }).run();

        return;
    }

    if (value === 'h3') {
        chain.setHeading({ level: 3 }).run();

        return;
    }

    chain.setParagraph().run();
}
</script>

<template>
    <div class="suk-editor" :class="[error ? 'is-invalid' : '', readonly ? 'is-readonly' : '']">
        <div class="suk-toolbar" role="toolbar" aria-label="Format konten">
            <select
                class="suk-editor-style"
                aria-label="Gaya teks"
                :value="
                    editor?.isActive('heading', { level: 2 })
                        ? 'h2'
                        : editor?.isActive('heading', { level: 3 })
                          ? 'h3'
                          : 'paragraph'
                "
                @change="
                    setBlock(($event.target as HTMLSelectElement).value)
                "
            >
                <option value="paragraph">Paragraf</option>
                <option value="h2">Judul</option>
                <option value="h3">Subjudul</option>
            </select>
            <span class="suk-tool-sep" aria-hidden="true" />
            <button type="button" aria-label="Tebal" :aria-pressed="editor?.isActive('bold')" @click="run(() => editor?.chain().focus().toggleBold().run())">
                <i class="ri-bold" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Miring" :aria-pressed="editor?.isActive('italic')" @click="run(() => editor?.chain().focus().toggleItalic().run())">
                <i class="ri-italic" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Garis bawah" :aria-pressed="editor?.isActive('underline')" @click="run(() => editor?.chain().focus().toggleUnderline().run())">
                <i class="ri-underline" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Coret" :aria-pressed="editor?.isActive('strike')" @click="run(() => editor?.chain().focus().toggleStrike().run())">
                <i class="ri-strikethrough" aria-hidden="true" />
            </button>
            <span class="suk-tool-sep" aria-hidden="true" />
            <button type="button" aria-label="Kutipan" :aria-pressed="editor?.isActive('blockquote')" @click="run(() => editor?.chain().focus().toggleBlockquote().run())">
                <i class="ri-double-quotes-l" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Kode" :aria-pressed="editor?.isActive('code')" @click="run(() => editor?.chain().focus().toggleCode().run())">
                <i class="ri-code-line" aria-hidden="true" />
            </button>
            <span class="suk-tool-sep" aria-hidden="true" />
            <button type="button" aria-label="Daftar butir" :aria-pressed="editor?.isActive('bulletList')" @click="run(() => editor?.chain().focus().toggleBulletList().run())">
                <i class="ri-list-unordered" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Daftar nomor" :aria-pressed="editor?.isActive('orderedList')" @click="run(() => editor?.chain().focus().toggleOrderedList().run())">
                <i class="ri-list-ordered" aria-hidden="true" />
            </button>
            <span class="suk-tool-sep" aria-hidden="true" />
            <button type="button" aria-label="Rata kiri" :aria-pressed="editor?.isActive({ textAlign: 'left' })" @click="run(() => editor?.chain().focus().setTextAlign('left').run())">
                <i class="ri-align-left" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Rata tengah" :aria-pressed="editor?.isActive({ textAlign: 'center' })" @click="run(() => editor?.chain().focus().setTextAlign('center').run())">
                <i class="ri-align-center" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Rata kanan" :aria-pressed="editor?.isActive({ textAlign: 'right' })" @click="run(() => editor?.chain().focus().setTextAlign('right').run())">
                <i class="ri-align-right" aria-hidden="true" />
            </button>
            <span class="suk-tool-sep" aria-hidden="true" />
            <button type="button" aria-label="Tautan" :aria-pressed="editor?.isActive('link')" @click="addLink">
                <i class="ri-link" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Hapus tautan" @click="run(() => editor?.chain().focus().unsetLink().run())">
                <i class="ri-link-unlink" aria-hidden="true" />
            </button>
            <span class="suk-tool-sep" aria-hidden="true" />
            <button type="button" aria-label="Urungkan" @click="run(() => editor?.chain().focus().undo().run())">
                <i class="ri-arrow-go-back-line" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Ulangi" @click="run(() => editor?.chain().focus().redo().run())">
                <i class="ri-arrow-go-forward-line" aria-hidden="true" />
            </button>
        </div>
        <EditorContent :editor="editor" class="suk-editor-body" />
        <p v-if="error" class="suk-msg is-error" role="alert">{{ error }}</p>
    </div>
</template>
