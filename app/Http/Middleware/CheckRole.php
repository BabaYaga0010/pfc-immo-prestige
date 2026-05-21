<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Session::has('user_id')) {
            return redirect('/login');
        }

        if (!in_array(Session::get('user_role'), $roles)) {
            return redirect('/login');
        }

        return $next($request);
    }
}