<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class BranchAndRoleMiddleware
{
    /**
     * Handle an incoming request with branch and role-based access control.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            abort(403, 'Authentication required');
        }

        $user = Auth::user();
        
        // Check role-based access
        if (!in_array($user->role, $roles)) {
            abort(403, 'Unauthorized role access');
        }

        // Branch-based access control for certain roles
        $branchRestrictedRoles = ['branch_manager', 'assistant_manager', 'hr'];
        if (in_array($user->role, $branchRestrictedRoles)) {
            // These roles must have branch assignment
            if (!$user->branch_id) {
                abort(403, 'Branch assignment required for this role');
            }
            
            // For branch managers and assistant managers, they can only access their branch data
            if (in_array($user->role, ['branch_manager', 'assistant_manager'])) {
                // Add branch filter to queries in controllers
                $request->attributes->set('branch_filter', true);
            }
        }

        // Superadmin and director have access to all branches
        // HR can access all branches if not assigned to specific branch
        if (in_array($user->role, ['superadmin', 'director']) || 
            ($user->role === 'hr' && !$user->branch_id)) {
            $request->attributes->set('branch_filter', false);
        }

        return $next($request);
    }
}
