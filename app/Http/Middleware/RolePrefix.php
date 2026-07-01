<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class RolePrefix
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user   = Auth::user();
        $prefix = $request->route()->parameter('role');

        // if ($prefix != 'superadmin' && ($user->role && ($user->role->slug != $prefix))) {
        //     abort(403);
        // }

        // URL::defaults(['role' => $prefix]);

        return $next($request);
    }
}
