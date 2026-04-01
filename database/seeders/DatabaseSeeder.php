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
        // User::factory(10)->create();

        User::factory()->create([
            'username' => 'testuser',
            'name' => 'Test User',
            'nama_lengkap' => 'Test User',
            'alamat' => 'Indonesia',
            'email' => 'test@example.com',
            'is_admin' => true,
        ]);
    }
}
