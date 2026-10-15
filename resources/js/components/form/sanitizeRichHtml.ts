const ALLOWED = new Set([
    'P',
    'BR',
    'STRONG',
    'EM',
    'U',
    'S',
    'CODE',
    'H2',
    'H3',
    'UL',
    'OL',
    'LI',
    'BLOCKQUOTE',
    'A',
]);

function safeHref(value: string): string | null {
    const href = value.trim();

    if (/^(https?:|mailto:)/i.test(href) && !/^javascript\s*:/i.test(href)) {
        return href;
    }

    return null;
}

function clean(node: Node): void {
    const children = [...node.childNodes];

    children.forEach((child) => {
        if (child.nodeType === Node.TEXT_NODE) {
            return;
        }

        if (child.nodeType !== Node.ELEMENT_NODE) {
            child.remove();

            return;
        }

        const element = child as HTMLElement;

        if (!ALLOWED.has(element.tagName)) {
            const moved = [...element.childNodes];

            moved.forEach((nested) => node.insertBefore(nested, element));
            element.remove();
            moved.forEach((nested) => clean(node));

            return;
        }

            const href = element.getAttribute('href');
            const align = element.style.textAlign;

            [...element.attributes].forEach((attribute) => {
                element.removeAttribute(attribute.name);
            });

            if (element.tagName === 'A') {
                const safe = href ? safeHref(href) : null;

                if (safe) {
                    element.setAttribute('href', safe);
                }
            }

            if (
                ['P', 'H2', 'H3'].includes(element.tagName) &&
                ['left', 'center', 'right'].includes(align)
            ) {
                element.style.textAlign = align;
            }

        clean(element);
    });
}

export function sanitizeRichHtml(html: string): string {
    if (html === '' || typeof DOMParser === 'undefined') {
        return '';
    }

    const doc = new DOMParser().parseFromString(html, 'text/html');

    clean(doc.body);

    return doc.body.innerHTML;
}
