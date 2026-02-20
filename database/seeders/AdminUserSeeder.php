<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $adminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin'
        ]);
        $adminUser->assignRole('superadmin');

        // Create director user
        $directorUser = User::create([
            'name' => 'Director',
            'email' => 'director@example.com',
            'password' => Hash::make('password'),
            'role' => 'director'
        ]);
        $directorUser->assignRole('director');

        // Create HR user
        $hrUser = User::create([
            'name' => 'HR Manager',
            'email' => 'hr@example.com',
            'password' => Hash::make('password'),
            'role' => 'hr'
        ]);
        $hrUser->assignRole('hr');

        // Create branch manager user
        $branchManagerUser = User::create([
            'name' => 'Branch Manager',
            'email' => 'branch@example.com',
            'password' => Hash::make('password'),
            'role' => 'branch_manager'
        ]);
        $branchManagerUser->assignRole('branch_manager');

        // Create assistant manager user
        $assistantManagerUser = User::create([
            'name' => 'Assistant Manager',
            'email' => 'assistant@example.com',
            'password' => Hash::make('password'),
            'role' => 'assistant_manager'
        ]);
        $assistantManagerUser->assignRole('assistant_manager');

        // Create staff user
        $staffUser = User::create([
            'name' => 'Staff Member',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff'
        ]);
        $staffUser->assignRole('staff');

        $this->command->info('Admin users created successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('admin@example.com / password');
        $this->command->info('director@example.com / password');
        $this->command->info('hr@example.com / password');
        $this->command->info('branch@example.com / password');
        $this->command->info('assistant@example.com / password');
        $this->command->info('staff@example.com / password');
    }
}
