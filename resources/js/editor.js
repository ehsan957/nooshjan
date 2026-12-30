import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import Placeholder from '@tiptap/extension-placeholder';
import Underline from '@tiptap/extension-underline';
import TextAlign from '@tiptap/extension-text-align';
import Link from '@tiptap/extension-link';

const host = document.querySelector('[data-editor]');

if (host) {
    const input = document.querySelector(host.dataset.target);

    const editor = new Editor({
        element: host,
        content: input?.value || '',
        direction: 'rtl',
        extensions: [
            StarterKit,
            Underline,
            TextAlign.configure({ types: ['heading', 'paragraph'] }),
            Link.configure({ openOnClick: false, autolink: true, HTMLAttributes: { rel: 'noopener', target: '_blank' } }),
            Placeholder.configure({ placeholder: host.dataset.placeholder || 'متن را اینجا بنویسید…' }),
            Image.configure({ inline: false, allowBase64: true }),
        ],
        editorProps: {
            attributes: {
                class: 'prose prose-rtl prose-sm max-w-none min-h-[16rem] px-4 py-3 focus:outline-none',
                dir: 'rtl',
                lang: 'fa',
            },
        },
        onUpdate: ({ editor: e }) => {
            if (input) input.value = e.getHTML();
        },
    });

    window.editor = editor;

    // Toolbar buttons: data-cmd="bold" / data-cmd="align" data-arg="center"
    document.querySelectorAll('[data-cmd]').forEach((btn) => {
        btn.addEventListener('mousedown', (e) => e.preventDefault());
        btn.addEventListener('click', () => {
            const cmd = btn.dataset.cmd;
            const arg = btn.dataset.arg;
            const chain = editor.chain().focus();
            if (cmd === 'align') {
                chain.setTextAlign(arg || 'right').run();
            } else if (cmd === 'link' && arg === 'unset') {
                chain.unsetLink().run();
            } else if (arg) {
                chain[cmd](arg).run();
            } else {
                chain[cmd]().run();
            }
        });
    });

    // Image upload (toolbar button + paste + drop)
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    const uploadUrl = host.dataset.upload;

    async function uploadImage(file) {
        if (!uploadUrl || !file) return false;
        const body = new FormData();
        body.append('image', file);
        const res = await fetch(uploadUrl, {
            method: 'POST',
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf || '' },
            body,
        });
        const data = await res.json();
        if (res.ok && data.url) {
            editor.chain().focus().setImage({ src: data.url, alt: file.name.replace(/\.[^.]+$/, '') }).run();
            return true;
        }
        window.alert(data.message || 'بارگذاری تصویر ناموفق بود.');
        return false;
    }

    const picker = document.querySelector('[data-image-picker]');
    if (picker) {
        const fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.accept = 'image/*';
        fileInput.addEventListener('change', async () => {
            if (fileInput.files?.[0]) await uploadImage(fileInput.files[0]);
            fileInput.value = '';
        });
        picker.addEventListener('click', (e) => {
            e.preventDefault();
            fileInput.click();
        });
    }

    host.addEventListener('drop', (event) => {
        const file = event.dataTransfer?.files?.[0];
        if (file && file.type.startsWith('image/')) {
            event.preventDefault();
            uploadImage(file);
        }
    });

    host.addEventListener('paste', (event) => {
        const file = event.clipboardData?.files?.[0];
        if (file && file.type.startsWith('image/')) {
            event.preventDefault();
            uploadImage(file);
        }
    });
}
