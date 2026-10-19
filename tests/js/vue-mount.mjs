import { createRenderer } from '@vue/runtime-core';

const nodeOps = {
    insert(child, parent, anchor) {
        parent.children ??= [];
        child.parent = parent;

        if (anchor) {
            const index = parent.children.indexOf(anchor);
            parent.children.splice(index < 0 ? parent.children.length : index, 0, child);

            return;
        }

        parent.children.push(child);
    },
    remove(child) {
        const parent = child?.parent;

        if (!parent?.children) {
            return;
        }

        const index = parent.children.indexOf(child);

        if (index >= 0) {
            parent.children.splice(index, 1);
        }

        child.parent = null;
    },
    createElement(type) {
        return { type, props: {}, children: [], parent: null, text: '' };
    },
    createText(text) {
        return { type: 'text', text, parent: null, props: {} };
    },
    createComment(text) {
        return { type: 'comment', text, parent: null, props: {} };
    },
    setText(node, text) {
        node.text = text;
    },
    setElementText(node, text) {
        node.text = text;
    },
    parentNode(node) {
        return node?.parent ?? null;
    },
    nextSibling(node) {
        const siblings = node?.parent?.children ?? [];
        const index = siblings.indexOf(node);

        return siblings[index + 1] ?? null;
    },
    querySelector() {
        return null;
    },
    setScopeId() {},
    cloneNode(node) {
        return { ...node, children: [...(node.children ?? [])] };
    },
    insertStaticContent() {
        return [];
    },
};

function patchProp(element, key, _previous, next) {
    element.props ??= {};
    element.props[key] = next;
}

export const { createApp } = createRenderer({
    ...nodeOps,
    patchProp,
});

export function createRoot() {
    return { type: 'root', props: {}, children: [], parent: null, text: '' };
}

export function textOf(node) {
    if (!node) {
        return '';
    }

    const own = node.type === 'text' || node.text ? String(node.text ?? '') : '';
    const children = (node.children ?? []).map((child) => textOf(child)).join('');

    return `${own}${children}`;
}

export function clickText(node, label) {
    const found = findButton(node, label);

    if (!found) {
        throw new Error(`Tombol ${label} tidak ada. Teks: ${textOf(node)}`);
    }

    const click = found.props.onClick ?? found.props.onclick;

    if (typeof click !== 'function') {
        throw new Error(`Tombol ${label} tidak punya click.`);
    }

    click();
}

function findButton(node, label) {
    if (!node) {
        return null;
    }

    if (node.type === 'button' && textOf(node).includes(label)) {
        return node;
    }

    for (const child of node.children ?? []) {
        const found = findButton(child, label);

        if (found) {
            return found;
        }
    }

    return null;
}
