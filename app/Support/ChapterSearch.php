<?php

namespace App\Support;

use App\Models\Chapter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

// Otsing peatükkide (jutluste) täistekstist.
//
// Veeru search_text vorming (loob python/tark_sql.py):
//   " käe all oli patune | käsi:käe patt:patune "
// Enne püstkriipsu on teksti sõnad väiketähtedega, pärast seda algvormid koos tekstis esinevate vormidega.
// Tühikuga algav LIKE leiab sõna alguse järgi nii teksti sõna kui ka algvormi ("% käsi%"), ka lühikesed sõnad.
// FULLTEXT-indeksit ei kasutata: see jätab lühikesed sõnad (öö, ea) välja ega tööta testide SQLite'is.
class ChapterSearch
{
    private const MAX_WORDS = 8;

    private const SNIPPET_LENGTH = 260;

    /**
     * Otsingusõnad väiketähtedega, ilma kirjavahemärkideta (seega ka ilma LIKE-i erimärkideta).
     *
     * @return list<string>
     */
    public static function words(string $search): array
    {
        return array_slice(array_values(array_unique(static::tokens($search))), 0, self::MAX_WORDS);
    }

    /**
     * Veeru search_text sisu halduses muudetud tekstile. Algvorme PHP ise ei leia:
     * alles jäävad senised, uute sõnade algvormid võetakse teistest peatükkidest, kus sama vorm esineb.
     */
    public static function indexText(string $body, string $previous = ''): string
    {
        $words = static::tokens(static::plainText($body));
        [$previousWords] = explode(' | ', $previous.' | ');
        $lemmas = static::lemmas($previous, array_flip($words));

        if ($new = array_flip(array_diff($words, static::tokens($previousWords)))) {
            foreach (Chapter::whereNotNull('search_text')->select('id', 'search_text')->cursor() as $chapter) {
                $lemmas = array_replace_recursive($lemmas, static::lemmas($chapter->search_text, $new));
            }
        }

        ksort($lemmas);
        $groups = array_map(
            fn ($lemma, $forms) => $lemma.':'.implode(':', array_keys($forms)),
            array_keys($lemmas),
            $lemmas,
        );

        return ' '.implode(' ', $words).' | '.implode(' ', $groups).' ';
    }

    /**
     * Piirab päringu peatükkidega, mille tekstis või andmetes on kõik otsingusõnad.
     *
     * @param  Builder<Chapter>  $query
     * @param  list<string>  $words
     */
    public static function apply(Builder $query, array $words): void
    {
        foreach ($words as $word) {
            $query->where(fn (Builder $query) => $query
                ->where('search_text', 'like', static::textPattern($word))
                ->orWhere('title', 'like', "%{$word}%")
                ->orWhere('bible_passage', 'like', "%{$word}%")
                ->orWhere('description', 'like', "%{$word}%"));
        }
    }

    /**
     * Tekstikatke esimese leitud sõna ümbert, leitud sõnad märgistatud (<mark>).
     * Tagastab null, kui sõnu tekstis pole (nt leiti pealkirja järgi).
     *
     * @param  list<string>  $words
     */
    public static function snippet(Chapter $chapter, array $words): ?HtmlString
    {
        if (! $chapter->body || ! $words) {
            return null;
        }

        $text = static::plainText($chapter->body);
        $pattern = static::highlightPattern($words, (string) $chapter->search_text);

        if (! preg_match($pattern, $text, $match, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        // Baidinihe märkideks; katke algab veidi enne leitud sõna
        $position = mb_strlen(substr($text, 0, $match[0][1]));
        $start = max(0, $position - (int) (self::SNIPPET_LENGTH / 3));
        $excerpt = mb_substr($text, $start, self::SNIPPET_LENGTH);
        $isEnd = $start + self::SNIPPET_LENGTH >= mb_strlen($text);

        // Poolikud sõnad servadest ära
        if ($start > 0) {
            $excerpt = preg_replace('/^\S*\s+/u', '', $excerpt);
        }
        if (! $isEnd) {
            $excerpt = preg_replace('/\s+\S*$/u', '', $excerpt);
        }

        // Tekst varjestatakse tükkhaaval, märgendid lisatakse alles siis
        $html = '';
        foreach (preg_split($pattern, $excerpt, -1, PREG_SPLIT_DELIM_CAPTURE) as $index => $part) {
            $html .= $index % 2 ? '<mark>'.e($part).'</mark>' : e($part);
        }

        return new HtmlString(($start > 0 ? '… ' : '').$html.($isEnd ? '' : ' …'));
    }

    // Lihttekst HTML-ist: ilma leheküljenumbrite ja ebakindla sõna märketa, lõikude vahel tühik
    public static function plainText(string $html): string
    {
        $html = preg_replace('/<span class="(?:page-mark|unsure)"[^>]*>.*?<\/span>/u', '', $html);
        $text = html_entity_decode(strip_tags(str_replace(['</p>', '<br>'], ' ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    /**
     * Kõik sõnad ja arvud väiketähtedega.
     *
     * @return list<string>
     */
    private static function tokens(string $text): array
    {
        preg_match_all('/[\p{L}\p{N}]+/u', mb_strtolower($text), $matches);

        return $matches[0];
    }

    /**
     * Algvormid search_text veerust kujul [algvorm => [vorm => true]], ainult antud vormid.
     *
     * @param  array<string, mixed>  $forms  otsitavad vormid võtmetena
     * @return array<string, array<string, true>>
     */
    private static function lemmas(string $searchText, array $forms): array
    {
        $lemmas = [];

        foreach (explode(' ', explode(' | ', $searchText.' | ')[1]) as $group) {
            $parts = explode(':', $group);

            foreach (array_slice($parts, 1) as $form) {
                if (isset($forms[$form])) {
                    $lemmas[$parts[0]][$form] = true;
                }
            }
        }

        return $lemmas;
    }

    // Ühetäheline sõna peab täpselt kattuma, muidu leiaks see peaaegu kõik tekstid
    private static function textPattern(string $word): string
    {
        return mb_strlen($word) === 1 ? "% {$word} %" : "% {$word}%";
    }

    /**
     * Regulaaravaldis leitud sõnade märgistamiseks: otsingusõnaga algavad sõnad
     * ja algvormi kaudu leitud vormid (nt "käsi" korral "käe").
     *
     * @param  list<string>  $words
     */
    private static function highlightPattern(array $words, string $searchText): string
    {
        $parts = [];

        foreach ($words as $word) {
            $parts[] = mb_strlen($word) === 1 ? $word : $word.'[\p{L}\p{N}]*';

            preg_match_all('/ '.$word.'[\p{L}\p{N}]*:([^ ]+)/u', $searchText, $matches);

            foreach ($matches[1] as $forms) {
                array_push($parts, ...explode(':', $forms));
            }
        }

        return '/(?<![\p{L}\p{N}])('.implode('|', array_unique($parts)).')(?![\p{L}\p{N}])/iu';
    }
}
