<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\DTO\BanPokemonDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\BannedPokemonIndexRequest;
use App\Http\Requests\BannedPokemonStoreRequest;
use App\Http\Resources\BannedPokemonResource;
use App\Models\BannedPokemon;
use App\Services\Contracts\BannedPokemonServiceInterface;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class BannedPokemonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(BannedPokemonIndexRequest $request)
    {
        $perPage = $request->validated()['page'] ?? 20;

        $bannedPokemons = BannedPokemon::query()
            ->paginate($perPage);


        return BannedPokemonResource::collection($bannedPokemons);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BannedPokemonStoreRequest $request, BannedPokemonServiceInterface $bannedPokemonService)
    {
        $validated = $request->validated();
        if ($validated->fails()) {
            return response(['errors' => $validated->errors()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        $pokemonId = $validated['pokemonId'];
        $userId = auth()->id();
        try {
            if (!$bannedPokemonService->checkIfPokemonExists($pokemonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pokemon not found in PokeAPI'
                ], Response::HTTP_NOT_FOUND);
            }

            if ($bannedPokemonService->isBanned($pokemonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This Pokemon is already banned'
                ], Response::HTTP_CONFLICT);
            }
            $banPokemonDto = new BanPokemonDTO(
                $pokemonId,
                $userId
            );

            $bannedPokemon = $bannedPokemonService->ban($banPokemonDto);

            return (new BannedPokemonResource($bannedPokemon))
                ->response()
                ->setStatusCode(RESPONSE::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching Pokemon data: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(int $pokemonId, BannedPokemonServiceInterface $bannedPokemonService)
    {
        $bannedPokemon = $bannedPokemonService->findBannedPokemon($pokemonId);

        if (!$bannedPokemon) {
            return response()->json([
                'success' => false,
                'message' => 'Banned Pokemon not found'
            ], Response::HTTP_NOT_FOUND);
        }

        return (new BannedPokemonResource($bannedPokemon))
            ->response()
            ->setStatusCode(RESPONSE::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
