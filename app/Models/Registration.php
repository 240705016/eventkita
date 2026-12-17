<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Registration extends Model
{
    protected $fillable = [
        'participant_id',
        'registration_date',
        'notes',
    ];

    protected $casts = [
        'registration_date' => 'date',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function workshops(): BelongsToMany
    {
        return $this->belongsToMany(
            Workshop::class,
            'registration_details'
        )->withPivot('attendance_status')
         ->withTimestamps();
    }
}