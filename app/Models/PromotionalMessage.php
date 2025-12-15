<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionalMessage extends Model
{
    protected $fillable = [
        'title',
        'content',
        'start_date',
        'end_date',
        'type',
        'is_active',
    ];


/**
*   SCOPE : Récupère uniquement les messages dans le créneau de date actuel
*   Utilisation : PromotionalMessage::activeNow()->get()*/
    public function scopeActiveNow($query)
    {
        $now = now();
        return $query
        ->where('is_active', true)
        ->where('start_date', '<=', $now)
        ->where('end_date', '>=', $now);
    }
}

