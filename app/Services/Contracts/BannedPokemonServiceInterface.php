<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\DTO\BanPokemonDTO;
use App\Models\BannedPokemon;

interface BannedPokemonServiceInterface
{
    public function checkIfPokemonExists(int $pokemonId): bool;

    public function isBanned(int $pokemonId): bool;

    public function ban(BanPokemonDTO $pokemonDTO): BannedPokemon;

    public function findBannedPokemon(int $pokemonId): ?BannedPokemon;

}