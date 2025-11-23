<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class IsAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user->isAdmin(), Response::HTTP_FORBIDDEN, 'Sorry, you are unauthorized to view this page.');

        return $next($request);

    }
}