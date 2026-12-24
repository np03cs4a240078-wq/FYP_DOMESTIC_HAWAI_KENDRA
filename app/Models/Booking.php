<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

#[Fillable([
    'reference',
    'user_id',
    'flight_id',
    'travel_date',
    'passengers',
    'contact_name',
    'contact_phone',
    'total_amount',
    'status',
    'cancelled_at',
])]
class Booking extends Model
{
    /** Created, seats held, waiting for payment. */
    public const PENDING = 'pending';

    /** Paid. */
    public const CONFIRMED = 'confirmed';

    /** Cancelled by the passenger. Seats go back to the flight. */
    public const CANCELLED = 'cancelled';

    /** URLs use the booking reference (e.g. /bookings/HK7Q2M9X) instead of the id. */
    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public static function newReference(): string
    {
        do {
            $reference = 'HK'.strtoupper(Str::random(6));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Bookings that are not cancelled and whose travel date is today or later. */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', '!=', self::CANCELLED)
            ->whereDate('travel_date', '>=', now()->toDateString());
    }

    /** Bookings that are not cancelled and whose travel date has passed. */
    public function scopePast(Builder $query): Builder
    {
        return $query->where('status', '!=', self::CANCELLED)
            ->whereDate('travel_date', '<', now()->toDateString());
    }

    /** Date and time the flight leaves. */
    public function departsAt(): Carbon
    {
        return $this->travel_date->copy()->setTimeFromTimeString($this->flight->departure_time);
    }

    public function hasDeparted(): bool
    {
        return $this->departsAt()->isPast();
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::CANCELLED;
    }

    public function canBePaid(): bool
    {
        return $this->isPending() && ! $this->hasDeparted();
    }

    /** Modify and cancel are allowed until the flight leaves. */
    public function canBeChanged(): bool
    {
        return ! $this->isCancelled() && ! $this->hasDeparted();
    }

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'passengers' => 'integer',
            'total_amount' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }
}