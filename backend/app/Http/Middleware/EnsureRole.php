<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        foreach($roles as $r){
            if(auth($r)->check()){

                $request->attributes->set('guard',$r);
                return $next($request);
            }
        }
        abort(403,'Unauthorized');
    }
}
