<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('links', function (Blueprint $table) {
            // Bootstrap Icons ikooni nimi ilma 'bi-' eesliiteta (nt 'youtube'), määratakse salvestamisel (App\Support\LinkIcon)
            $table->string('icon', 50)->nullable()->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('links', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }
};
