<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Dokumendi peatükid (nt jutlused aastakogumikus); dokumendil võib neid olla 0…n
        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            // Dokumendi kustutamisel kustuvad ka peatükid
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('title');
            $table->string('bible_passage')->nullable();   // nt "Lk 15:11–32"
            $table->date('date')->nullable();               // nt pühapäev, mille jaoks jutlus on
            $table->text('description')->nullable();        // lühikirjeldus, lihttekst
            $table->unsignedInteger('pdf_page')->nullable(); // lehekülg dokumendi esimeses PDF-is
            $table->timestamps();

            $table->index(['document_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
