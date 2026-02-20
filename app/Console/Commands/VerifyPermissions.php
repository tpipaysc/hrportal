<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class VerifyPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:verify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify that permissions are properly assigned and working';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info("\n============ PERMISSION VERIFICATION ============\n");

            // 1. Check roles
            $this->info("1. Checking Roles:");
            $roles = Role::all();
            $this->info("   Total roles: " . count($roles));
            foreach ($roles as $role) {
                $permCount = $role->permissions()->count();
                $this->line("   ✓ {$role->name} → {$permCount} permissions");
            }

            // 2. Check permissions
            $this->info("\n2. Checking Permissions:");
            $permissions = Permission::all();
            $this->info("   Total permissions: " . count($permissions));

            // 3. Check sample users
            $this->info("\n3. Checking Sample User Permissions:");
            $sampleUsers = User::take(5)->get();
            foreach ($sampleUsers as $user) {
                $roles = $user->getRoleNames();
                $permissions = $user->getAllPermissions()->pluck('name')->toArray();
                
                $this->line("\n   User: {$user->name} (Role: {$user->role})");
                $this->line("     • Spatie Roles: " . (count($roles) > 0 ? implode(', ', $roles->toArray()) : 'None'));
                $this->line("     • Permissions: " . (count($permissions) > 0 ? implode(', ', $permissions) : 'None'));
                
                // Test specific permission
                $canView = $user->can('view certificates');
                $this->line("     • can('view certificates'): " . ($canView ? '✓ Yes' : '✗ No'));
            }

            // 4. Check employee/staff permissions specifically
            $this->info("\n4. Checking Employee/Staff Role Permissions:");
            $staffRole = Role::where('name', 'staff')->first();
            $employeeRole = Role::where('name', 'employee')->first();

            if ($staffRole) {
                $staffPerms = $staffRole->permissions()->pluck('name')->toArray();
                $this->line("   Staff role permissions: " . implode(', ', $staffPerms));
            } else {
                $this->error("   ✗ Staff role not found!");
            }

            if ($employeeRole) {
                $empPerms = $employeeRole->permissions()->pluck('name')->toArray();
                $this->line("   Employee role permissions: " . implode(', ', $empPerms));
            } else {
                $this->error("   ✗ Employee role not found!");
            }

            // 5. Test a specific permission check
            $this->info("\n5. Testing Permission Checks:");
            $testUser = User::where('role', 'staff')->first();
            if ($testUser) {
                $testPerms = ['view certificates', 'view branches', 'view employees', 'create branches'];
                $this->line("   Testing user: {$testUser->name} ({$testUser->role})");
                foreach ($testPerms as $perm) {
                    $result = $testUser->can($perm);
                    $status = $result ? '✓' : '✗';
                    $this->line("     {$status} {$perm}: " . ($result ? 'ALLOWED' : 'DENIED'));
                }
            }

            $this->info("\n============ VERIFICATION COMPLETE ============\n");
            return 0;
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }
}
