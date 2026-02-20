<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define permissions
        $permissions = [
            // Branches
            'view branches',
            'create branches',
            'edit branches',
            'delete branches',

            // Roles
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',

            // Employees
            'view employees',
            'create employees',
            'edit employees',
            'delete employees',

            // Attendance
            'view attendance',
            'mark attendance',
            'export attendance',

            // Check-in/Check-out
            'view checkin checkout',
            'perform checkin checkout',
            'export checkin checkout',

            // Payroll
            'view payroll',
            'generate payroll',
            'export payroll',

            // Certificates
            'view certificates',
            'create certificates',

            // Leave/Resignations
            'view leave requests',
            'approve leave requests',
            'view resignations',
            'approve resignations',

            // Work Reports
            'view work reports',

            // Assigned Work
            'view assigned work',
            'assign work',
            'update work status',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles if they don't exist
        $roles_to_create = ['superadmin', 'admin', 'director', 'hr', 'branch_manager', 'assistant_manager', 'staff', 'project_manager', 'employee'];
        foreach ($roles_to_create as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // Assign all permissions to superadmin, admin, and director
        $superadminRole = Role::where('name', 'superadmin')->first();
        $adminRole = Role::where('name', 'admin')->first();
        $directorRole = Role::where('name', 'director')->first();

        if ($superadminRole) {
            $superadminRole->syncPermissions(Permission::all());
        }

        if ($adminRole) {
            $adminRole->syncPermissions(Permission::all());
        }

        if ($directorRole) {
            $directorRole->syncPermissions(Permission::all());
        }

        // Assign permissions to HR
        $hrRole = Role::where('name', 'hr')->first();
        if ($hrRole) {
            $hrRole->syncPermissions([
                'view employees',
                'create employees',
                'edit employees',
                'view attendance',
                'mark attendance',
                'export attendance',
                'view checkin checkout',
                'perform checkin checkout',
                'export checkin checkout',
                'view payroll',
                'generate payroll',
                'export payroll',
                'view certificates',
                'create certificates',
                'view leave requests',
                'approve leave requests',
                'view resignations',
                'approve resignations',
                'view work reports',
                'view assigned work',
                'assign work',
                'view branches',
            ]);
        }

        // Assign permissions to branch manager
        $branchManagerRole = Role::where('name', 'branch_manager')->first();
        if ($branchManagerRole) {
            $branchManagerRole->syncPermissions([
                'view employees',
                'view attendance',
                'mark attendance',
                'view checkin checkout',
                'perform checkin checkout',
                'view payroll',
                'view work reports',
                'view assigned work',
                'assign work',
                'update work status',
                'approve leave requests',
            ]);
        }

        // Assign permissions to assistant manager
        $assistantManagerRole = Role::where('name', 'assistant_manager')->first();
        if ($assistantManagerRole) {
            $assistantManagerRole->syncPermissions([
                'view employees',
                'view attendance',
                'view work reports',
                'view assigned work',
                'update work status',
            ]);
        }

        // Assign permissions to staff
        $staffRole = Role::where('name', 'staff')->first();
        if ($staffRole) {
            $staffRole->syncPermissions([
                'view certificates',
                'view work reports',
                'view assigned work',
                'update work status',
                'perform checkin checkout',
            ]);
        }

        // Assign permissions to employee (same as staff)
        $employeeRole = Role::where('name', 'employee')->first();
        if ($employeeRole) {
            $employeeRole->syncPermissions([
                'view certificates',
                'view work reports',
                'view assigned work',
                'update work status',
            ]);
        }

        // Assign permissions to project manager
        $pmRole = Role::where('name', 'project_manager')->first();
        if ($pmRole) {
            $pmRole->syncPermissions([
                'assign work',
                'view assigned work',
                'view work reports',
                'update work status',
            ]);
        }
    }
}
