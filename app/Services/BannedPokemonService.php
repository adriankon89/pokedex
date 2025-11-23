<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\BanPokemonDTO;
use App\Models\BannedPokemon;
use App\Services\Contracts\BannedPokemonServiceInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

final class BannedPokemonService implements BannedPokemonServiceInterface
{
    //TODO MOVE TO env/config
    const API_URL = 'https://pokeapi.co/api/v2/pokemon';

    public function checkIfPokemonExists(int $pokemonId): bool
    {
        $pokemonExistResponse = Http::get(self::API_URL . "/$pokemonId}");
        return $pokemonExistResponse->successful();
    }

    public function isBanned(int $pokemonId): bool
    {
        return Cache::remember("is_banned_pokemon_{$pokemonId}", 60 * 60, function () use ($pokemonId) {
            return BannedPokemon::where('pokemon_id', $pokemonId)->exists();
        });
    }

    public function ban(BanPokemonDTO $pokemonDTO): BannedPokemon
    {
        return BannedPokemon::create([
            'pokemon_id' => $pokemonDTO->pokemonId,
            'admin_id' => $pokemonDTO->adminId
        ]);
    }

    public function findBannedPokemon(int $pokemonId): ?BannedPokemon
    {
        return Cache::remember("banned_pokemon_{$pokemonId}", 60 * 60, function () use ($pokemonId) {
            return BannedPokemon::find($pokemonId);
        });
    }

}