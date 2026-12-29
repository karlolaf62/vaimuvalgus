// Kolmandate osapoolte failide kopeerimine node_modules kaustast public/vendor kausta.
// Neid faile ei kompileerita Vite'iga kokku, vaid laaditakse lehel eraldi.
// Käivitatakse käsuga: yarn vendor (ja automaatselt yarn build / yarn dev alguses)

import { cpSync, existsSync, mkdirSync, rmSync } from 'node:fs';
import { dirname, resolve } from 'node:path';

const root = resolve(import.meta.dirname, '..');

// Pakettide kaupa: millised failid/kaustad kuhu kopeerida
// [allikas node_modules sees, sihtkoht public/vendor sees]
const packages = {
    bootstrap: [
        ['bootstrap/dist/css/bootstrap.min.css', 'bootstrap/css/bootstrap.min.css'],
        ['bootstrap/dist/css/bootstrap.min.css.map', 'bootstrap/css/bootstrap.min.css.map'],
        // Bundle sisaldab ka Popperit (dropdown, tooltip)
        ['bootstrap/dist/js/bootstrap.bundle.min.js', 'bootstrap/js/bootstrap.bundle.min.js'],
        ['bootstrap/dist/js/bootstrap.bundle.min.js.map', 'bootstrap/js/bootstrap.bundle.min.js.map'],
    ],
    // Ikoonide font (stiilifail viitab kaustale fonts/ enda kõrval)
    'bootstrap-icons': [
        ['bootstrap-icons/font/bootstrap-icons.min.css', 'bootstrap-icons/bootstrap-icons.min.css'],
        ['bootstrap-icons/font/fonts', 'bootstrap-icons/fonts'],
    ],
    // TinyMCE vajab kogu kausta (teemad, skin'id, ikoonid, pluginad)
    tinymce: [['tinymce', 'tinymce']],
};

let copied = 0;

for (const [name, items] of Object.entries(packages)) {
    // Vana versioon kustutatakse, et ei jääks alles aegunud faile
    rmSync(resolve(root, 'public/vendor', name), { recursive: true, force: true });

    for (const [from, to] of items) {
        const source = resolve(root, 'node_modules', from);
        const target = resolve(root, 'public/vendor', to);

        if (!existsSync(source)) {
            console.error(`Puudub: node_modules/${from} (käivita: yarn install)`);
            process.exit(1);
        }

        mkdirSync(dirname(target), { recursive: true });
        cpSync(source, target, { recursive: true });
        copied++;
    }
}

console.log(`public/vendor: kopeeritud ${copied} faili/kausta.`);
