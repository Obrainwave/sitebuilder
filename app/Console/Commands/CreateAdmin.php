<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Create Admin User');

        $name = $this->ask('Name', 'Admin User');
        $email = $this->ask('Email', 'admin@example.com');
        $password = $this->secret('Password');
        $confirmPassword = $this->secret('Confirm Password');

        if ($password !== $confirmPassword) {
            $this->error('Passwords do not match.');
            return 1;
        }

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return 1;
        }

        // Ensure admin role exists
        $adminRole = Role::where('slug', 'admin')->first();

        if (!$adminRole) {
            if ($this->confirm('Admin role not found. Do you want to create it?', true)) {
                $adminRole = Role::create([
                    'slug' => 'admin',
                    'name' => 'Admin',
                    'description' => 'Administrator with full system access',
                    'is_active' => true,
                ]);
                $this->info('Admin role created.');
            } else {
                $this->error('Admin role is required to create an admin user.');
                return 1;
            }
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role_id' => $adminRole->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->info("Admin user {$user->name} ({$user->email}) created successfully.");

        return 0;
    }
}
