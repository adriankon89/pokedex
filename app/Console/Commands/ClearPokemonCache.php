<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearPokemonCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clear-pokemon-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // how to handle pokemon_id is there any wildcard ? TODO
    }
}
