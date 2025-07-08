<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SellerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!auth()->check()) {
            return response()->json(['status' => 'Unauthorised', 'message' => 'Please login first'], 401);
        }
        if(auth()->user()->type != 'seller') {
            return redirect('/')->with('t-error', 'Unauthorize Access');
        }
        return $next($request);
    }
}
