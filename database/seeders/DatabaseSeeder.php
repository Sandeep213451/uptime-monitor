<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $client1 = \App\Models\Client::create(['email' => 'client1@example.com']);
        $client1->websites()->createMany([
            ['url' => 'https://google.com'],
            ['url' => 'https://example.com'],
            ['url' => 'https://this-site-does-not-exist-12345.com'], // Intentional failure
        ]);

        $client2 = \App\Models\Client::create(['email' => 'client2@example.com']);
        $client2->websites()->createMany([
            ['url' => 'https://github.com'],
            ['url' => 'https://laravel.com'],
        ]);
    }
}
