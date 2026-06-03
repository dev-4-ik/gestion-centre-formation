<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stagiaire extends Model
{
    protected $table = 'stagiares';

    protected $fillable = ['nom', 'prenom', 'email', 'groupe_id'];

    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class);
    }

    public function formation()
    {
        return $this->groupe->formation;
    }
}
