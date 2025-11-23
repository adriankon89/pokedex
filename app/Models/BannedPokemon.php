<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BannedPokemon
 *
 * @property int $id
 * @property int $pokemon_id
 * @property int $admin_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class BannedPokemon extends Model
{
    use HasFactory;

    protected $fillable = [
        'pokemon_id',
        'admin_id'
    ];
}
