<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $extraParameter): Response
    {
//        if ($request->input('token') !== 'my-secret-token') {
//            return redirect('/home');
//        }
        Log::info($extraParameter);
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        Log::info('Response Done');
    }
}
