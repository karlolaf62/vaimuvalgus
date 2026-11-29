<?php

namespace App\Support;

use Dom\Element;
use Dom\HTMLDocument;
use Dom\Text;

// Laulusõnade HTML-i teisendamine avaliku lehe jaoks (kirjeldus: doc/planning/lyrics-editor.md punkt 4).
//
// Salvestatud kuju:  <p><span class="chord" data-chord="G">G</span>Issand on mu karjane</p>
// Kuvatav kuju:      <p><span class="cw"><span class="c" data-chord="G">G</span>Issand</span> on mu karjane</p>
//
// .cw on inline-block: akord on alati oma sõna kohal ja kõrvuti olevad akordid ei kattu.
class ChordRenderer
{
    public static function render(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $document = HTMLDocument::createFromString(
            '<!DOCTYPE html><html><body>'.$html.'</body></html>',
            LIBXML_NOERROR,
            'UTF-8'
        );
        $body = $document->body;

        // Refräänide viited enne akordide töötlemist, et koopia saaks samuti akordid
        static::expandChorusReferences($document, $body);

        foreach ($body->querySelectorAll('span.chord') as $span) {
            static::renderChord($document, $span);
        }

        return trim($body->innerHTML);
    }

    /**
     * Akordi märgend → .cw (akord + järgnev sõna). Akord sõna keskel (Is[Am]sand) mähitakse
     * koos sõna algusega .w sisse, et rida ei murduks sõna keskelt.
     */
    private static function renderChord(HTMLDocument $document, Element $span): void
    {
        $chord = $span->getAttribute('data-chord') ?? '';

        $label = $document->createElement('span');
        $label->setAttribute('class', 'c');
        $label->setAttribute('data-chord', $chord);
        $label->textContent = $chord;

        $wrapper = $document->createElement('span');
        $wrapper->setAttribute('class', 'cw');
        $wrapper->append($label);

        // Järgneva teksti algus kuni tühikuni on akordi "sõna"
        $next = $span->nextSibling;
        $word = '';

        if ($next instanceof Text) {
            preg_match('/^\S*/u', $next->data, $match);
            $word = $match[0];
            $next->data = mb_substr($next->data, mb_strlen($word));
        }

        // Akord ilma sõnata (tühiku ees, rea lõpus, vahemäng): tühik hoiab koha
        $wrapper->append($word !== '' ? $word : "\u{00A0}");

        // Akord sõna keskel: sõna algus + .cw ühte murdmatusse plokki
        $previous = $span->previousSibling;

        if ($word !== '' && $previous instanceof Text && preg_match('/\S+$/u', $previous->data, $match)) {
            $previous->data = mb_substr($previous->data, 0, mb_strlen($previous->data) - mb_strlen($match[0]));

            $whole = $document->createElement('span');
            $whole->setAttribute('class', 'w');
            $whole->append($match[0], $wrapper);
            $span->replaceWith($whole);

            return;
        }

        $span->replaceWith($wrapper);
    }

    /**
     * Refrääni viide → silt "Refr." + peidetud koopia viimasest eelnevast refräänist.
     * Avalikul lehel saab lülitiga valida, kumba näidata.
     */
    private static function expandChorusReferences(HTMLDocument $document, Element $body): void
    {
        $lastChorus = null;

        // Ainult ülemise taseme elemendid (childNodes sisaldab ka tekstisõlmi; massiiv, sest asendame elemente)
        $elements = array_filter(iterator_to_array($body->childNodes), fn ($node) => $node instanceof Element);

        foreach ($elements as $element) {
            if ($element->tagName === 'SECTION' && $element->getAttribute('data-part') === 'chorus') {
                $lastChorus = $element;

                continue;
            }

            if ($element->tagName !== 'P' || ! $element->hasAttribute('data-ref')) {
                continue;
            }

            $reference = $document->createElement('div');
            $reference->setAttribute('class', 'song-ref');

            $label = $document->createElement('p');
            $label->setAttribute('class', 'song-ref-label');
            $label->textContent = 'Refr.';
            $reference->append($label);

            if ($lastChorus) {
                $copy = $lastChorus->cloneNode(true);
                $copy->setAttribute('class', 'song-part song-part-repeat');
                $reference->append($copy);
            }

            $element->replaceWith($reference);
        }
    }
}
