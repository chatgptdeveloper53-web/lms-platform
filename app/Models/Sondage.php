<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sondage extends Model
{
    protected $fillable = ['cours_id', 'titre', 'description', 'actif'];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cours::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuestionSondage::class)->orderBy('ordre');
    }

    public function tentatives(): HasMany
    {
        return $this->hasMany(TentativeSondage::class);
    }
}
