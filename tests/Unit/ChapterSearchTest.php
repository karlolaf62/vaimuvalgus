<?php

namespace Tests\Unit;

use App\Models\Chapter;
use App\Support\ChapterSearch;
use Tests\TestCase;

class ChapterSearchTest extends TestCase
{
    public function test_words_are_lowercase_unique_and_without_punctuation(): void
    {
        $this->assertSame(['õnn', 'öö', '15'], ChapterSearch::words(' "Õnn", ÖÖ! 15% õnn _'));
        $this->assertSame([], ChapterSearch::words('%_ ...'));
        $this->assertCount(8, ChapterSearch::words('a b c d e f g h i j'));
    }

    public function test_plain_text_leaves_out_page_numbers_and_uncertain_marks(): void
    {
        $html = '<p>Üks <span class="page-mark" title="Lehekülg 12">12</span> kaks'
            .'<span class="unsure" title="Ebakindel sõna">[?]</span></p><p>A &amp; B</p>';

        $this->assertSame('Üks kaks A & B', ChapterSearch::plainText($html));
    }

    public function test_snippet_is_cut_at_word_boundaries_around_the_match(): void
    {
        $chapter = (new Chapter)->forceFill([
            'body' => '<p>'.str_repeat('täide ', 100).'otsitav '.str_repeat('sõna ', 100).'</p>',
            'search_text' => '',
        ]);

        $snippet = (string) ChapterSearch::snippet($chapter, ['otsitav']);

        $this->assertStringStartsWith('… täide ', $snippet);
        $this->assertStringContainsString('<mark>otsitav</mark>', $snippet);
        $this->assertStringEndsWith(' sõna …', $snippet);
        $this->assertNull(ChapterSearch::snippet($chapter, ['puudub']));
    }
}
