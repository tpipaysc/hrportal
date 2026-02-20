<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Cache;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
        
        // Assign default permissions to new role
        $defaultPermissions = [
            'view employees',
            'view attendance',
            'view work reports',
        ];

        foreach ($defaultPermissions as $permission) {
            $perm = Permission::where('name', $permission)->where('guard_name', 'web')->first();
            if ($perm) {
                $role->givePermissionTo($perm);
            }
        }
        
        // Clear permission cache
        Cache::forget(config('permission.cache.key'));

        return redirect()->route('roles.index')->with('success', 'Role created successfully with default permissions.');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
        ]);

        $role->update(['name' => $request->name]);
        
        // Clear permission cache
        Cache::forget(config('permission.cache.key'));

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        
        // Clear permission cache
        Cache::forget(config('permission.cache.key'));
        
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
}