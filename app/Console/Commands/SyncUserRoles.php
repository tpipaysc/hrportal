<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class SyncUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:sync-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync user roles from role column to Spatie roles table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $users = User::all();
            $syncedCount = 0;
            $errorCount = 0;

            foreach ($users as $user) {
                try {
                    // Get the role name from user's role column
                    $roleName = $user->role ?? 'staff';
                    
                    // Check if role exists in roles table
                    $role = Role::where('name', $roleName)->first();
                    
                    if (!$role) {
                        // Create role if it doesn't exist
                        $role = Role::create(['name' => $roleName, 'guard_name' => 'web']);
                        $this->info("Created missing role: {$roleName}");
                    }
                    
                    // Assign role to user
                    $user->assignRole($role);
                    $syncedCount++;
                    
                    $this->line("✓ Synced {$user->name} → {$roleName}");
                } catch (\Exception $e) {
                    $errorCount++;
                    $this->error("✗ Error syncing {$user->name}: " . $e->getMessage());
                }
            }

            $this->info("\n========================================");
            $this->info("Sync completed!");
            $this->info("✓ Successfully synced: {$syncedCount} users");
            $this->error("✗ Failed: {$errorCount} users");
            $this->info("========================================\n");
            
            return 0;
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }
}
