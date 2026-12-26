<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chapters', function (Blueprint $table) {
            // Millal täisteksti halduses muudeti; täidetud väli kaitseb teksti Wordi impordi eest (python/tark_sql.py)
            $table->timestamp('text_edited_at')->nullable()->after('search_text');
        });
    }

    public function down(): void
    {
        Schema::table('chapters', function (Blueprint $table) {
            $table->dropColumn('text_edited_at');
        });
    }
};
