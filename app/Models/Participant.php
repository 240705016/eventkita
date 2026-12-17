<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = [
        'participant_code',
        'name',
        'email',
        'phone',
        'type',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}
