<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/*
|--------------------------------------------------------------------------
| AdminMiddleware — Session-based Auth Guard
|--------------------------------------------------------------------------
| Registered as 'auth.admin' in Kernel.php middlewareAliases.
| Applied to all /admin/* routes in web.php.
| Checks session('admin_logged_in') — set during login in AuthController.
|--------------------------------------------------------------------------
*/

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('admin_logged_in')) {
            return redirect()
                ->route('login')
                ->with('error', 'Please login to access the admin panel.');
        }

        return $next($request);
    }
}
