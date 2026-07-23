<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IntakeTokenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('admin.intake_token', '');
        if ($expected === '') {
            return response()->json(['ok' => false, 'error' => 'INTAKE_API_TOKEN not configured on server.'], 503);
        }

        $provided = $request->bearerToken() ?: $request->header('X-Intake-Token');
        if (!$provided || !hash_equals($expected, $provided)) {
            return response()->json(['ok' => false, 'error' => 'Invalid intake token.'], 401);
        }

        return $next($request);
    }
}
