<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\PokemonInfoDTO;
use App\Http\Resources\PokemonInfoResource;
use App\Models\BannedPokemon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

final class PokemonsInfoService
{

    const API_ENDPOINT = 'https://pokeapi.co/api/v2/pokemon';

    public function handle(PokemonInfoDTO $pokemonInfoDto): array
    {
        //repo or service
        $bannedPokemons = BannedPokemon::query()
            ->whereIn('pokemon_id', $pokemonInfoDto->pokemonIds)
            ->pluck('pokemon_id')
            ->toArray();

        $notBannedPokemons = array_diff($pokemonInfoDto->pokemonIds, $bannedPokemons);

        $pokemonsToShow = [];
        foreach ($notBannedPokemons as $pokemonId) {
            if ($pokemonJson = $this->findPokemon($pokemonId)) {
                $pokemonsToShow[] = new PokemonInfoResource($pokemonJson);
            }
        }
        return $pokemonsToShow;
    }

    private function findPokemon(int $pokemonId): ?array
    {
        $cacheKey = "pokemon_{$pokemonId}";

        return Cache::remember($cacheKey, 24 * 60 * 60, function () use ($pokemonId) {
            $response = Http::get(self::API_ENDPOINT . "{$pokemonId}");

            if (!$response->successful()) {
                return null;
            }

            return $response->json();
        });
    }

}