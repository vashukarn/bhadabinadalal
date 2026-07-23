<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $allowed = config('admin.emails', []);

        if (!$user || empty($allowed) || !in_array($user->email, $allowed, true)) {
            abort(404);
        }

        return $next($request);
    }
}
