<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    // allow mass assignment for participant fields
    protected $fillable = [
        'name',
        'email',
        'phone',
        'institution',
    ];

    // one participant can have many registrations
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
