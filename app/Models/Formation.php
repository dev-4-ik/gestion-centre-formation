<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\Groupe;

class Formation extends Model
{
    protected $fillable = ['intitule', 'duree'];

    public function groupes(): HasMany
    {
        return $this->hasMany(Groupe::class);
    }

    public function stagiaires(): HasManyThrough
    {
        return $this->hasManyThrough(Stagiaire::class, Groupe::class);
    }
}
