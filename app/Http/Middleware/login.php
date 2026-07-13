<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use session;
class login
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(session()->get('foodlogin') !=""){
            return $next($request);

        }else{

            return redirect('login')->with('login','please login again');
            
        }
    }
}
