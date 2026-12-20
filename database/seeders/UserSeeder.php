<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Admin', 'email' => 'admin@example.com']);
        User::factory()->create(['name' => 'Pengguna Demo', 'email' => 'user@example.com']);
        User::factory()->count(10)->create();
    }
}
