<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Collection;

if (!function_exists('getAuthUser')) {
    /**
     * Get the authenticated user from the "web" guard.
     *
     * @return Authenticatable|null
     */
    function getAuthUser(): ?User
    {
        return Auth::guard('web')->user();
    }
}

if (!function_exists('getAuthUserId')) {
    function getAuthUserId(): ?string
    {
        return Auth::guard('web')->id();
    }
}

// if (!function_exists('getSuperAdmin')) {

//     function getSuperAdmin()
//     {
//         return User::select(['id', 'name', 'role_id'])
//             ->whereHas('role', function ($query) {
//                 $query->where('slug', RoleEnum::SUPER_ADMIN());
//             })->first();
//     }
// }

if (!function_exists("getUserPermission")) {
    /**
     * Get the current authenticated user's permissions.
     *
     * @param  \App\Models\User|null  $user
     * @return \Illuminate\Support\Collection
     */
    function getUserPermissions($user = null): Collection
    {
        // Use passed user or get from Auth
        $user = $user ?: getAuthUser();

        if (!$user || !$user->role) {
            return collect(); // Return empty collection if no user or no role
        }

        return $user->role->permissions->pluck('slug');
    }
}