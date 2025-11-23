<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class VerifyPokemonSuperSecretKeyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $requestSecretKey = $request->header('X-SUPER-SECRET-KEY');
        $pokemonSecretKey = config('app.pokemon_super_secret_key');

        if (!$requestSecretKey) {
            return response()->json([
                'success' => false,
                'message' => 'X-SUPER-SECRET-KEY header is required'
            ], Response::HTTP_UNAUTHORIZED);
        }

        if ($pokemonSecretKey !== $requestSecretKey) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid secret key'
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}