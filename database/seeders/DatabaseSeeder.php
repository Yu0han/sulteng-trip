<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@sultengtrip.test')],
            ['name' => 'Admin', 'password' => env('ADMIN_PASSWORD', 'password'), 'role' => 'admin'],
        );

        $this->call(TravelSeeder::class);
    }
}
