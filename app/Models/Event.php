<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'organizer',
        'location',
        'capacity',
        'date',
        'deadline',
        'image',
    ];

    protected $casts = [
        'date' => 'datetime',
        'deadline' => 'datetime',
    ];

    /**
     * Get registrations for the event.
     */
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Get attendees for the event.
     */
    public function attendees()
    {
        return $this->belongsToMany(User::class, 'registrations', 'event_id', 'user_id')
                    ->withPivot('status')
                    ->withTimestamps();
    }
}
