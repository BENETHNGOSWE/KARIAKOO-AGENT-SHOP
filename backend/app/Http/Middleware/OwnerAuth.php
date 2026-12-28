<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class OwnerAuth
{
    /**
     * Owner/admin authentication: requires the Bearer token to equal OWNER_TOKEN in .env.
     */
    public function handle(Request $request, Closure $next)
    {
        $header = $request->header('Authorization', '');
        $token = null;

        if (stripos($header, 'Bearer ') === 0) {
            $token = trim(substr($header, 7));
        } elseif ($header !== '') {
            $token = trim($header);
        }

        $owner = (string) env('OWNER_TOKEN');

        if (! $token || $owner === '' || ! hash_equals($owner, $token)) {
            return response()->json(['error' => 'Unauthorized.'], 401);
        }

        return $next($request);
    }
}
