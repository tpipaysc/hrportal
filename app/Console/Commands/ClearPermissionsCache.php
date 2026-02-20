<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ClearPermissionsCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:cache-clear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all permission and role caches';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            // Clear Spatie permission cache key
            Cache::forget(config('permission.cache.key'));
            
            // Clear all roles' cached permissions
            foreach (Role::all() as $role) {
                $role->forgetCachedPermissions();
            }
            
            // Clear all permissions' cached data
            foreach (Permission::all() as $permission) {
                $permission->forgetCachedPermissions();
            }
            
            // Clear entire cache to be safe
            Cache::flush();
            
            $this->info('✓ All permission caches have been cleared successfully!');
            return 0;
        } catch (\Exception $e) {
            $this->error('✗ Error clearing permissions cache: ' . $e->getMessage());
            return 1;
        }
    }
}
