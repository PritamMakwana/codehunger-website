<?php

namespace App\Http\Middleware;

use Closure;
use CodeHunger\Admin\Roles\Models\Role;
use CodeHunger\Admin\Roles\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRolePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get the current user and their role ID
        $user = Auth::guard('admin')->user();
        $roleId = $user->role_id;

        // Check if the user is a super admin
        $userSlug = Role::whereIn('slug', ['admin'])->first();

        if ($userSlug && $userSlug->id == $roleId) {
            return $next($request); // admin has all access
        }

        // Get the user's permissions based on their role
        $permissions = RolePermission::where('role_id', $roleId)
            ->pluck('route_name')
            ->toArray();

        // Check if the user has permission for the current route
        if (!in_array($request->route()->getName(), $permissions)) {
            return response()->view('roles::errors-mess.permission_denied', [], 403); // Permission denied
        }

        return $next($request); // User has permission, continue
    }
}
