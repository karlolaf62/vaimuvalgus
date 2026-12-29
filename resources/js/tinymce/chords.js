// TinyMCE plugin 'chords': akordid, transponeerimine, laulu osad, refrääni viide ja laulu teksti import.
// Kirjeldus: doc/planning/lyrics-editor.md punkt 3
//
// Tööriistariba nupud:  chord | transpose | songpart | chorusref | importsong
// Kiirklahv:            Ctrl+Shift+K (akordi lisamine)
// Topeltklikk akordil:  akordi muutmine või eemaldamine

import { chordSpanHtml, isValidChord, KEY_PATTERN, parseSongText } from '../chords-core.js';
import { musicXmlToChordPro } from '../musicxml.js';
import { registerTranspose } from './transpose.js';

const PARTS = [
    ['verse', 'Salm'],
    ['chorus', 'Refrään'],
    ['bridge', 'Vahemäng'],
    ['intro', 'Sissejuhatus'],
    ['outro', 'Lõpp'],
];

export function registerChordsPlugin(tinymce) {
    tinymce.PluginManager.add('chords', (editor) => {
        // Salvestatud sisu laadimisel: akord ja refrääni viide on redaktoris mittemuudetavad (nagu üks märk).
        // contenteditable eemaldab server salvestamisel (app/Support/HtmlCleaner.php).
        editor.on('PreInit', () => {
            const makeNonEditable = (nodes) => nodes.forEach((node) => node.attr('contenteditable', 'false'));
            editor.parser.addAttributeFilter('data-chord', makeNonEditable);
            editor.parser.addAttributeFilter('data-ref', makeNonEditable);
        });

        /* --- Akordid ------------------------------------------------------- */

        // Selles laulus juba kasutatud akordid (kiirvalikuks)
        const usedChords = () => {
            const chords = Array.from(editor.getBody().querySelectorAll('span.chord'))
                .map((span) => span.getAttribute('data-chord'))
                .filter(Boolean);

            return [...new Set(chords)].slice(0, 30);
        };

        const applyChord = (chord, existing) => {
            editor.undoManager.transact(() => {
                if (existing) {
                    existing.setAttribute('data-chord', chord);
                    existing.textContent = chord;
                } else {
                    editor.insertContent(chordSpanHtml(chord, true));
                }
            });
            editor.focus();
        };

        const openChordDialog = (existing = null) => {
            const used = usedChords();
            const items = [
                { type: 'input', name: 'chord', label: 'Akord (nt Am, F#m7, G/B, Bm7#3)' },
            ];

            if (used.length) {
                items.push({
                    type: 'label',
                    label: 'Selles laulus kasutatud',
                    items: [{
                        type: 'bar',
                        items: used.map((chord) => ({ type: 'button', name: 'use:' + chord, text: chord, buttonType: 'secondary' })),
                    }],
                });
            }

            const dialog = editor.windowManager.open({
                title: existing ? 'Muuda akordi' : 'Lisa akord',
                body: { type: 'panel', items },
                initialData: { chord: existing?.getAttribute('data-chord') ?? '' },
                buttons: [
                    ...(existing ? [{ type: 'custom', name: 'remove', text: 'Eemalda akord', align: 'start' }] : []),
                    { type: 'cancel', text: 'Tühista' },
                    { type: 'submit', text: existing ? 'Salvesta' : 'Lisa', buttonType: 'primary' },
                ],
                onAction: (api, details) => {
                    if (details.name === 'remove') {
                        editor.undoManager.transact(() => editor.dom.remove(existing));
                        api.close();
                    } else if (details.name.startsWith('use:')) {
                        applyChord(details.name.slice(4), existing);
                        api.close();
                    }
                },
                onSubmit: (api) => {
                    const chord = api.getData().chord.trim();

                    if (!isValidChord(chord)) {
                        // Eesti/saksa H → inglise B
                        const hint = /^H/.test(chord)
                            ? ` Kas mõtlesid „B${chord.slice(1)}”? Kasutame inglise noodinimesid (B = si).`
                            : '';
                        editor.windowManager.alert(`„${chord}” ei ole korrektne akord.${hint}`);

                        return;
                    }

                    applyChord(chord, existing);
                    api.close();
                },
            });

            dialog.focus('chord');
        };

        editor.ui.registry.addButton('chord', {
            text: 'Akord',
            tooltip: 'Lisa akord kursori kohale (Ctrl+Shift+K)',
            onAction: () => openChordDialog(),
        });

        editor.addShortcut('meta+shift+k', 'Lisa akord', () => openChordDialog());

        // Topeltklikk akordil avab muutmise
        editor.on('dblclick', (event) => {
            const span = event.target.closest?.('span.chord');

            if (span) {
                event.preventDefault();
                openChordDialog(span);
            }
        });

        registerTranspose(editor);

        /* --- Laulu osad ----------------------------------------------------- */

        // Märgib valitud read laulu osaks (või muudab/eemaldab olemasoleva osa)
        const setSongPart = (part) => {
            const blocks = editor.selection.getSelectedBlocks()
                .filter((block) => block.nodeName === 'P' && !block.classList.contains('song-ref'));

            if (!blocks.length) {
                return;
            }

            editor.undoManager.transact(() => {
                const sections = [...new Set(blocks.map((block) => block.closest('section.song-part')).filter(Boolean))];

                // Read on juba osa sees: muuda osa liiki või eemalda osa (read jäävad alles)
                if (sections.length) {
                    sections.forEach((section) => (part
                        ? section.setAttribute('data-part', part)
                        : editor.dom.remove(section, true)));

                    return;
                }

                if (!part) {
                    return;
                }

                // Uus osa valitud ridade ümber
                const section = editor.dom.create('section', { class: 'song-part', 'data-part': part });
                blocks[0].parentNode.insertBefore(section, blocks[0]);
                blocks.forEach((block) => section.appendChild(block));
            });

            editor.nodeChanged();
        };

        editor.ui.registry.addMenuButton('songpart', {
            text: 'Laulu osa',
            tooltip: 'Märgi valitud read salmiks, refrääniks vms',
            fetch: (callback) => callback([
                ...PARTS.map(([part, label]) => ({ type: 'menuitem', text: label, onAction: () => setSongPart(part) })),
                { type: 'separator' },
                { type: 'menuitem', text: 'Eemalda osa märgistus', onAction: () => setSongPart(null) },
            ]),
        });

        /* --- Refrääni viide ------------------------------------------------- */

        const insertChorusRef = () => {
            const body = editor.getBody();
            let anchor = editor.selection.getNode();

            // Viide lisatakse pärast kursori all olevat osa/rida (alati ülemisel tasemel, mitte osa sisse)
            while (anchor && anchor.parentNode !== body) {
                anchor = anchor.parentNode;
            }

            const ref = editor.dom.create('p', { class: 'song-ref', 'data-ref': 'chorus', contenteditable: 'false' });

            editor.undoManager.transact(() => {
                if (anchor && anchor !== body) {
                    editor.dom.insertAfter(ref, anchor);
                } else {
                    body.appendChild(ref);
                }

                // Tühi rida pärast viidet, et saaks edasi kirjutada
                if (!ref.nextElementSibling) {
                    editor.dom.insertAfter(editor.dom.create('p', {}, '<br>'), ref);
                }

                editor.selection.setCursorLocation(ref.nextElementSibling, 0);
            });

            editor.nodeChanged();
        };

        editor.ui.registry.addButton('chorusref', {
            text: '↳ Refr.',
            tooltip: 'Lisa refrääni viide (refrääni ei pea uuesti kirjutama)',
            onAction: insertChorusRef,
        });

        /* --- Import --------------------------------------------------------- */

        // Täidab laulu vormi väljad imporditud andmetega, kui need on tühjad
        const fillEmptyField = (id, value) => {
            const field = document.getElementById(id);

            if (field && value !== undefined && value !== '' && field.value.trim() === '') {
                field.value = value;
            }
        };

        // MusicXML faili valimine: teisendatud tekst pannakse dialoogi tekstivälja, et seda saaks enne importi parandada
        const pickMusicXml = (api) => {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.musicxml';

            input.addEventListener('change', async () => {
                try {
                    api.setData({ text: musicXmlToChordPro(await input.files[0].text()) });
                    api.focus('text');
                } catch (error) {
                    editor.windowManager.alert(error.message);
                }
            });

            input.click();
        };

        const openImportDialog = () => {
            editor.windowManager.open({
                title: 'Impordi laulu tekst',
                size: 'large',
                body: {
                    type: 'panel',
                    items: [
                        {
                            type: 'htmlpanel',
                            html: '<p>Kleebi laulu tekst. Toetatud vormingud: <b>ChordPro</b> (<code>[Am]sõna</code>, <code>{title: …}</code>, <code>{soc}</code>) '
                                + 'ja <b>akordid rea kohal</b>. Tühi rida alustab uut osa; read „Refr.”, „Salm 2”, „Bridge:” ja numbrid „1.” '
                                + 'tuvastatakse; üksik „Refr.” muutub refrääni viiteks.</p>'
                                + '<p>Või vali MuseScore Studiost eksporditud <b>.musicxml</b> fail: sõnad ja akordid ilmuvad tekstiväljale.</p>',
                        },
                        { type: 'button', name: 'musicxml', text: 'Vali MusicXML fail…', buttonType: 'secondary' },
                        { type: 'textarea', name: 'text', label: 'Tekst', maximized: true },
                        { type: 'checkbox', name: 'replace', label: 'Asenda kogu senine sisu' },
                    ],
                },
                initialData: { text: '', replace: editor.getContent().trim() === '' },
                buttons: [
                    { type: 'cancel', text: 'Tühista' },
                    { type: 'submit', text: 'Impordi', buttonType: 'primary' },
                ],
                onAction: (api, details) => {
                    if (details.name === 'musicxml') {
                        pickMusicXml(api);
                    }
                },
                onSubmit: (api) => {
                    const { text, replace } = api.getData();

                    if (text.trim() === '') {
                        api.close();

                        return;
                    }

                    const { html, meta } = parseSongText(text);

                    editor.undoManager.transact(() => {
                        if (replace) {
                            editor.setContent(html);
                        } else {
                            editor.insertContent(html);
                        }
                    });

                    fillEmptyField('title', meta.title);
                    fillEmptyField('music_author', meta.composer);
                    fillEmptyField('music_key', meta.key && KEY_PATTERN.test(meta.key) ? meta.key : undefined);
                    fillEmptyField('capo', meta.capo);

                    api.close();
                },
            });
        };

        editor.ui.registry.addButton('importsong', {
            text: 'Impordi',
            tooltip: 'Impordi tekst (ChordPro, akordid rea kohal või MusicXML fail)',
            onAction: openImportDialog,
        });

        return {
            getMetadata: () => ({ name: 'Akordid (vaimuvalgus.ee)', url: '' }),
        };
    });
}
