<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Workshop extends Model
{
    protected $fillable = [
        'category_id',
        'code',
        'title',
        'speaker',
        'event_date',
        'quota',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function registrations(): BelongsToMany
    {
        return $this->belongsToMany(
            Registration::class,
            'registration_details'
        )->withPivot('attendance_status')
         ->withTimestamps();
    }
}