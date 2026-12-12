<?php

namespace Tests\Unit;

use App\Support\ChapterImport;
use Tests\TestCase;

class ChapterImportTest extends TestCase
{
    public function test_page_and_title_lines_are_parsed(): void
    {
        $result = ChapterImport::parse("87 | Kadunud poeg\n95 | Halastaja samaarlane\n");

        $this->assertSame([], $result['errors']);
        $this->assertSame([
            ['title' => 'Kadunud poeg', 'pdf_page' => 87],
            ['title' => 'Halastaja samaarlane', 'pdf_page' => 95],
        ], $result['chapters']);
    }

    public function test_title_only_lines(): void
    {
        $result = ChapterImport::parse("Ainult pealkiri\n\n| Advendiaja ootus\n");

        $this->assertSame([], $result['errors']);
        $this->assertSame([
            ['title' => 'Ainult pealkiri', 'pdf_page' => null],
            ['title' => 'Advendiaja ootus', 'pdf_page' => null],
        ], $result['chapters']);
    }

    public function test_title_may_contain_pipe_characters(): void
    {
        $result = ChapterImport::parse('1 | Pealkiri | koos püstkriipsuga');

        $this->assertSame('Pealkiri | koos püstkriipsuga', $result['chapters'][0]['title']);
    }

    public function test_errors_are_reported_with_line_numbers(): void
    {
        $result = ChapterImport::parse(
            "12x | Vale lehekülg\n"
            ."5 | \n"
            ."| Korras\n"
        );

        $this->assertSame([
            'Rida 1: lehekülg „12x” ei ole number.',
            'Rida 2: pealkiri puudub.',
        ], $result['errors']);
        $this->assertCount(1, $result['chapters']);
    }

    public function test_too_many_lines(): void
    {
        $result = ChapterImport::parse(str_repeat("Pealkiri\n", ChapterImport::MAX_LINES + 1));

        $this->assertSame([], $result['chapters']);
        $this->assertCount(1, $result['errors']);
    }
}
