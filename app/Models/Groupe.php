<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Formation;

class Groupe extends Model
{
    protected $fillable = ['nom', 'formation_id'];

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    public function stagiaires(): HasMany
    {
        return $this->hasMany(Stagiaire::class);
    }
}
