<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            // Kategooriat ei saa kustutada, kui selles on dokumente
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            // Failitee public kettal (headers/...)
            $table->string('header_image')->nullable();
            $table->text('summary')->nullable();
            // Puhastatud HTML (TinyMCE)
            $table->longText('body');
            // Avalikul poolel peidetud, ainult otsingu jaoks
            $table->text('keywords')->nullable();
            // Käsitsi järjestus kategooria sees
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['category_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
