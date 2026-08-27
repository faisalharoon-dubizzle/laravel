<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $apiKey = $request->header('X-API-KEY');

        if ($apiKey !== 'secret-12345') {
            return response()->json([
                'error' => 'Unauthorized: Invalid or missing API Key'
            ], 401);
        }
        
        // Passing request next to controller.
        $response = $next($request);

        // After response returned by controller.
        $response->headers->set('X-Processed-By', 'Laravel-App');

        return $response;
    }
    

}
