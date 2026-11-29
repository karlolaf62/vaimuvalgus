<?php

namespace Tests\Unit;

use App\Support\ChordRenderer;
use PHPUnit\Framework\TestCase;

class ChordRendererTest extends TestCase
{
    private function chord(string $chord): string
    {
        return '<span class="chord" data-chord="'.$chord.'">'.$chord.'</span>';
    }

    private function cw(string $chord, string $word): string
    {
        return '<span class="cw"><span class="c" data-chord="'.$chord.'">'.$chord.'</span>'.$word.'</span>';
    }

    public function test_chord_is_paired_with_following_word(): void
    {
        $html = ChordRenderer::render('<p>'.$this->chord('G').'Issand on mu '.$this->chord('D').'karjane</p>');

        $this->assertSame('<p>'.$this->cw('G', 'Issand').' on mu '.$this->cw('D', 'karjane').'</p>', $html);
    }

    public function test_chord_in_middle_of_word_is_kept_together(): void
    {
        $html = ChordRenderer::render('<p>Is'.$this->chord('Am').'sand</p>');

        $this->assertSame('<p><span class="w">Is'.$this->cw('Am', 'sand').'</span></p>', $html);
    }

    public function test_chord_without_word_gets_placeholder(): void
    {
        // Akord rea lõpus ja kaks akordi järjest
        $html = ChordRenderer::render('<p>Sõna '.$this->chord('C').'</p><p>'.$this->chord('G').$this->chord('D').'Aamen</p>');

        $this->assertSame(
            '<p>Sõna '.$this->cw('C', '&nbsp;').'</p><p>'.$this->cw('G', '&nbsp;').$this->cw('D', 'Aamen').'</p>',
            $html
        );
    }

    public function test_chord_before_space_does_not_take_next_word(): void
    {
        $html = ChordRenderer::render('<p>'.$this->chord('E').' sõna</p>');

        $this->assertSame('<p>'.$this->cw('E', '&nbsp;').' sõna</p>', $html);
    }

    public function test_umlauts_stay_intact(): void
    {
        $html = ChordRenderer::render('<p>'.$this->chord('C').'Õnnis öö</p>');

        $this->assertSame('<p>'.$this->cw('C', 'Õnnis').' öö</p>', $html);
    }

    public function test_chorus_reference_contains_copy_of_last_chorus(): void
    {
        $html = ChordRenderer::render(
            '<section class="song-part" data-part="chorus"><p>'.$this->chord('C').'Halleluuja</p></section>'
            .'<section class="song-part" data-part="verse"><p>Salm</p></section>'
            .'<p class="song-ref" data-ref="chorus"></p>'
        );

        $this->assertStringContainsString('<div class="song-ref"><p class="song-ref-label">Refr.</p>', $html);
        $this->assertStringContainsString(
            '<section class="song-part song-part-repeat" data-part="chorus"><p>'.$this->cw('C', 'Halleluuja').'</p></section></div>',
            $html
        );
    }

    public function test_reference_without_previous_chorus_has_only_label(): void
    {
        $html = ChordRenderer::render('<p class="song-ref" data-ref="chorus"></p>');

        $this->assertSame('<div class="song-ref"><p class="song-ref-label">Refr.</p></div>', $html);
    }

    public function test_empty_input(): void
    {
        $this->assertSame('', ChordRenderer::render(null));
        $this->assertSame('', ChordRenderer::render(''));
    }
}
