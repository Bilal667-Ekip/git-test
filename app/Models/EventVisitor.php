<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventVisitor extends Model
{
    // Champs pouvant être assignés en masse
    protected $fillable = [
        'event_id',
        'user_id',
        'ip_address',
    ];

    /**
     * Relation : événement visité.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Relation : utilisateur visiteur (nullable).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
