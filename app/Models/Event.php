<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'venue',
        'event_date',
        'total_seats',
        'available_seats',
        'ticket_price',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
