<?php

declare(strict_types=1);

namespace App\DTO;

final class PokemonInfoDTO
{
    public function __construct(
        public array $pokemonIds
    ) {}
}