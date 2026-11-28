<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // Liik: 'document' või 'song' (App\Enums\CategoryType)
            $table->string('type', 20);
            $table->string('name', 150);
            $table->string('slug', 170);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            // Lühinimi on unikaalne ühe liigi piires
            $table->unique(['type', 'slug']);
            $table->index(['type', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
