<?php

declare(strict_types=1);

namespace App\DTO;

final class BanPokemonDTO
{
    public function __construct(
        public int $pokemonId,
        public int $adminId,
    ) {}
}