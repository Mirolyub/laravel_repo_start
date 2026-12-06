<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;

class RedirectByRole
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && $request->routeIs('dashboard', 'home')) {
            return auth()->user()->hasAnyRole([
                Role::ClientOwner->value,
                Role::ClientManager->value,
                Role::ClientStaff->value,
            ]) ? redirect('/cabinet') : redirect('/admin');
        }
        return $next($request);
    }
}