<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EmployeeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || (!auth()->user()->isEmployee() && !auth()->user()->isAdmin())) {
            abort(403, 'Acesso negado. Área restrita a funcionários.');
        }
        return $next($request);
    }
}
