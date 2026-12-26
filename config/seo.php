<?php

return [

    /*
    | Kas peatükkide (jutluste) täistekstid on otsingumootoritele avatud.
    | false: lehed saavad päise "noindex" ja neid pole sitemapis (kuni tekstide korrektuur on tegemata).
    */
    'index_chapters' => (bool) env('SEO_INDEX_CHAPTERS', false),

];
