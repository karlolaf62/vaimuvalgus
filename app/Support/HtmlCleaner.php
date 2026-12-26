<?php

namespace App\Support;

use Dom\HTMLDocument;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerAction;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

// Rich-text redaktorist (TinyMCE) tuleva HTML-i puhastamine enne salvestamist.
// Lubatud on ainult loetletud märgendid ja atribuudid, kõik muu (skriptid, stiilid, sündmused) eemaldatakse.
class HtmlCleaner
{
    // Laulu osade lubatud liigid (section[data-part])
    public const SONG_PARTS = ['verse', 'chorus', 'bridge', 'intro', 'outro'];

    private static ?HtmlSanitizer $documentSanitizer = null;

    private static ?HtmlSanitizer $lyricsSanitizer = null;

    private static ?HtmlSanitizer $chapterSanitizer = null;

    // Dokumendi teksti puhastamine
    public static function document(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        return trim(static::documentSanitizer()->sanitize($html));
    }

    // Laulusõnade puhastamine (vorming: doc/planning/lyrics-editor.md punkt 1)
    public static function lyrics(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        return static::normalizeLyrics(static::lyricsSanitizer()->sanitize($html));
    }

    // Peatüki (jutluse) täisteksti puhastamine: ainult lihtsad märgendid ilma atribuutideta (vt ChapterText)
    public static function chapter(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        // Sanitizer kirjutab jutumärgid jms olemitena; DOM-i kaudu saab tagasi tavalise teksti
        $document = HTMLDocument::createFromString(
            '<!DOCTYPE html><html><body>'.static::chapterSanitizer()->sanitize($html).'</body></html>',
            LIBXML_NOERROR,
            'UTF-8'
        );

        return trim(str_replace(['&nbsp;', "\u{a0}"], ' ', $document->body->innerHTML));
    }

    private static function documentSanitizer(): HtmlSanitizer
    {
        if (static::$documentSanitizer) {
            return static::$documentSanitizer;
        }

        $config = (new HtmlSanitizerConfig)
            // Tekstiplokid
            ->allowElement('p')
            ->allowElement('br')
            ->allowElement('h2')
            ->allowElement('h3')
            ->allowElement('h4')
            ->allowElement('blockquote')
            ->allowElement('hr')
            // Vormindus
            ->allowElement('strong')
            ->allowElement('em')
            ->allowElement('sub')
            ->allowElement('sup')
            // Loendid
            ->allowElement('ul')
            ->allowElement('ol')
            ->allowElement('li')
            // Lingid (välislinkidele lisatakse alati rel="noopener noreferrer")
            ->allowElement('a', ['href', 'title', 'target'])
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowRelativeLinks()
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            // Tabelid
            ->allowElement('table')
            ->allowElement('caption')
            ->allowElement('thead')
            ->allowElement('tbody')
            ->allowElement('tfoot')
            ->allowElement('tr')
            ->allowElement('th', ['colspan', 'rowspan', 'scope'])
            ->allowElement('td', ['colspan', 'rowspan'])
            // Vaikimisi piirang on 20 000 baiti, pikad dokumendid lõigataks muidu ära
            ->withMaxInputLength(5_000_000);

        return static::$documentSanitizer = new HtmlSanitizer($config);
    }

    private static function lyricsSanitizer(): HtmlSanitizer
    {
        if (static::$lyricsSanitizer) {
            return static::$lyricsSanitizer;
        }

        $config = (new HtmlSanitizerConfig)
            ->allowElement('section', ['class', 'data-part'])
            ->allowElement('p', ['class', 'data-ref'])
            ->allowElement('span', ['class', 'data-chord'])
            ->allowElement('br')
            ->allowElement('strong')
            ->allowElement('em')
            ->withMaxInputLength(1_000_000);

        return static::$lyricsSanitizer = new HtmlSanitizer($config);
    }

    private static function chapterSanitizer(): HtmlSanitizer
    {
        if (static::$chapterSanitizer) {
            return static::$chapterSanitizer;
        }

        $config = (new HtmlSanitizerConfig)
            // Muude märgendite (nt kleebitud div, span) puhul jääb tekst alles, kaob ainult märgend
            ->defaultAction(HtmlSanitizerAction::Block)
            ->dropElement('script')
            ->dropElement('style')
            ->allowElement('p')
            ->allowElement('br')
            ->allowElement('h3')
            ->allowElement('blockquote')
            ->allowElement('strong')
            ->allowElement('em')
            ->withMaxInputLength(5_000_000);

        return static::$chapterSanitizer = new HtmlSanitizer($config);
    }

    /**
     * Teine samm pärast sanitizer'it: kontrollib atribuutide väärtusi.
     * - section: ainult lubatud osa liik (muidu 'verse')
     * - span: kehtiv akord jääb (class="chord"), vigane akord eemaldatakse, tavaline span asendatakse oma sisuga
     * - p: refrääni viide tühjendatakse, teistelt lõikudelt eemaldatakse class/data-ref
     */
    private static function normalizeLyrics(string $html): string
    {
        $document = HTMLDocument::createFromString(
            '<!DOCTYPE html><html><body>'.$html.'</body></html>',
            LIBXML_NOERROR,
            'UTF-8'
        );
        $body = $document->body;

        foreach ($body->querySelectorAll('section') as $section) {
            $part = $section->getAttribute('data-part') ?? '';
            $section->setAttribute('class', 'song-part');
            $section->setAttribute('data-part', in_array($part, self::SONG_PARTS, true) ? $part : 'verse');
        }

        foreach ($body->querySelectorAll('span') as $span) {
            $chord = trim($span->getAttribute('data-chord') ?? '');
            $isChord = $chord !== '' || str_contains(' '.($span->getAttribute('class') ?? '').' ', ' chord ');

            if (! $isChord) {
                // Tavaline span (nt kleebitud tekstist): sisu jääb, märgend kaob
                $span->replaceWith(...iterator_to_array($span->childNodes));

                continue;
            }

            if (! Chord::isValid($chord)) {
                $span->remove();

                continue;
            }

            // Akordi märgendi sisu on alati akordi nimi
            $span->textContent = $chord;
            $span->setAttribute('class', 'chord');
            $span->setAttribute('data-chord', $chord);
        }

        foreach ($body->querySelectorAll('p') as $paragraph) {
            $isReference = $paragraph->hasAttribute('data-ref')
                || str_contains(' '.($paragraph->getAttribute('class') ?? '').' ', ' song-ref ');

            if ($isReference) {
                $paragraph->textContent = '';
                $paragraph->setAttribute('class', 'song-ref');
                $paragraph->setAttribute('data-ref', 'chorus');
            } else {
                $paragraph->removeAttribute('class');
                $paragraph->removeAttribute('data-ref');
            }
        }

        return trim($body->innerHTML);
    }
}
