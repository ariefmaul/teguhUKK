<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role->nama_role;
        if ($userRole == 'super_admin') {
            return redirect()->route('dashboard.super');
        } elseif ($userRole == 'admin') {
            return redirect()->route('dashboard.admin');
        } elseif ($userRole == 'kasir') {
            return redirect()->route('kasir.index');
        }

        if (! in_array($userRole, $roles)) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
