<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Committee extends Model
{
    // allow mass assignment for committee fields
    protected $fillable = [
        'event_id',
        'name',
        'nim',
        'division',
        'role',
    ];

    // committee belongs to one event
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
