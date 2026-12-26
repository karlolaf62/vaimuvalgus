<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chapters', function (Blueprint $table) {
            // Peatüki täistekst (jutlus): lihtne HTML, mille loob python/tark_sql.py Wordi failidest
            $table->mediumText('body')->nullable()->after('description');
            // Otsingu jaoks: teksti sõnad väiketähtedega ja sõnade algvormid (vorming: App\Support\ChapterSearch)
            $table->mediumText('search_text')->nullable()->after('body');
        });
    }

    public function down(): void
    {
        Schema::table('chapters', function (Blueprint $table) {
            $table->dropColumn(['body', 'search_text']);
        });
    }
};
