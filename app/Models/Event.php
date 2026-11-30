<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // allow mass assignment for event fields
    protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
        'quota',
    ];

    // one event has many committees
    public function committees()
    {
        return $this->hasMany(Committee::class);
    }

    // one event has many registrations
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
