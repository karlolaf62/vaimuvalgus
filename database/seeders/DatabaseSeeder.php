<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * NB: WithoutModelEvents ei kasutata, sest mudelite sündmused genereerivad lühinimed.
     * Administraatorid luuakse käsuga: php artisan admin:create
     */
    public function run(): void
    {
        $this->call(DemoContentSeeder::class);
    }
}
