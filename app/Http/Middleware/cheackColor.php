<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class cheackColor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $colors = ['red', 'green', 'blue'];
        $color= $request->route('color');

        if(!in_array($color,$colors))
        {
            return redirect('index')->with('error', 'Invalid color selected.');
        }

        return $next($request);
    }
}
