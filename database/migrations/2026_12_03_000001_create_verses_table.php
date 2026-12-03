<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Salmid avaliku poole salmiribale (avaleht ja loendilehed)
        Schema::create('verses', function (Blueprint $table) {
            $table->id();
            // Jaotis: 'general', 'document', 'song', 'author' (App\Enums\VerseSection)
            $table->string('section', 20)->default('general');
            // Lihttekst koos viitega, nt "Jumal on armastus. (1Jh 4:8)"
            $table->string('text', 500);
            // Püsiv salm: näidatakse alati juhusliku asemel (ühe jaotise piires ainult üks)
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();

            $table->index(['section', 'is_pinned']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verses');
    }
};
