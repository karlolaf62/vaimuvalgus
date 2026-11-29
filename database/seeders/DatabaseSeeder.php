<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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

        $admin = 'admin@user.ee';
        User::create(['name' => 'Full Admin', 'email' => $admin,
            'password' => Hash::make($admin)]);

    }
}
