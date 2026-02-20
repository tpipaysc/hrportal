<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        
        // Group permissions by category (last word or custom logic)
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode(' ', $permission->name);
            
            // Get the last word as the category
            $category = end($parts);
            
            // Handle special cases
            if (str_contains($permission->name, 'leave') || str_contains($permission->name, 'resignation')) {
                return 'requests';
            }
            if (str_contains($permission->name, 'work')) {
                return 'work';
            }
            if (str_contains($permission->name, 'attendance')) {
                return 'attendance';
            }
            if (str_contains($permission->name, 'payroll')) {
                return 'payroll';
            }
            if (str_contains($permission->name, 'employee')) {
                return 'employees';
            }
            if (str_contains($permission->name, 'branch')) {
                return 'branches';
            }
            if (str_contains($permission->name, 'role')) {
                return 'roles';
            }
            if (str_contains($permission->name, 'certificate')) {
                return 'certificates';
            }
            if (str_contains($permission->name, 'polic')) {
                return 'policies';
            }
            if (str_contains($permission->name, 'holiday')) {
                return 'holidays';
            }
            
            return $category;
        });

        return view('permissions.index', compact('roles', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        try {
            $permissionNames = $request->input('permissions', []);
            
            // Validate that permission names exist in database
            if (!empty($permissionNames)) {
                $validPermissionCount = Permission::whereIn('name', $permissionNames)->count();
                if ($validPermissionCount !== count($permissionNames)) {
                    return redirect()->route('permissions.index')
                        ->with('error', 'Some permissions do not exist.');
                }
            }
            
            // Sync permissions to the role using permission names
            $role->syncPermissions($permissionNames);
            
            // Clear all permission-related caches comprehensively
            // This ensures the updated permissions are immediately available
            
            // 1. Clear Spatie permission cache key
            Cache::forget(config('permission.cache.key'));
            
            // 2. Clear the role's cached permissions
            $role->forgetCachedPermissions();
            
            // 3. Clear current user's cached permissions if logged in
            if (auth()->check()) {
                auth()->user()->forgetCachedPermissions();
            }
            
            // 4. Clear all cache related to this role
            Cache::flush();
            
            return redirect()->route('permissions.index')
                ->with('success', 'Permissions updated successfully for ' . $role->name);
        } catch (\Exception $e) {
            return redirect()->route('permissions.index')
                ->with('error', 'Error updating permissions: ' . $e->getMessage());
        }
    }
}
