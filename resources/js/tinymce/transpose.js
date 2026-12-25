// Laulu transponeerimine redaktoris (nupp 'transpose'), kutsub välja plugin 'chords'.
// Muudab kõik laulu akordid ja vormi välja "Helistik"; salvestatakse koos vormiga.
// Kirjeldus: doc/planning/lyrics-editor.md punkt 3.7

import {
    addInterval, INTERVALS, parseKey, shiftToSignature, SIGNATURES, signatureLabel, transposeChord, transposeKey,
} from '../transpose.js';

export function registerTranspose(editor) {
    const keyField = document.getElementById('music_key');
    const songKey = () => keyField?.value.trim() ?? '';

    const transposeKeyField = (shift) => {
        if (parseKey(songKey())) {
            keyField.value = transposeKey(songKey(), shift);
        }
    };

    /* --- Tagasivõtmine: Ctrl+Z / Ctrl+Y muudab koos akordidega ka helistiku välja --- */

    // Iga tagasivõtmise tase mäletab, kui palju oli laul selleks hetkeks transponeeritud
    let totalShift = 0;

    editor.on('BeforeAddUndo', (event) => {
        event.level.transposeShift = totalShift;
    });

    editor.on('Undo Redo', (event) => {
        const levelShift = event.level.transposeShift ?? 0;

        if (levelShift !== totalShift) {
            transposeKeyField(levelShift - totalShift);
            totalShift = levelShift;
        }
    });

    /* --- Dialoog --------------------------------------------------------- */

    const transposeSong = (shift) => {
        const chords = editor.getBody().querySelectorAll('span.chord[data-chord]');

        if (!shift || !chords.length) {
            return;
        }

        const oldKey = songKey();

        editor.undoManager.transact(() => {
            chords.forEach((span) => {
                const chord = transposeChord(span.getAttribute('data-chord'), shift);
                span.setAttribute('data-chord', chord);
                span.textContent = chord;
            });
            totalShift += shift;
        });

        transposeKeyField(shift);

        editor.notificationManager.open({
            text: (parseKey(oldKey) ? `Transponeeritud: ${oldKey} → ${songKey()}.` : 'Akordid on transponeeritud.')
                + ' Muudatus jõuab saidile pärast salvestamist.',
            type: 'success',
            timeout: 5000,
        });
    };

    const openTransposeDialog = () => {
        if (!editor.getBody().querySelector('span.chord[data-chord]')) {
            editor.windowManager.alert('Laulus ei ole akorde, mida transponeerida.');

            return;
        }

        const current = parseKey(songKey());
        let mode = current ? 'key' : 'interval';

        const keyTab = {
            name: 'key',
            title: 'Helistikku',
            items: [{
                type: 'listbox',
                name: 'signature',
                label: `Uus helistik (praegu ${songKey()})`,
                items: SIGNATURES.map((signature) => ({ text: signatureLabel(signature), value: String(signature) })),
            }],
        };

        const intervalTab = {
            name: 'interval',
            title: 'Intervalli võrra',
            items: [
                // Sihthelistikku ei saa valida, kui praegune pole teada
                ...(current ? [] : [{
                    type: 'htmlpanel',
                    html: '<p>Helistiku järgi transponeerimiseks täida enne vormil väli „Helistik” (nt G, Em).</p>',
                }]),
                {
                    type: 'listbox',
                    name: 'direction',
                    label: 'Suund',
                    items: [{ text: 'Üles', value: 'up' }, { text: 'Alla', value: 'down' }],
                },
                {
                    type: 'listbox',
                    name: 'interval',
                    label: 'Intervall',
                    items: INTERVALS.map(([interval, name, semitones]) => ({
                        text: `${name} (${semitones} ${semitones === 1 ? 'pooltoon' : 'pooltooni'})`,
                        value: String(interval),
                    })),
                },
            ],
        };

        editor.windowManager.open({
            title: 'Transponeeri laul',
            body: { type: 'tabpanel', tabs: current ? [keyTab, intervalTab] : [intervalTab] },
            initialData: {
                ...(current ? { signature: String(current.signature) } : {}),
                direction: 'up',
                interval: String(INTERVALS[0][0]),
            },
            buttons: [
                { type: 'cancel', text: 'Tühista' },
                { type: 'submit', text: 'Transponeeri', buttonType: 'primary' },
            ],
            onTabChange: (api, details) => {
                mode = details.newTabName;
            },
            onSubmit: (api) => {
                const data = api.getData();
                api.close();

                transposeSong(mode === 'key'
                    ? shiftToSignature(songKey(), Number(data.signature))
                    : addInterval(songKey(), 0, Number(data.interval), data.direction === 'down'));
                editor.focus();
            },
        });
    };

    editor.ui.registry.addButton('transpose', {
        text: 'Transponeeri',
        tooltip: 'Transponeeri kogu laul teise helistikku (muudab ka välja „Helistik”)',
        onAction: openTransposeDialog,
    });
}
