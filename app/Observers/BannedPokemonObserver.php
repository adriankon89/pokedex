<?php

namespace App\Observers;

use App\Models\BannedPokemon;
use Illuminate\Support\Facades\Cache;

class BannedPokemonObserver
{
    /**
     * Handle the BannedPokemon "created" event.
     */
    public function created(BannedPokemon $bannedPokemon): void
    {
        $this->clearCache($bannedPokemon);
    }

    /**
     * Handle the BannedPokemon "updated" event.
     */
    public function updated(BannedPokemon $bannedPokemon): void
    {
        $this->clearCache($bannedPokemon);
    }

    /**
     * Handle the BannedPokemon "deleted" event.
     */
    public function deleted(BannedPokemon $bannedPokemon): void
    {
        $this->clearCache($bannedPokemon);
    }

    /**
     * Handle the BannedPokemon "restored" event.
     */
    public function restored(BannedPokemon $bannedPokemon): void
    {
        $this->clearCache($bannedPokemon);
    }

    /**
     * Handle the BannedPokemon "force deleted" event.
     */
    public function forceDeleted(BannedPokemon $bannedPokemon): void
    {
        $this->clearCache($bannedPokemon);
    }

    protected function clearCache(BannedPokemon $bannedPokemon): void
    {
        $pokemonId = $bannedPokemon->pokemon_id;

        Cache::forget("banned_pokemon_{$pokemonId}");
        Cache::forget("is_banned_pokemon_{$pokemonId}");
    }
}
