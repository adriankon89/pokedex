<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\DTO\PokemonInfoDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\PokemonInfoRequest;
use App\Services\PokemonsInfoService;
use Symfony\Component\HttpFoundation\Response;

final class PokemonInfoController extends Controller
{
    /**
     * Body
     * {
     *   "pokemons": [30, 9797]
     * }
     */
    public function __invoke(PokemonInfoRequest $request, PokemonsInfoService $pokemonsInfoService)
    {
        $validated = $request->validated();
        if ($validated->fails()) {
            return response(['errors' => $validated->errors()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        $pokemonInfoDto = new PokemonInfoDTO($validated['pokemons']);

        $pokemonsInfoService->handle($pokemonInfoDto);


    }

}