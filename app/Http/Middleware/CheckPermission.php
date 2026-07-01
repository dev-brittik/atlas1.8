<?php

namespace App\Http\Middleware;

use App\Models\Permission;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user->role->title !== 'Super Admin') {
            $user->loadMissing('role.permissions');
            $permissions = $user->role->permissions->pluck('id')->toArray();

            if (! Permission::whereIn('id', $permissions)->where('route', Route::currentRouteName())->exists()) {
                abort(403, 'Permission denied.');
            }
        }

        return $next($request);
    }

}