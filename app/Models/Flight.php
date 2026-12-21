<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'airline',
    'flight_number',
    'origin',
    'destination',
    'departure_time',
    'arrival_time',
    'distance_km',
    'base_fare_npr',
    'seats_available',
])]
class Flight extends Model
{
    public function scopeBetween(Builder $query, string $origin, string $destination): Builder
    {
        return $query->where('origin', $origin)->where('destination', $destination);
    }

    public function fareFor(int $passengers): int
    {
        return $this->base_fare_npr * $passengers;
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}