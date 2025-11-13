<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    // Champs pouvant être assignés en masse
    protected $fillable = [
        'user_id',
        'event_id',
        'status',
        'amount',
        'transaction_reference',
    ];

    /**
     * Relation : utilisateur ayant acheté le ticket.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : événement concerné par le ticket.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
