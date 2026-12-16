<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RejectMalformedJson
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isJson() && $request->getContent() !== '') {
            json_decode($request->getContent());
            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json(['message' => 'Format JSON tidak valid.'], 400);
            }
        }

        return $next($request);
    }
}
