<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleUser
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next,string ...$acc): Response
    {
    //     $user = $request->user();
    // if (! $user || ! in_array($user->email, $acc)) {
    //     return redirect()->route('shows');
    // }
        return $next($request);
    }
}
