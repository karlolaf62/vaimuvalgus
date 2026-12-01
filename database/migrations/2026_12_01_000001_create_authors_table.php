<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Autorid (laulude sõnade/viisi autorid, tõlkijad, dokumentide autorid)
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);                  // kuvatav nimi, nt "Martin Luther"
            $table->string('sort_name', 150);              // tähestikuline järjestus, nt "Luther, Martin"; tühjana = name
            $table->string('slug')->unique();
            // Portree failitee public kettal (authors/...webp)
            $table->string('photo')->nullable();
            $table->string('photo_credit')->nullable();    // pildi allikas / litsents
            // Vabatekst, sest ajaloolistel isikutel on sageli teada vaid aasta või ligikaudne aeg
            $table->string('born', 150)->nullable();       // nt "10.11.1483, Eisleben" või "u 1483"
            $table->string('died', 150)->nullable();
            $table->string('occupation')->nullable();      // nt "kirikuõpetaja, laulukirjutaja"
            $table->text('summary')->nullable();           // lühitutvustus nimekirja jaoks, lihttekst
            // Puhastatud HTML (TinyMCE)
            $table->longText('biography')->nullable();
            // Avalikul poolel peidetud, ainult otsingu jaoks
            $table->text('keywords')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index('sort_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('authors');
    }
};
