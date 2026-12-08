<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()
                ->route('login')
                ->with('error', 'Please sign in to access the admin area.');
        }

        if (! $user->isAdmin()) {
            abort(403, 'Unauthorized. Administrator access is required.');
        }

        return $next($request);
    }
}
