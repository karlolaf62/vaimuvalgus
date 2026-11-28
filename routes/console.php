<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Administraatori loomine (registreerimine veebis on välja lülitatud)
Artisan::command('admin:create', function () {
    $data = [
        'name' => $this->ask('Nimi'),
        'email' => $this->ask('E-post'),
        'password' => $this->secret('Parool (vähemalt 10 märki)'),
    ];
    $data['password_confirmation'] = $this->secret('Parool uuesti');

    $validator = Validator::make($data, [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'confirmed', Password::min(10)],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    // Parool räsitakse mudeli 'hashed' cast'i abil
    User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => $data['password'],
    ]);

    $this->info("Administraator {$data['email']} on loodud.");

    return 0;
})->purpose('Loo uus administraator');
