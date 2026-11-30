<?php

namespace Tests\Unit;

use App\Support\ChapterImport;
use Tests\TestCase;

// Laraveli TestCase, sest kuupäevade parsimine kasutab Carbonit ja abifunktsioone
class ChapterImportTest extends TestCase
{
    public function test_full_lines_are_parsed(): void
    {
        $result = ChapterImport::parse(
            "87 | Kadunud poeg | Lk 15:11–32 | 16.03.2025 | Jutlus armust.\n"
            ."95 | Halastaja samaarlane | Lk 10:25–37\n"
        );

        $this->assertSame([], $result['errors']);
        $this->assertSame([
            [
                'title' => 'Kadunud poeg',
                'bible_passage' => 'Lk 15:11–32',
                'date' => '2025-03-16',
                'description' => 'Jutlus armust.',
                'pdf_page' => 87,
            ],
            [
                'title' => 'Halastaja samaarlane',
                'bible_passage' => 'Lk 10:25–37',
                'date' => null,
                'description' => null,
                'pdf_page' => 95,
            ],
        ], $result['chapters']);
    }

    public function test_title_only_and_empty_fields(): void
    {
        $result = ChapterImport::parse("Ainult pealkiri\n\n| Advendiaja ootus | Js 40:1–11\n");

        $this->assertSame([], $result['errors']);
        $this->assertCount(2, $result['chapters']);
        $this->assertSame('Ainult pealkiri', $result['chapters'][0]['title']);
        $this->assertNull($result['chapters'][0]['pdf_page']);
        $this->assertSame('Js 40:1–11', $result['chapters'][1]['bible_passage']);
    }

    public function test_description_may_contain_pipe_characters(): void
    {
        $result = ChapterImport::parse('1 | Pealkiri | | | Kirjeldus | koos püstkriipsuga');

        $this->assertSame('Kirjeldus | koos püstkriipsuga', $result['chapters'][0]['description']);
    }

    public function test_dates_in_both_formats_and_single_digits(): void
    {
        $result = ChapterImport::parse("| A | | 6.3.2025\n| B | | 2025-12-24");

        $this->assertSame(['2025-03-06', '2025-12-24'], array_column($result['chapters'], 'date'));
    }

    public function test_errors_are_reported_with_line_numbers(): void
    {
        $result = ChapterImport::parse(
            "12x | Vale lehekülg\n"
            ."5 |  | Lk 1\n"
            ."| Vale kuupäev | | 31.02.2025\n"
            ."| Korras\n"
        );

        $this->assertSame([
            'Rida 1: lehekülg „12x” ei ole number.',
            'Rida 2: pealkiri puudub.',
            'Rida 3: kuupäev „31.02.2025” ei ole kujul pp.kk.aaaa.',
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
