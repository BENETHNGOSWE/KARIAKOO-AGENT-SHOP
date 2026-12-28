<?php

namespace App\Http\Middleware;

use App\Models\Shop;
use Closure;
use Illuminate\Http\Request;

class TokenAuth
{
    /**
     * Resolve the shop from the `Authorization: Bearer <api_token>` header
     * and attach it to the request for downstream controllers.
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

        if (! $token) {
            return response()->json(['error' => 'Missing API token.'], 401);
        }

        $shop = Shop::where('api_token', $token)->first();

        if (! $shop) {
            return response()->json(['error' => 'Invalid API token.'], 401);
        }

        $request->attributes->set('shop', $shop);
        $request->attributes->set('shop_id', $shop->id);

        return $next($request);
    }
}
