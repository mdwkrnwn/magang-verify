import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import vm from 'node:vm';

class FakeElement {
    constructor() {
        this.dataset = {};
        this.listeners = {};
        this.children = [];
        this.classList = {
            toggle: () => {},
        };
        this.value = '';
        this.textContent = '';
        this.parentElement = null;
    }

    addEventListener(type, callback) {
        this.listeners[type] = callback;
    }

    dispatch(type, event = {}) {
        event.preventDefault ??= () => { event.defaultPrevented = true; };
        this.listeners[type]?.(event);
        return event;
    }

    querySelector(selector) {
        return this.selectors?.[selector] ?? null;
    }

    querySelectorAll(selector) {
        if (selector === '[data-chip-remove]') {
            return this.children.flatMap((chip) =>
                chip.removeButton ? [chip.removeButton] : []
            );
        }
        return [];
    }

    append(...elements) {
        for (const element of elements) {
            element.parentElement = this;
            this.children.push(element);
        }
    }

    replaceChildren(...elements) {
        this.children = [];
        this.append(...elements);
    }

    setAttribute() {}

    focus() {}
}

class FakeDocument {
    constructor(editor) {
        this.editor = editor;
    }

    querySelectorAll(selector) {
        return selector === '[data-document-chip-editor]' ? [this.editor] : [];
    }

    createElement() {
        const element = new FakeElement();
        Object.defineProperty(element, 'textContent', {
            get() {
                return this._textContent ?? '';
            },
            set(value) {
                this._textContent = String(value);
                if (this.dataset.chipRemove !== undefined) {
                    this.type = 'button';
                }
            },
        });
        return element;
    }
}

const editor = new FakeElement();
editor.dataset.limit = '150';
const list = new FakeElement();
const hidden = new FakeElement();
const input = new FakeElement();
const addButton = new FakeElement();
const feedback = new FakeElement();
editor.selectors = {
    '[data-chip-list]': list,
    '[data-chip-value]': hidden,
    '[data-chip-entry]': input,
    '[data-chip-add]': addButton,
    '[data-chip-feedback]': feedback,
};

const source = await readFile(
    new URL('../components/dashboard/shared/FormasiDokumenInputs.php', import.meta.url),
    'utf8'
);
const [, script] = source.match(/<script>\s*([\s\S]*?)\s*<\/script>/) ?? [];
assert.ok(script, 'chip component script should exist');
vm.runInNewContext(script, { document: new FakeDocument(editor) });

const submitEvent = input.dispatch('keydown', {
    key: 'Enter',
    defaultPrevented: false,
});
assert.equal(submitEvent.defaultPrevented, true, 'Enter should not submit the form');
assert.equal(feedback.textContent, 'Masukkan nama dokumen terlebih dahulu.', 'empty names should show feedback');

input.value = 'KTP';
addButton.dispatch('click');
assert.equal(hidden.value, 'KTP', 'the add button should append a tag');
assert.equal(list.children.length, 1, 'one chip should render');
assert.equal(list.children[0].children[1].type, 'button', 'remove action must not submit the form');

input.value = 'ktp';
input.dispatch('keydown', { key: 'Enter' });
assert.equal(hidden.value, 'KTP', 'case-insensitive duplicates should not be added');
assert.equal(feedback.textContent, 'Nama dokumen tersebut sudah ada.', 'duplicates should show feedback');

const pasteEvent = input.dispatch('paste', {
    clipboardData: { getData: () => 'KHS\nSurat rekomendasi\nKTP' },
    defaultPrevented: false,
});
assert.equal(pasteEvent.defaultPrevented, true, 'multiline paste should be handled by the component');
assert.equal(hidden.value, 'KTP\nKHS\nSurat rekomendasi', 'paste should append unique lines in order');

list.children[1].children[1].dispatch('click');
assert.equal(hidden.value, 'KTP\nSurat rekomendasi', 'remove should update the submitted value');

console.log('Document chips add/remove, paste, empty, duplicate, and submit behavior passed.');
