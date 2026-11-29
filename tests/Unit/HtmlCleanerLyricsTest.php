<?php

namespace Tests\Unit;

use App\Support\Chord;
use App\Support\HtmlCleaner;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class HtmlCleanerLyricsTest extends TestCase
{
    public function test_valid_lyrics_markup_is_kept(): void
    {
        $html = '<section class="song-part" data-part="chorus"><p><span class="chord" data-chord="D/F#">D/F#</span>Issand on mu <strong>karjane</strong></p></section>'
            .'<p class="song-ref" data-ref="chorus"></p>';

        $clean = HtmlCleaner::lyrics($html);

        $this->assertStringContainsString('<section class="song-part" data-part="chorus">', $clean);
        $this->assertStringContainsString('<span class="chord" data-chord="D/F#">D/F#</span>', $clean);
        $this->assertStringContainsString('<strong>karjane</strong>', $clean);
        $this->assertStringContainsString('<p class="song-ref" data-ref="chorus"></p>', $clean);
    }

    public function test_dangerous_and_unknown_markup_is_removed(): void
    {
        $clean = HtmlCleaner::lyrics('<p onclick="x()" style="color:red">Rida<script>alert(1)</script></p><div><a href="https://x.ee">link</a></div>');

        $this->assertStringNotContainsString('script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('style', $clean);
        $this->assertStringNotContainsString('<a', $clean);
        $this->assertStringContainsString('<p>Rida</p>', $clean);
    }

    public function test_invalid_chord_is_removed_and_text_is_kept(): void
    {
        $clean = HtmlCleaner::lyrics('<p><span class="chord" data-chord="H7">H7</span>Sõna <span class="chord" data-chord="Am B">x</span>teine</p>');

        $this->assertSame('<p>Sõna teine</p>', $clean);
    }

    public function test_chord_text_is_replaced_with_chord_name(): void
    {
        $clean = HtmlCleaner::lyrics('<p><span class="chord" data-chord="Em">midagi muud</span>Sõna</p>');

        $this->assertSame('<p><span class="chord" data-chord="Em">Em</span>Sõna</p>', $clean);
    }

    public function test_plain_span_is_unwrapped(): void
    {
        $clean = HtmlCleaner::lyrics('<p><span>Kleebitud</span> tekst</p>');

        $this->assertSame('<p>Kleebitud tekst</p>', $clean);
    }

    public function test_unknown_song_part_becomes_verse_and_reference_is_emptied(): void
    {
        $clean = HtmlCleaner::lyrics('<section data-part="evil"><p class="other">Rida</p></section><p class="song-ref" data-ref="x">sisu</p>');

        $this->assertSame(
            '<section data-part="verse" class="song-part"><p>Rida</p></section><p class="song-ref" data-ref="chorus"></p>',
            $clean
        );
    }

    #[DataProvider('chords')]
    public function test_chord_syntax(string $chord, bool $valid): void
    {
        $this->assertSame($valid, Chord::isValid($chord), $chord);
    }

    public static function chords(): array
    {
        return [
            ['A', true], ['Bm7#3', true], ['F#m', true], ['Bbmaj7', true], ['Csus4', true],
            ['Dadd9', true], ['C/E', true], ['G/F#', true], ['E7(b9)', true], ['C°', true], ['Cø7', true],
            ['H', false], ['H7', false], ['Am B', false], ['x7', false], ['', false], ['C/H', false],
            // HTML-i erimärgid ei tohi akordi sisse sattuda
            ['A"><b', false], ["A'x", false], ['A<b>', false], ['A&amp;', false],
        ];
    }
}
