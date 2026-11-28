<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Viited (tabeli nimi pole 'references', sest see on MySQL-is reserveeritud sõna)
        Schema::create('links', function (Blueprint $table) {
            $table->id();
            // Seotud dokumendi või muusikapalaga (morph map: 'document', 'song')
            $table->morphs('linkable');
            $table->string('label');
            // Liik: 'url' või 'file' (App\Enums\LinkType)
            $table->string('type', 10);
            $table->string('url', 2048)->nullable();
            $table->string('file_path')->nullable();
            $table->string('original_filename')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('links');
    }
};
