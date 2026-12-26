<?php

namespace App\Support;

// Peatüki (jutluse) täistekst redaktoris.
//
// Andmebaasis on leheküljenumbrid ja ebakindlad kohad span-märgenditena (loob ka python/tark_sql.py),
// redaktoris samade tähistega nagu Wordi failides:
//   [35] = lehekülje 35 algus, [?] = ebakindel sõna, [...] = loetamatu koht
class ChapterText
{
    // Andmebaasi HTML redaktorisse
    public static function toEditor(?string $body): string
    {
        return preg_replace([
            '/<span class="page-mark"[^>]*>(\d+)<\/span>/',
            '/<span class="unsure"[^>]*>(\[(?:\?|\.\.\.)\])<\/span>/',
        ], ['[$1]', '$1'], (string) $body);
    }

    // Redaktori HTML andmebaasi: puhastatud, tähised span-märgenditeks; tühi tekst = tühi string
    public static function fromEditor(?string $html): string
    {
        // Pärast puhastamist atribuute pole, seega on tähised kindlasti tekst, mitte märgendi osa.
        // Mitu tühikut järjest teeb ka redaktor üheks.
        $html = preg_replace('/\s+/u', ' ', HtmlCleaner::chapter($html));

        $html = preg_replace([
            '/\[(\d{1,3})\] ?/',
            '/\[\?\]/',
            '/\[\.\.\.\]/',
            // Üleliigsed tühikud ja tühjad lõigud
            '/(<(?:p|h3|blockquote)>)\s+/',
            '/\s+(<\/(?:p|h3|blockquote)>)/',
            '/<p>(?:<br>)*<\/p>/',
            '/(<\/(?:p|h3|blockquote)>)\s*(?=<(?:p|h3|blockquote)>)/',
        ], [
            '<span class="page-mark" title="Lehekülg $1">$1</span> ',
            '<span class="unsure" title="Ebakindel sõna">[?]</span>',
            '<span class="unsure" title="Loetamatu koht">[...]</span>',
            '$1',
            '$1',
            '',
            "$1\n",
        ], $html);

        return trim($html);
    }
}
