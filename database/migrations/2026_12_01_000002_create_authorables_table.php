<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Autori seos laulu või dokumendiga koos rolliga (morph map: 'document', 'song')
        Schema::create('authorables', function (Blueprint $table) {
            $table->id();
            // Autori kustutamisel kustuvad ka tema seosed
            $table->foreignId('author_id')->constrained()->cascadeOnDelete();
            $table->morphs('authorable');
            // Roll: 'author', 'lyrics', 'music', 'translation', 'compiler' (App\Enums\AuthorRole)
            $table->string('role', 20)->default('author');
            // Autorite järjestus ühe laulu/dokumendi juures
            $table->unsignedInteger('sort_order')->default(0);

            // Sama autor saab samas rollis olla ühe kirje juures vaid korra
            $table->unique(['author_id', 'authorable_type', 'authorable_id', 'role'], 'authorables_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('authorables');
    }
};
