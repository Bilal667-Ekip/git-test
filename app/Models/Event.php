<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // Champs pouvant être assignés en masse
    protected $fillable = [
        'name',
        'description',
        'start_time',
        'end_time',
        'location',
        'organizer_id',
        // 'price', // à ajouter si tu gères le prix dans la table events
    ];

    /**
     * Relation : organisateur de l'événement.
     */
    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    /**
     * Relation : tickets associés à l'événement.
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
