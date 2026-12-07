<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetOutletContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user && ! session()->has('current_outlet_id') && $user->outlet_id) {
            session(['current_outlet_id' => $user->outlet_id]);
        }

        return $next($request);
    }
}
