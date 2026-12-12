<?php

namespace App\Support;

// Peatükkide hulgilisamine kleebitud tekstist.
//
// Üks peatükk real, lehekülg ja pealkiri eraldatud püstkriipsuga:
//   lehekülg | pealkiri
//
// Kohustuslik on ainult pealkiri; lehekülje võib vahele jätta:
//   87 | Kadunud poeg
//   | Advendiaja ootus
//   Ainult pealkiri (ilma püstkriipsuta)
// Pealkirjas võib olla püstkriips (eraldajaks on ainult esimene).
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
            [$page, $title] = str_contains($line, '|')
                ? array_map('trim', explode('|', $line, 2))
                : ['', trim($line)];

            if ($title === '') {
                $errors[] = "Rida {$lineNumber}: pealkiri puudub.";

                continue;
            }

            if (mb_strlen($title) > 255) {
                $errors[] = "Rida {$lineNumber}: pealkiri on liiga pikk (max 255 märki).";

                continue;
            }

            if ($page !== '' && (! ctype_digit($page) || (int) $page < 1 || (int) $page > 100000)) {
                $errors[] = "Rida {$lineNumber}: lehekülg „{$page}” ei ole number.";

                continue;
            }

            $chapters[] = [
                'title' => $title,
                'pdf_page' => $page !== '' ? (int) $page : null,
            ];
        }

        return ['chapters' => $chapters, 'errors' => $errors];
    }
}
