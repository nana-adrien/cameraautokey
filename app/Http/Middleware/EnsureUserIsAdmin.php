<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /** Vérifié à chaque page : un compte désactivé perd l'accès immédiatement. */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->canAccessAdmin()) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
