<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    // allow mass assignment for registration fields
    protected $fillable = [
        'event_id',
        'participant_id',
        'registration_date',
        'status',
    ];

    // registration belongs to one event
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // registration belongs to one participant
    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }
}
