<?php

namespace App\Http\Middleware;

use Closure;

class SessionTimeout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
        public function handle($request, Closure $next)
        {

            if (session()->has('admin_id')) {

            $lastActivity = session('last_activity');
            $timeout = 300; 

            if (time() - $lastActivity > $timeout) {
                session()->flush();
                return redirect('/login')->with('error', 'Session expired');
            }

            session()->put('last_activity', time());
        }

        return $next($request);
    }
}
