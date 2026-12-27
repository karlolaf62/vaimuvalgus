// TinyMCE 8 redaktori käivitamine.
// TinyMCE ise laaditakse eraldi failist public/vendor/tinymce/tinymce.min.js (globaalne window.tinymce).
// Redaktor luuakse igale tekstiväljale, millel on atribuut data-editor="<seadistus>".

import { registerChordsPlugin } from './tinymce/chords.js';

// Akordide plugin registreeritakse enne redaktori loomist (TinyMCE ei laadi seda eraldi failist)
registerChordsPlugin(window.tinymce);

// Laulusõnade märgendite näitamine redaktoris (akord sildina rea sees, laulu osad äärejoonega)
const lyricsContentStyle = `
    body { font-family: system-ui, sans-serif; font-size: 16px; line-height: 1.6; }
    p { margin: 0; }
    section.song-part { border-left: 3px solid #adb5bd; padding-left: 10px; margin: 0 0 1em; }
    section.song-part[data-part="chorus"] { border-left-color: #0d6efd; }
    section.song-part[data-part="bridge"] { border-left-color: #6f42c1; }
    span.chord { background: #e7f1ff; color: #0a3d6e; border-radius: 3px; padding: 0 3px; margin: 0 1px;
        font-size: .8em; font-weight: 600; vertical-align: .15em; cursor: pointer; }
    span.chord:hover { background: #cfe2ff; }
    p.song-ref::before { content: "↳ Refr."; font-style: italic; color: #6c757d; }
`;

// Seadistused tekstiliikide kaupa
const presets = {
    // Dokumendi tekst: pealkirjad, loendid, lingid, tabelid
    document: {
        plugins: 'lists link autolink table code wordcount',
        toolbar: 'undo redo | blocks | bold italic | bullist numlist | blockquote link table hr | removeformat | code',
        block_formats: 'Lõik=p; Pealkiri 2=h2; Pealkiri 3=h3; Pealkiri 4=h4',
        height: 520,
    },

    // Peatüki (jutluse) täistekst: lihtne vormindus; lubatud märgendid nagu serveris (HtmlCleaner::chapter)
    chapter: {
        plugins: 'searchreplace code wordcount',
        toolbar: 'undo redo | blocks | bold italic blockquote | searchreplace | removeformat | code',
        block_formats: 'Lõik=p; Vahepealkiri=h3',
        valid_elements: 'p,br,h3,blockquote,strong/b,em/i',
        // Brauseri õigekirjakontroll aitab korrektuuril vigu leida
        browser_spellcheck: true,
        height: 700,
    },

    // Laulusõnad koos akordidega (plugin: resources/js/tinymce/chords.js, kirjeldus: lyrics-editor.md)
    lyrics: {
        plugins: 'code chords',
        toolbar: 'undo redo | chord songpart chorusref | importsong | transpose | bold italic | removeformat | code',
        height: 560,
        // Akordid, laulu osad ja refrääni viide peavad redaktoris alles jääma
        extended_valid_elements: 'section[class|data-part],span[class|data-chord|contenteditable],p[class|data-ref]',
        valid_children: '+body[section],+section[p]',
        content_style: lyricsContentStyle,
    },
};

document.querySelectorAll('textarea[data-editor]').forEach((textarea) => {
    const preset = presets[textarea.dataset.editor] ?? presets.document;

    window.tinymce.init({
        target: textarea,
        // Tasuta GPL-litsents, ise hostitud (võrguühendust litsentsi kontrolliks pole vaja)
        license_key: 'gpl',
        base_url: textarea.dataset.baseUrl,
        suffix: '.min',

        menubar: false,
        branding: false,
        promotion: false,
        statusbar: true,
        resize: true,

        // Lingid jäävad sellisena, nagu need sisestati (ei teisendata suhteliseks)
        convert_urls: false,
        // Täpitähed (õ, ä, ö, ü) salvestatakse tavaliste tähtedena, mitte HTML-olemitena
        entity_encoding: 'raw',
        // Kleebitud tekstist (Word jms) eemaldatakse värvid ja fondid; server puhastab HTML-i niikuinii
        invalid_styles: 'color background-color font-family font-size',

        ...preset,
    });
});
