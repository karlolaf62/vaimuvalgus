<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Throwable;

// Peatükkide hulgilisamine kleebitud tekstist.
//
// Üks peatükk real, väljad eraldatud püstkriipsuga:
//   lehekülg | pealkiri | kirjakoht | kuupäev | kirjeldus
//
// Kohustuslik on ainult pealkiri; tühjad väljad võib vahele jätta:
//   87 | Kadunud poeg | Lk 15:11–32 | 16.03.2025 | Jutlus armust ja meeleparandusest.
//   | Advendiaja ootus | Js 40:1–11
//   Ainult pealkiri (ilma püstkriipsudeta)
class ChapterImport
{
    public const MAX_LINES = 200;

    /**
     * @return array{chapters: list<array<string, mixed>>, errors: list<string>}
     */
    public static function parse(string $text): array
    {
        $chapters = [];
        $errors = [];
        $lines = preg_split('/\R/u', $text);

        if (count(array_filter($lines, fn ($line) => trim($line) !== '')) > self::MAX_LINES) {
            return ['chapters' => [], 'errors' => ['Korraga saab lisada kuni '.self::MAX_LINES.' peatükki.']];
        }

        foreach ($lines as $index => $line) {
            $lineNumber = $index + 1;

            if (trim($line) === '') {
                continue;
            }

            // Ilma püstkriipsuta rida = ainult pealkiri
            $fields = str_contains($line, '|')
                ? array_map('trim', explode('|', $line, 5))
                : ['', trim($line)];

            [$page, $title, $passage, $date, $description] = array_pad($fields, 5, '');

            if ($title === '') {
                $errors[] = "Rida {$lineNumber}: pealkiri puudub.";

                continue;
            }

            if (mb_strlen($title) > 255 || mb_strlen($passage) > 255) {
                $errors[] = "Rida {$lineNumber}: pealkiri või kirjakoht on liiga pikk (max 255 märki).";

                continue;
            }

            if (mb_strlen($description) > 2000) {
                $errors[] = "Rida {$lineNumber}: kirjeldus on liiga pikk (max 2000 märki).";

                continue;
            }

            if ($page !== '' && (! ctype_digit($page) || (int) $page < 1 || (int) $page > 100000)) {
                $errors[] = "Rida {$lineNumber}: lehekülg „{$page}” ei ole number.";

                continue;
            }

            $parsedDate = null;

            if ($date !== '') {
                $parsedDate = static::parseDate($date);

                if (! $parsedDate) {
                    $errors[] = "Rida {$lineNumber}: kuupäev „{$date}” ei ole kujul pp.kk.aaaa.";

                    continue;
                }
            }

            $chapters[] = [
                'title' => $title,
                'bible_passage' => $passage !== '' ? $passage : null,
                'date' => $parsedDate,
                'description' => $description !== '' ? $description : null,
                'pdf_page' => $page !== '' ? (int) $page : null,
            ];
        }

        return ['chapters' => $chapters, 'errors' => $errors];
    }

    // Kuupäev kujul 16.03.2025 või 2025-03-16
    private static function parseDate(string $value): ?string
    {
        foreach (['!d.m.Y', '!j.n.Y', '!Y-m-d'] as $format) {
            try {
                $date = CarbonImmutable::createFromFormat($format, $value);
            } catch (Throwable) {
                // Carbon 3 viskab vigase kuupäeva korral erindi
                continue;
            }

            // Ranged kontroll: 31.02 jms ei ole lubatud
            if ($date && $date->format(ltrim($format, '!')) === $value) {
                return $date->toDateString();
            }
        }

        return null;
    }
}
