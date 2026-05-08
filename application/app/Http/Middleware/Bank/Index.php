<?php
// app/Http/Middleware/Index.php

namespace App\Http\Middleware\Bank;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class Index
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // // Check if the user has the required permission to view bank accounts (permission 105.5.2)
        // if (auth()->check() && auth()->user()->can('105.5.2')) {
        //     // Permission granted, proceed with the request
        //     return $next($request);
        // }

        // // Permission denied, log the attempt and abort with a 403 error
        // Log::error('Permission denied', ['user_id' => auth()->id(), 'permission' => '105.5.2']);
        // abort(403, 'You do not have permission to access this page.');
        return $next($request);
    }

}
