<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            // Kategooria on valikuline; kategooriat ei saa kustutada, kui selles on laule
            $table->foreignId('category_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            // Sõnad koos akordimärgenditega (vorming: doc/planning/lyrics-editor.md)
            $table->longText('lyrics');

            // Metaandmed
            $table->string('music_key', 10)->nullable(); // 'key' on MySQL-is reserveeritud sõna
            $table->unsignedTinyInteger('capo')->nullable();
            $table->string('lyrics_author')->nullable();
            $table->string('music_author')->nullable();
            $table->string('translator')->nullable();
            $table->string('source')->nullable();
            $table->string('source_number', 20)->nullable();
            $table->unsignedTinyInteger('scroll_speed')->nullable();

            $table->text('keywords')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index('title');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
