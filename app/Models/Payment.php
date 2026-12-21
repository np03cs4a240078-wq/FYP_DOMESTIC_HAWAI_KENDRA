<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'booking_id',
    'method',
    'amount',
    'status',
    'transaction_id',
    'paid_at',
    'refunded_at',
])]
class Payment extends Model
{
    public const PAID = 'paid';

    public const REFUNDED = 'refunded';

    /** Payment options shown to the passenger (a demo: no real money is taken). */
    public const METHODS = [
        'esewa' => 'eSewa',
        'khalti' => 'Khalti',
        'connectips' => 'connectIPS',
        'card' => 'Debit / Credit card',
    ];

    public static function newTransactionId(): string
    {
        return 'TXN'.strtoupper(Str::random(12));
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function methodLabel(): string
    {
        return self::METHODS[$this->method] ?? ucfirst($this->method);
    }

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'refunded_at' => 'datetime',
        ];
    }
}