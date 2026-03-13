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
        $this->call(PermissionsSeeder::class);

        // Create a default super admin user
        $user = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@kuza.app',
            'password' => bcrypt('password'), // Or rely on UserFactory default
        ]);

        $user->assignRole('super-admin');
    }
}
