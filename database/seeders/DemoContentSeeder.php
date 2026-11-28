<?php

namespace Database\Seeders;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\Document;
use App\Models\Link;
use App\Models\Song;
use Database\Factories\SongFactory;
use Illuminate\Database\Seeder;

// Näidissisu arenduse jaoks (eestikeelsed kategooriad, dokumendid ja laulud)
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        // Dokumentide kategooriad
        $articles = Category::create(['type' => CategoryType::Document, 'name' => 'Artiklid', 'sort_order' => 1]);
        $teachings = Category::create(['type' => CategoryType::Document, 'name' => 'Õpetused', 'sort_order' => 2]);

        // Laulude kategooriad
        $worship = Category::create(['type' => CategoryType::Song, 'name' => 'Ülistuslaulud', 'sort_order' => 1]);
        $christmas = Category::create(['type' => CategoryType::Song, 'name' => 'Jõululaulud', 'sort_order' => 2]);

        $document = Document::create([
            'category_id' => $articles->id,
            'title' => 'Tere tulemast vaimuvalgus.ee lehele',
            'summary' => 'Lühike tutvustus lehe sisust.',
            'body' => '<p>See on <strong>näidisdokument</strong>. Siia tuleb artikli tekst.</p><p>Teine lõik.</p>',
            'keywords' => 'tutvustus, avaleht',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        Link::factory()->for($document, 'linkable')->create([
            'label' => 'Näidisviide veebis',
            'url' => 'https://example.com',
        ]);

        Document::create([
            'category_id' => $teachings->id,
            'title' => 'Näidisõpetus (mustand)',
            'summary' => 'See dokument ei ole veel avaldatud.',
            'body' => '<p>Mustandi tekst.</p>',
            'sort_order' => 1,
            'is_published' => false,
        ]);

        Song::create([
            'category_id' => $worship->id,
            'title' => 'Näidislaul akordidega',
            'lyrics' => SongFactory::sampleLyrics(),
            'music_key' => 'G',
            'lyrics_author' => 'Näidisautor',
            'music_author' => 'Näidisheliloja',
            'scroll_speed' => 3,
            'is_published' => true,
        ]);

        Song::create([
            'category_id' => $christmas->id,
            'title' => 'Õhtune näidislaul',
            'lyrics' => '<section class="song-part" data-part="verse"><p><span class="chord" data-chord="D">D</span>Lihtne rida ilma <span class="chord" data-chord="A">A</span>refräänita.</p></section>',
            'music_key' => 'D',
            'is_published' => true,
        ]);

        Song::create([
            'title' => 'Kategooriata laul',
            'lyrics' => '<section class="song-part" data-part="verse"><p>Ainult sõnad, akordideta.</p></section>',
            'is_published' => false,
        ]);
    }
}
