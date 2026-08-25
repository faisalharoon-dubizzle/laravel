<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequestLifecycle
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
   public function handle(Request $request, Closure $next)
    {
        // Request Controller tak janay se PEHLE
        Log::info('1. Request is going through the Middleware pipeline: ' . $request->fullUrl());

        $response = $next($request);

        // Controller Execution ke BAAD
        Log::info('2. Response is creadted and is sending back to client.');

        return $response;
    }
}
