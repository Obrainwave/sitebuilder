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
        $this->call([
            RoleSeeder::class,
        ]);

        // Create a default admin user (only if it doesn't exist)
        $adminRole = \App\Models\Role::where('slug', 'admin')->first();
        if ($adminRole) {
            \App\Models\User::updateOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Admin User',
                    'password' => bcrypt('password'),
                    'role_id' => $adminRole->id,
                    'is_active' => true,
                ]
            );
        }
    }
}
